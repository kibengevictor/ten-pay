<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-pwa-head />
    <title>Accept Tenant Invitation</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; background: #030712; color: #ffffff; font-family: Arial, sans-serif; }
        main { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 48px 24px; }
        .card { width: 100%; max-width: 448px; border-radius: 24px; background: #111827; padding: 32px; box-shadow: 0 24px 60px rgba(0, 0, 0, .35); border: 1px solid rgba(255, 255, 255, .1); }
        h1 { margin: 0; font-size: 24px; line-height: 32px; }
        p { margin: 8px 0 0; color: #9ca3af; font-size: 14px; line-height: 20px; }
        form { margin-top: 24px; display: grid; gap: 20px; }
        label { display: block; color: #e5e7eb; font-size: 14px; font-weight: 600; }
        input { margin-top: 8px; width: 100%; border-radius: 10px; border: 1px solid rgba(255, 255, 255, .1); background: #1f2937; color: #ffffff; padding: 12px 16px; font-size: 14px; }
        input:disabled { color: #d1d5db; }
        input:focus { outline: none; border-color: #f59e0b; }
        button { width: 100%; border: 0; border-radius: 10px; background: #f59e0b; color: #030712; padding: 12px 16px; font-weight: 700; cursor: pointer; }
        button:hover { background: #fbbf24; }
        .error { margin-top: 24px; border-radius: 10px; background: rgba(239, 68, 68, .1); color: #fca5a5; padding: 16px; font-size: 14px; }
    </style>
</head>
<body>
    <main>
        <div class="card">
            <h1>Set your tenant password</h1>
            <p>Create your password to access your TenPay tenant dashboard.</p>

            @if ($errors->any())
                <div class="error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('tenant.invitation.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                <div>
                    <label>Email</label>
                    <input type="email" value="{{ $email }}" disabled>
                </div>

                <div>
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" required>
                </div>

                <div>
                    <label for="password_confirmation">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required>
                </div>

                <button type="submit">Set Password</button>
            </form>
        </div>
    </main>
</body>
</html>
