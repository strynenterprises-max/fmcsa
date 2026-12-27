<?php

namespace App\Services\Billing;

use App\Models\Invoice;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Component\HttpFoundation\Response;

class InvoicePdfService
{
    public function renderPdfBytes(Invoice $invoice): string
    {
        $invoice->loadMissing(['company', 'items', 'payments', 'adjustments']);

        $html = view('billing.invoice-pdf', compact('invoice'))->render();

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('letter', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }

    public function download(Invoice $invoice): Response
    {
        $pdf = $this->renderPdfBytes($invoice);
        $filename = $invoice->invoice_number.'.pdf';

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Content-Length' => strlen($pdf),
        ]);
    }
}
