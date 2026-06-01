<?php

namespace App\Http\Controllers;

use App\Services\PaymentProcessor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

class PaymentReturnController extends Controller
{
    public function __invoke(Request $request, PaymentProcessor $processor): RedirectResponse
    {
        try {
            if (filled($request->query('transaction_id'))) {
                $processor->processTransaction(
                    transactionId: (string) $request->query('transaction_id'),
                    expectedReference: $request->query('tx_ref'),
                );
            }
        } catch (Throwable $exception) {
            report($exception);

            return redirect('/tenant/invoices')->with('error', 'We could not verify that payment yet. It will be checked again when the gateway callback arrives.');
        }

        return redirect('/tenant/invoices')->with('status', 'Payment verification completed.');
    }
}
