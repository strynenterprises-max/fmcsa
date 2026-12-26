<?php

namespace App\Services\Safer;

use App\Models\Carrier;
use App\Models\CarrierAuthority;
use App\Models\CarrierCargo;
use App\Models\CarrierCrash;
use App\Models\CarrierInspection;
use App\Models\CarrierOperation;
use App\Models\CarrierSafetyRating;
use App\Models\CarrierSnapshot;
use Illuminate\Support\Facades\DB;

class CarrierDataNormalizer
{
    public function persist(array $parsed): array
    {
        return DB::transaction(function () use ($parsed) {
            $usdot = $parsed['usdot_number'] ?? null;

            $carrier = $usdot
                ? Carrier::where('usdot_number', $usdot)->first()
                : null;

            if (! $carrier && ! empty($parsed['mc_number'])) {
                $carrier = Carrier::where('mc_number', $parsed['mc_number'])->first();
            }

            $previousSnapshot = $carrier?->latestSnapshot;

            $physicalState = $this->extractState($parsed['physical_address'] ?? null);
            $safetyRating = $parsed['safety_rating_data']['rating'] ?? null;

            if (! $carrier) {
                $carrier = Carrier::create([
                    'usdot_number' => $usdot,
                    'mc_number' => $parsed['mc_number'],
                    'mx_number' => $parsed['mx_number'],
                    'ff_number' => $parsed['ff_number'],
                    'legal_name' => $parsed['legal_name'],
                    'dba_name' => $parsed['dba_name'],
                    'entity_type' => $parsed['entity_type'],
                    'usdot_status' => $parsed['usdot_status'],
                    'operating_authority_status' => $parsed['operating_authority_status'],
                    'physical_address' => $parsed['physical_address'],
                    'physical_state' => $physicalState,
                    'mailing_address' => $parsed['mailing_address'],
                    'phone' => $parsed['phone'],
                    'power_units' => $parsed['power_units'],
                    'non_cmv_units' => $parsed['non_cmv_units'],
                    'drivers' => $parsed['drivers'],
                    'safety_rating' => $safetyRating,
                    'last_snapshot_at' => $parsed['retrieved_at'],
                ]);
            }

            $diff = $previousSnapshot ? $this->computeDiff($previousSnapshot, $parsed) : null;

            $snapshot = CarrierSnapshot::create([
                ...$parsed,
                'carrier_id' => $carrier->id,
                'diff_from_previous' => $diff,
            ]);

            $this->persistChildTables($snapshot, $parsed);

            $carrier->update([
                'usdot_number' => $usdot ?? $carrier->usdot_number,
                'mc_number' => $parsed['mc_number'] ?? $carrier->mc_number,
                'mx_number' => $parsed['mx_number'] ?? $carrier->mx_number,
                'ff_number' => $parsed['ff_number'] ?? $carrier->ff_number,
                'legal_name' => $parsed['legal_name'] ?? $carrier->legal_name,
                'dba_name' => $parsed['dba_name'],
                'entity_type' => $parsed['entity_type'],
                'usdot_status' => $parsed['usdot_status'],
                'operating_authority_status' => $parsed['operating_authority_status'],
                'physical_address' => $parsed['physical_address'],
                'physical_state' => $physicalState,
                'mailing_address' => $parsed['mailing_address'],
                'phone' => $parsed['phone'],
                'power_units' => $parsed['power_units'],
                'non_cmv_units' => $parsed['non_cmv_units'],
                'drivers' => $parsed['drivers'],
                'safety_rating' => $safetyRating,
                'last_snapshot_at' => $snapshot->retrieved_at,
                'latest_snapshot_id' => $snapshot->id,
            ]);

            return ['carrier' => $carrier, 'snapshot' => $snapshot];
        });
    }

    protected function persistChildTables(CarrierSnapshot $snapshot, array $parsed): void
    {
        foreach (['mc_number' => 'MC', 'mx_number' => 'MX', 'ff_number' => 'FF'] as $key => $type) {
            if (! empty($parsed[$key])) {
                CarrierAuthority::create([
                    'carrier_snapshot_id' => $snapshot->id,
                    'authority_type' => $type,
                    'authority_number' => $parsed[$key],
                    'classification' => $parsed['authority_classification'],
                    'status' => $parsed['operating_authority_status'],
                ]);
            }
        }

        foreach (($parsed['operation_classifications'] ?? []) as $name => $selected) {
            CarrierOperation::create([
                'carrier_snapshot_id' => $snapshot->id,
                'category' => 'operation_classification',
                'name' => $name,
                'is_selected' => (bool) $selected,
            ]);
        }

        foreach (($parsed['carrier_operations'] ?? []) as $name => $selected) {
            CarrierOperation::create([
                'carrier_snapshot_id' => $snapshot->id,
                'category' => 'carrier_operation',
                'name' => $name,
                'is_selected' => (bool) $selected,
            ]);
        }

        foreach (($parsed['cargo_classifications'] ?? []) as $cargo => $selected) {
            CarrierCargo::create([
                'carrier_snapshot_id' => $snapshot->id,
                'cargo_type' => $cargo,
                'is_selected' => (bool) $selected,
            ]);
        }

        if (! empty($parsed['us_inspections'])) {
            CarrierInspection::create([
                'carrier_snapshot_id' => $snapshot->id,
                'country' => 'US',
                ...$parsed['us_inspections'],
            ]);
        }

        if (! empty($parsed['canadian_inspections'])) {
            CarrierInspection::create([
                'carrier_snapshot_id' => $snapshot->id,
                'country' => 'CA',
                ...$parsed['canadian_inspections'],
            ]);
        }

        if (! empty($parsed['us_crashes'])) {
            CarrierCrash::create([
                'carrier_snapshot_id' => $snapshot->id,
                'country' => 'US',
                ...$parsed['us_crashes'],
            ]);
        }

        if (! empty($parsed['canadian_crashes'])) {
            CarrierCrash::create([
                'carrier_snapshot_id' => $snapshot->id,
                'country' => 'CA',
                ...$parsed['canadian_crashes'],
            ]);
        }

        if (! empty($parsed['safety_rating_data'])) {
            CarrierSafetyRating::create([
                'carrier_snapshot_id' => $snapshot->id,
                ...$parsed['safety_rating_data'],
            ]);
        }
    }

    protected function extractState(?string $address): ?string
    {
        if (! $address) {
            return null;
        }

        if (preg_match('/,\s*([A-Z]{2})\s+\d{5}/', strtoupper($address), $m)) {
            return $m[1];
        }

        return null;
    }

    protected function computeDiff(CarrierSnapshot $previous, array $current): array
    {
        $tracked = [
            'legal_name',
            'dba_name',
            'usdot_status',
            'operating_authority_status',
            'power_units',
            'drivers',
            'physical_address',
            'phone',
        ];

        $changes = [];
        foreach ($tracked as $field) {
            $old = $previous->{$field};
            $new = $current[$field] ?? null;
            if ($old !== $new) {
                $changes[$field] = ['from' => $old, 'to' => $new];
            }
        }

        return $changes;
    }
}
