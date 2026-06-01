<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-pwa-head />
    <title>Login | {{ config('app.name', 'TenPay') }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen bg-slate-950 text-white antialiased">
    <main class="grid min-h-screen lg:grid-cols-[0.95fr_1.05fr]">
        <section class="hidden bg-[radial-gradient(circle_at_top_left,_rgba(245,158,11,0.35),_transparent_28rem),linear-gradient(135deg,_#020617,_#0f172a)] p-12 lg:flex lg:flex-col lg:justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-amber-400 font-black text-slate-950">T</span>
                <span class="text-lg font-bold tracking-tight">TenPay</span>
            </a>
            <div>
                <p class="text-sm font-black uppercase tracking-[0.2em] text-amber-300">One secure login</p>
                <h1 class="mt-4 max-w-xl text-5xl font-black tracking-tight">Login once. We take you to the right portal.</h1>
                <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">Admins, landlords, and invited tenants use the same login page. TenPay redirects each user based on their assigned role.</p>
            </div>
            <p class="text-sm text-slate-400">Tenant accounts are invitation-based through landlords.</p>
        </section>

        <section class="flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-md">
                <div class="mb-8 lg:hidden">
                    <a href="{{ url('/') }}" class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-amber-400 font-black text-slate-950">T</span>
                        <span class="text-lg font-bold tracking-tight">TenPay</span>
                    </a>
                </div>

                <div class="rounded-[2rem] bg-white p-8 text-slate-950 shadow-2xl shadow-black/30">
                    <div>
                        <p class="text-sm font-black uppercase tracking-[0.18em] text-amber-600">Welcome back</p>
                        <h2 class="mt-2 text-3xl font-black">Login to TenPay</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Use your account email and password. Your role determines the portal you access.</p>
                    </div>

                    @if (session('status'))
                        <div class="mt-6 rounded-2xl bg-emerald-50 p-4 text-sm text-emerald-700">{{ session('status') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-6 rounded-2xl bg-red-50 p-4 text-sm text-red-700">
                            <ul class="space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
                        @csrf
                        <div>
                            <label for="email" class="text-sm font-bold">Email address</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none ring-amber-400 focus:ring-2">
                        </div>
                        <div>
                            <label for="password" class="text-sm font-bold">Password</label>
                            <input id="password" name="password" type="password" required class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none ring-amber-400 focus:ring-2">
                        </div>
                        <label class="flex items-center gap-3 text-sm text-slate-600">
                            <input name="remember" type="checkbox" class="rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                            Remember me
                        </label>
                        <button type="submit" class="w-full rounded-full bg-amber-400 px-6 py-4 text-sm font-black text-slate-950 shadow-lg shadow-amber-400/20 hover:bg-amber-300">Login</button>
                    </form>

                    <div class="mt-6 flex flex-col gap-3 text-center text-sm text-slate-600">
                        <a href="{{ route('signup') }}" class="font-bold text-slate-950 hover:text-amber-700">Landlord? Create an account</a>
                        <p>Tenants receive invitation accounts from their landlord.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
