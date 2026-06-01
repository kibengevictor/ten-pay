<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt {{ $receipt->receipt_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111827; margin: 40px; }
        .receipt { max-width: 720px; margin: auto; border: 1px solid #e5e7eb; border-radius: 16px; padding: 32px; }
        .top { display: flex; justify-content: space-between; gap: 24px; border-bottom: 1px solid #e5e7eb; padding-bottom: 20px; margin-bottom: 24px; }
        h1 { margin: 0; font-size: 28px; }
        p { margin: 6px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #e5e7eb; }
        .amount { font-size: 24px; font-weight: bold; }
        .actions { margin: 24px auto; max-width: 720px; text-align: right; }
        button { background: #f59e0b; border: 0; border-radius: 8px; padding: 10px 16px; font-weight: bold; cursor: pointer; }
        @media print { .actions { display: none; } body { margin: 0; } .receipt { border: 0; } }
    </style>
</head>
<body>
    <div class="actions"><button onclick="window.print()">Print Receipt</button></div>
    <div class="receipt">
        <div class="top">
            <div>
                <h1>TenPay Receipt</h1>
                <p>{{ $receipt->receipt_number }}</p>
            </div>
            <div>
                <p><strong>Issued:</strong> {{ optional($receipt->issued_at)->format('d M Y, H:i') }}</p>
                <p><strong>Status:</strong> {{ ucfirst($receipt->payment->status) }}</p>
            </div>
        </div>
        <p><strong>Tenant:</strong> {{ $receipt->payment->tenant->name }}</p>
        <p><strong>Email:</strong> {{ $receipt->payment->tenant->email }}</p>
        <p><strong>Invoice:</strong> {{ $receipt->payment->invoice->invoice_number }}</p>
        <p><strong>Unit:</strong> {{ $receipt->payment->invoice->unit?->property?->name }} - {{ $receipt->payment->invoice->unit?->name }}</p>
        <table>
            <tr><th>Payment reference</th><td>{{ $receipt->payment->reference }}</td></tr>
            <tr><th>Method</th><td>{{ ucfirst(str_replace('_', ' ', $receipt->payment->method)) }}</td></tr>
            <tr><th>Provider</th><td>{{ $receipt->payment->provider }}</td></tr>
            <tr><th>Amount</th><td class="amount">UGX {{ number_format($receipt->amount) }}</td></tr>
        </table>
    </div>
</body>
</html>
