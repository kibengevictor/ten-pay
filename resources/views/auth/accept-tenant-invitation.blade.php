<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Accept Tenant Invitation</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-950 text-white">
    <main class="flex min-h-screen items-center justify-center px-6 py-12">
        <div class="w-full max-w-md rounded-2xl bg-gray-900 p-8 shadow-xl ring-1 ring-white/10">
            <h1 class="text-2xl font-bold">Set your tenant password</h1>
            <p class="mt-2 text-sm text-gray-400">Create your password to access your TenPay tenant dashboard.</p>

            @if ($errors->any())
                <div class="mt-6 rounded-lg bg-red-500/10 p-4 text-sm text-red-300">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('tenant.invitation.store') }}" class="mt-6 space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                <div>
                    <label class="block text-sm font-medium text-gray-200">Email</label>
                    <input type="email" value="{{ $email }}" disabled class="mt-2 w-full rounded-lg border border-white/10 bg-gray-800 px-4 py-3 text-gray-300">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-200">Password</label>
                    <input id="password" name="password" type="password" required class="mt-2 w-full rounded-lg border border-white/10 bg-gray-800 px-4 py-3 text-white focus:border-amber-500 focus:outline-none">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-200">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-2 w-full rounded-lg border border-white/10 bg-gray-800 px-4 py-3 text-white focus:border-amber-500 focus:outline-none">
                </div>

                <button type="submit" class="w-full rounded-lg bg-amber-500 px-4 py-3 font-semibold text-gray-950 hover:bg-amber-400">
                    Set Password
                </button>
            </form>
        </div>
    </main>
</body>
</html>
