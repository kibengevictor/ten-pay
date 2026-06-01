<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-pwa-head />
    <title>{{ config('app.name', 'TenPay') }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen bg-slate-950 text-white antialiased">
    <main class="relative isolate overflow-hidden">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_left,_rgba(245,158,11,0.28),_transparent_32rem),radial-gradient(circle_at_bottom_right,_rgba(20,184,166,0.18),_transparent_30rem)]"></div>

        <header class="mx-auto flex max-w-7xl items-center justify-between px-6 py-6 lg:px-8">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-amber-400 font-black text-slate-950">T</span>
                <span class="text-lg font-bold tracking-tight">TenPay</span>
            </a>

            <nav class="hidden items-center gap-8 text-sm font-medium text-slate-300 md:flex">
                <a href="#features" class="hover:text-white">Features</a>
                <a href="#portals" class="hover:text-white">Portals</a>
                <a href="#workflow" class="hover:text-white">Workflow</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="hidden rounded-full px-4 py-2 text-sm font-semibold text-slate-200 ring-1 ring-white/15 hover:bg-white/10 sm:inline-flex">Login</a>
                <a href="{{ route('signup') }}" class="rounded-full bg-amber-400 px-5 py-2 text-sm font-bold text-slate-950 shadow-lg shadow-amber-400/20 hover:bg-amber-300">Get started</a>
            </div>
        </header>

        <section class="mx-auto grid max-w-7xl items-center gap-12 px-6 pb-20 pt-12 lg:grid-cols-[1.05fr_0.95fr] lg:px-8 lg:pb-28 lg:pt-20">
            <div>
                <div class="mb-6 inline-flex rounded-full bg-white/10 px-4 py-2 text-sm font-medium text-amber-200 ring-1 ring-white/15">Rental management, payments, complaints, and notices in one place</div>
                <h1 class="max-w-4xl text-5xl font-black tracking-tight sm:text-6xl lg:text-7xl">Manage tenants and rent without the back-and-forth.</h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-300">TenPay helps landlords manage properties, units, tenants, invoices, rent payments, receipts, complaints, notices, and dashboards through secure Laravel and Filament portals.</p>

            </div>

            <div class="rounded-[2rem] border border-white/10 bg-white/10 p-4 shadow-2xl shadow-black/30 backdrop-blur">
                <div class="rounded-[1.5rem] bg-slate-900 p-6 ring-1 ring-white/10">
                    <div class="flex items-center justify-between border-b border-white/10 pb-5">
                        <div>
                            <p class="text-sm text-slate-400">Monthly collection</p>
                            <p class="mt-1 text-3xl font-black">UGX 12.4M</p>
                        </div>
                        <span class="rounded-full bg-emerald-400/10 px-3 py-1 text-sm font-bold text-emerald-300">+18%</span>
                    </div>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl bg-white/5 p-5"><p class="text-sm text-slate-400">Occupied units</p><p class="mt-2 text-2xl font-black">84</p></div>
                        <div class="rounded-2xl bg-white/5 p-5"><p class="text-sm text-slate-400">Pending complaints</p><p class="mt-2 text-2xl font-black">7</p></div>
                        <div class="rounded-2xl bg-white/5 p-5"><p class="text-sm text-slate-400">Unpaid invoices</p><p class="mt-2 text-2xl font-black">13</p></div>
                        <div class="rounded-2xl bg-white/5 p-5"><p class="text-sm text-slate-400">Receipts issued</p><p class="mt-2 text-2xl font-black">156</p></div>
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="bg-white py-20 text-slate-950">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="max-w-2xl">
                    <p class="text-sm font-black uppercase tracking-[0.2em] text-amber-600">Core features</p>
                    <h2 class="mt-3 text-4xl font-black tracking-tight">Built around the real rental workflow.</h2>
                </div>

                <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ([
                        ['Properties & units', 'Register properties, create units, track occupancy, and manage rent rates.'],
                        ['Invoices & receipts', 'Generate invoices, support partial payments, and issue receipts after confirmation.'],
                        ['Complaints', 'Tenants submit issues, landlords respond, and admins can intervene in disputes.'],
                        ['Notices', 'Send structured notices to one tenant, a property, or the entire platform.'],
                        ['Dashboards', 'Separate summaries for admins, landlords, and tenants.'],
                        ['Secure access', 'Role-based panels keep landlord and tenant data separated.'],
                    ] as [$title, $body])
                        <article class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                            <h3 class="text-lg font-black">{{ $title }}</h3>
                            <p class="mt-3 leading-7 text-slate-600">{{ $body }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="portals" class="py-20">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="grid gap-6 lg:grid-cols-3">
                    @foreach ([
                        ['Admin portal', 'Approve landlords, manage users, monitor payments, and resolve disputes.', 'Admins are manually created and use the shared login page.'],
                        ['Landlord portal', 'Manage properties, invite tenants, invoices, payments, complaints, and notices.', 'Landlords sign up publicly, then access the landlord portal after approval.'],
                        ['Tenant portal', 'View invoices, pay rent, download receipts, submit complaints, and read notices.', 'Tenants join through landlord invitations and use the shared login page.'],
                    ] as [$title, $body, $note])
                        <article class="rounded-3xl bg-white/10 p-8 ring-1 ring-white/10">
                            <h3 class="text-2xl font-black">{{ $title }}</h3>
                            <p class="mt-4 leading-7 text-slate-300">{{ $body }}</p>
                            <p class="mt-6 text-sm font-semibold text-amber-200">{{ $note }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="workflow" class="bg-slate-900 py-16">
            <div class="mx-auto flex max-w-7xl flex-col gap-8 px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
                <div>
                    <h2 class="text-3xl font-black">Start with the right account.</h2>
                    <p class="mt-3 max-w-2xl text-slate-300">Landlords register for approval. Tenants do not self-register; landlords invite them into the system.</p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
