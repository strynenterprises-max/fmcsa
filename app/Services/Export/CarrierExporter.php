<?php

namespace App\Services\Export;

use App\Models\Carrier;
use App\Models\Company;
use App\Models\ExportJob;
use App\Services\Subscription\QuotaService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\CSV\Writer as CsvWriter;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;

class CarrierExporter
{
    public const AVAILABLE_COLUMNS = [
        'legal_name' => 'Legal Name',
        'dba_name' => 'DBA Name',
        'usdot_number' => 'USDOT',
        'mc_number' => 'MC Number',
        'mx_number' => 'MX Number',
        'entity_type' => 'Entity Type',
        'usdot_status' => 'USDOT Status',
        'operating_authority_status' => 'Operating Authority Status',
        'physical_address' => 'Physical Address',
        'mailing_address' => 'Mailing Address',
        'phone' => 'Phone',
        'power_units' => 'Power Units',
        'non_cmv_units' => 'Non-CMV Units',
        'drivers' => 'Drivers',
        'mcs_150_form_date' => 'MCS-150 Date',
        'mcs_150_mileage' => 'MCS-150 Mileage',
        'mcs_150_mileage_year' => 'Mileage Year',
        'operation_classifications' => 'Operation Classifications',
        'carrier_operations' => 'Carrier Operation',
        'cargo_classifications' => 'Cargo Classifications',
        'safety_rating' => 'Safety Rating',
        'rating_date' => 'Rating Date',
        'us_inspection_metrics' => 'US Inspection Metrics',
        'us_oos_metrics' => 'US Out-of-Service Metrics',
        'us_crash_metrics' => 'US Crash Metrics',
        'ca_inspection_metrics' => 'Canadian Inspection Metrics',
        'ca_crash_metrics' => 'Canadian Crash Metrics',
        'data_as_of_date' => 'Data As Of',
        'retrieved_at' => 'Retrieved At',
    ];

    public function __construct(
        protected QuotaService $quotaService
    ) {}

    public function export(
        Company $company,
        ?int $userId,
        Collection $carriers,
        string $format = 'xlsx',
        string $scope = 'filtered',
        ?array $selectedColumns = null,
        ?array $filters = null,
    ): ExportJob {
        $format = in_array($format, ['xlsx', 'csv'], true) ? $format : 'xlsx';
        $columns = $this->resolveColumns($selectedColumns);

        $job = ExportJob::create([
            'company_id' => $company->id,
            'user_id' => $userId,
            'format' => $format,
            'scope' => $scope,
            'columns' => $columns,
            'filters' => $filters,
            'row_count' => $carriers->count(),
            'status' => 'processing',
        ]);

        try {
            $carriers->loadMissing('latestSnapshot');

            $dir = "exports/company-{$company->id}";
            Storage::disk('local')->makeDirectory($dir);

            $fileName = sprintf('carriers-%s-%s.%s', $company->slug, now()->format('Ymd-His'), $format);
            $relativePath = "{$dir}/{$fileName}";
            $absolutePath = Storage::disk('local')->path($relativePath);

            $writer = $format === 'csv' ? new CsvWriter() : new XlsxWriter();
            $writer->openToFile($absolutePath);

            $headers = array_map(fn ($col) => self::AVAILABLE_COLUMNS[$col], $columns);
            $writer->addRow(Row::fromValues($headers));

            foreach ($carriers as $carrier) {
                $rowValues = array_map(
                    fn ($col) => $this->extractColumnValue($carrier, $col),
                    $columns
                );
                $writer->addRow(Row::fromValues($rowValues));
            }

            $writer->close();

            $job->update([
                'file_path' => $relativePath,
                'file_name' => $fileName,
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            $this->quotaService->recordExport($company);

            return $job;
        } catch (\Throwable $e) {
            $job->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    protected function resolveColumns(?array $selected): array
    {
        if (empty($selected)) {
            return array_keys(self::AVAILABLE_COLUMNS);
        }

        $valid = array_values(array_intersect($selected, array_keys(self::AVAILABLE_COLUMNS)));

        return empty($valid) ? array_keys(self::AVAILABLE_COLUMNS) : $valid;
    }

    protected function extractColumnValue(Carrier $carrier, string $column): string|int
    {
        $snap = $carrier->latestSnapshot;

        return match ($column) {
            'legal_name' => $carrier->legal_name ?? 'Unavailable',
            'dba_name' => $carrier->dba_name ?? 'Unavailable',
            'usdot_number' => $carrier->usdot_number ?? 'Unavailable',
            'mc_number' => $carrier->mc_number ?? 'Unavailable',
            'mx_number' => $carrier->mx_number ?? 'Unavailable',
            'entity_type' => $carrier->entity_type ?? 'Unavailable',
            'usdot_status' => $carrier->usdot_status ?? 'Unavailable',
            'operating_authority_status' => $carrier->operating_authority_status ?? 'Unavailable',
            'physical_address' => $carrier->physical_address ?? 'Unavailable',
            'mailing_address' => $carrier->mailing_address ?? 'Unavailable',
            'phone' => $carrier->phone ?? 'Unavailable',
            'power_units' => $carrier->power_units !== null ? $carrier->power_units : 'Unavailable',
            'non_cmv_units' => $carrier->non_cmv_units !== null ? $carrier->non_cmv_units : 'Unavailable',
            'drivers' => $carrier->drivers !== null ? $carrier->drivers : 'Unavailable',
            'mcs_150_form_date' => $snap?->mcs_150_form_date?->toDateString() ?? 'Unavailable',
            'mcs_150_mileage' => $snap?->mcs_150_mileage !== null ? $snap->mcs_150_mileage : 'Unavailable',
            'mcs_150_mileage_year' => $snap?->mcs_150_mileage_year !== null ? $snap->mcs_150_mileage_year : 'Unavailable',
            'operation_classifications' => $this->formatSelectedMap($snap?->operation_classifications),
            'carrier_operations' => $this->formatSelectedMap($snap?->carrier_operations),
            'cargo_classifications' => $this->formatSelectedMap($snap?->cargo_classifications),
            'safety_rating' => $snap?->safety_rating_data['rating'] ?? $carrier->safety_rating ?? 'Unavailable',
            'rating_date' => $snap?->safety_rating_data['rating_date'] ?? 'Unavailable',
            'us_inspection_metrics' => $this->formatInspections($snap?->us_inspections),
            'us_oos_metrics' => $this->formatOos($snap?->us_inspections),
            'us_crash_metrics' => $this->formatCrashes($snap?->us_crashes),
            'ca_inspection_metrics' => $this->formatInspections($snap?->canadian_inspections),
            'ca_crash_metrics' => $this->formatCrashes($snap?->canadian_crashes),
            'data_as_of_date' => $snap?->data_as_of_date?->toDateString() ?? 'Unavailable',
            'retrieved_at' => $snap?->retrieved_at?->toDateTimeString() ?? 'Unavailable',
            default => 'Unavailable',
        };
    }

    protected function formatSelectedMap(?array $map): string
    {
        if (empty($map)) {
            return 'Unavailable';
        }

        $selected = array_keys(array_filter($map, fn ($v) => $v === true));

        return empty($selected) ? 'None Selected' : implode(', ', $selected);
    }

    protected function formatInspections(?array $data): string
    {
        if (empty($data) || $data['total_inspections'] === null) {
            return 'Unavailable';
        }

        return sprintf(
            'Total: %s (Veh: %s, Drv: %s, Haz: %s)',
            $data['total_inspections'] ?? 'N/A',
            $data['vehicle_inspections'] ?? 'N/A',
            $data['driver_inspections'] ?? 'N/A',
            $data['hazmat_inspections'] ?? 'N/A'
        );
    }

    protected function formatOos(?array $data): string
    {
        if (empty($data) || ($data['vehicle_oos'] === null && $data['driver_oos'] === null)) {
            return 'Unavailable';
        }

        return sprintf(
            'Veh: %s (%s%%), Drv: %s (%s%%), Haz: %s (%s%%)',
            $data['vehicle_oos'] ?? 'N/A',
            $data['vehicle_oos_pct'] ?? 'N/A',
            $data['driver_oos'] ?? 'N/A',
            $data['driver_oos_pct'] ?? 'N/A',
            $data['hazmat_oos'] ?? 'N/A',
            $data['hazmat_oos_pct'] ?? 'N/A'
        );
    }

    protected function formatCrashes(?array $data): string
    {
        if (empty($data) || $data['total'] === null) {
            return 'Unavailable';
        }

        return sprintf(
            'Total: %s (Fatal: %s, Injury: %s, Tow: %s)',
            $data['total'] ?? 'N/A',
            $data['fatal'] ?? 'N/A',
            $data['injury'] ?? 'N/A',
            $data['tow'] ?? 'N/A'
        );
    }
}
