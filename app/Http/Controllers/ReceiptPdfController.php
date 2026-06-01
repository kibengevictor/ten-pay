<?php

namespace App\Http\Controllers;

use App\Models\Receipt;
use App\Services\ReceiptPdfGenerator;
use Illuminate\Http\Response;

class ReceiptPdfController extends Controller
{
    public function __invoke(Receipt $receipt, ReceiptPdfGenerator $pdfGenerator): Response
    {
        abort_unless($receipt->payment?->tenant_id === auth()->id(), 404);

        return response($pdfGenerator->generate($receipt), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$receipt->receipt_number.'.pdf"',
        ]);
    }
}
