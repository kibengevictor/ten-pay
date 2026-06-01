<?php

namespace App\Http\Controllers;

use App\Services\FlutterwaveGateway;
use App\Services\PaymentProcessor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FlutterwaveWebhookController extends Controller
{
    public function __invoke(Request $request, FlutterwaveGateway $gateway, PaymentProcessor $processor): JsonResponse
    {
        abort_unless($gateway->hasValidWebhookSignature(
            signature: $request->header('flutterwave-signature'),
            payload: $request->getContent(),
            legacySignature: $request->header('verif-hash'),
        ), 401);

        $event = $request->input('type', $request->input('event'));

        if ($event === 'charge.completed' && filled($request->input('data.id'))) {
            $processor->processTransaction(
                transactionId: (string) $request->input('data.id'),
                expectedReference: $request->input('data.tx_ref', $request->input('data.reference')),
            );
        }

        return response()->json(['received' => true]);
    }
}
