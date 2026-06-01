<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tenant Invitation</title>
</head>
<body style="font-family: Arial, sans-serif; color: #111827; line-height: 1.6;">
    <h1>Welcome to TenPay</h1>

    <p>Hello {{ $tenant->name }},</p>

    <p>{{ $landlord->name }} has invited you to manage your tenancy on TenPay.</p>

    <p>
        <strong>Assigned unit:</strong> {{ $unit->property?->name }} - {{ $unit->name }}<br>
        <strong>Rent:</strong> UGX {{ number_format($unit->rent_amount) }}
    </p>

    <p>Click the button below to set your password and access your tenant dashboard.</p>

    <p>
        <a href="{{ $invitationUrl }}" style="display: inline-block; padding: 12px 18px; background: #f59e0b; color: #111827; text-decoration: none; border-radius: 8px; font-weight: bold;">
            Accept Invitation
        </a>
    </p>

    <p>If the button does not work, copy and paste this link into your browser:</p>
    <p><a href="{{ $invitationUrl }}">{{ $invitationUrl }}</a></p>
</body>
</html>
