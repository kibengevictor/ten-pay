<?php

namespace App\Services;

use App\Models\Receipt;

class ReceiptPdfGenerator
{
    public function generate(Receipt $receipt): string
    {
        $receipt->loadMissing('payment.tenant', 'payment.invoice.unit.property');

        $payment = $receipt->payment;
        $invoice = $payment->invoice;
        $unit = $invoice->unit;
        $lines = [
            'TenPay Receipt',
            'Receipt: '.$receipt->receipt_number,
            'Issued: '.optional($receipt->issued_at)->format('d M Y, H:i'),
            'Tenant: '.$payment->tenant->name,
            'Email: '.$payment->tenant->email,
            'Invoice: '.$invoice->invoice_number,
            'Unit: '.($unit?->property?->name ?? 'N/A').' - '.($unit?->name ?? 'N/A'),
            'Payment reference: '.$payment->reference,
            'Method: '.str($payment->method)->headline(),
            'Provider: '.($payment->provider ?? 'N/A'),
            'Amount: UGX '.number_format((float) $receipt->amount),
            'Status: '.str($payment->status)->headline(),
        ];

        $content = "BT\n/F1 18 Tf\n50 790 Td\n";
        foreach ($lines as $index => $line) {
            $fontSize = $index === 0 ? 18 : 11;
            $leading = $index === 0 ? 32 : 20;
            $content .= "/F1 {$fontSize} Tf\n(".$this->escape($line).") Tj\n0 -{$leading} Td\n";
        }
        $content .= "ET";

        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>',
            '<< /Length '.strlen($content)." >>\nstream\n{$content}\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $number = $index + 1;
            $pdf .= "{$number} 0 obj\n{$object}\nendobj\n";
        }

        $xref = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";
        foreach (array_slice($offsets, 1) as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf."trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";
    }

    private function escape(string $value): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $value);
    }
}
