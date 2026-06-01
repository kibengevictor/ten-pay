<x-filament-panels::page>
    @if (auth()->user()?->status === 'pending')
        <div class="rounded-2xl bg-warning-50 p-8 ring-1 ring-warning-200 dark:bg-warning-950/30 dark:ring-warning-800">
            <div class="max-w-3xl">
                <p class="text-sm font-semibold uppercase tracking-wide text-warning-700 dark:text-warning-300">Account created successfully</p>
                <h2 class="mt-3 text-2xl font-bold tracking-tight text-gray-950 dark:text-white">Your landlord account is pending admin approval.</h2>
                <p class="mt-4 text-base leading-7 text-gray-700 dark:text-gray-300">
                    Thank you for registering with TenPay. Your account has been received successfully, and admin approval will be completed in less than 12 hours.
                </p>
                <p class="mt-4 text-sm leading-6 text-gray-600 dark:text-gray-400">
                    Once approved, you will be able to manage properties, units, tenant invitations, invoices, complaints, notices, and reports from this dashboard.
                </p>
            </div>
        </div>
    @else
        @foreach ($this->getWidgets() as $widget)
            @livewire($widget)
        @endforeach
    @endif
</x-filament-panels::page>
