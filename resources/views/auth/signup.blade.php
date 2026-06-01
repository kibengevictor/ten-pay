<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-pwa-head />
    <title>{{ $title }} | {{ config('app.name', 'TenPay') }}</title>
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
                <p class="text-sm font-black uppercase tracking-[0.2em] text-amber-300">{{ $roleLabel }} access</p>
                <h1 class="mt-4 max-w-xl text-5xl font-black tracking-tight">{{ $headline }}</h1>
                <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">{{ $description }}</p>
            </div>
            <p class="text-sm text-slate-400">Secure Laravel + Filament portals for rental management.</p>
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
                        <p class="text-sm font-black uppercase tracking-[0.18em] text-amber-600">{{ $roleLabel }} signup</p>
                        <h2 class="mt-2 text-3xl font-black">{{ $title }}</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $formNote }}</p>
                    </div>

                    @if ($errors->any())
                        <div class="mt-6 rounded-2xl bg-red-50 p-4 text-sm text-red-700">
                            <ul class="space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ $action }}" class="mt-8 space-y-5">
                        @csrf
                        <div>
                            <label for="name" class="text-sm font-bold">Full name</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none ring-amber-400 focus:ring-2">
                        </div>
                        <div>
                            <label for="email" class="text-sm font-bold">Email address</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none ring-amber-400 focus:ring-2">
                        </div>
                        <div>
                            <label for="phone" class="text-sm font-bold">Phone number</label>
                            <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none ring-amber-400 focus:ring-2">
                        </div>
                        <div>
                            <label for="password" class="text-sm font-bold">Password</label>
                            <input id="password" name="password" type="password" required class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none ring-amber-400 focus:ring-2">
                        </div>
                        <div>
                            <label for="password_confirmation" class="text-sm font-bold">Confirm password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none ring-amber-400 focus:ring-2">
                        </div>
                        <button type="submit" class="w-full rounded-full bg-amber-400 px-6 py-4 text-sm font-black text-slate-950 shadow-lg shadow-amber-400/20 hover:bg-amber-300">Create account</button>
                    </form>

                    <div class="mt-6 flex flex-col gap-3 text-center text-sm text-slate-600">
                        <a href="{{ $loginUrl }}" class="font-bold text-slate-950 hover:text-amber-700">Already have an account? Login</a>
                        <p>Tenant accounts are created by landlord invitation only.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
