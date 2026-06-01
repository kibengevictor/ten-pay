<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schedule;
use App\Services\MonthlyInvoiceGenerator;
use App\Services\PaymentProcessor;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('mail:test {email}', function (string $email) {
    Mail::raw('This is a TenPay test email sent through the configured SMTP provider.', function ($message) use ($email) {
        $message->to($email)->subject('TenPay SMTP Test');
    });

    $this->info('Test email sent to ' . $email);
})->purpose('Send a test email through the configured mailer');

Artisan::command('invoices:generate-monthly {--month=}', function (MonthlyInvoiceGenerator $generator) {
    $count = $generator->generate($this->option('month') ?: null);

    $this->info("Generated {$count} monthly invoice(s).");
})->purpose('Generate rent invoices for occupied units');

Artisan::command('invoices:mark-overdue', function (MonthlyInvoiceGenerator $generator) {
    $count = $generator->markOverdue();

    $this->info("Marked {$count} invoice(s) as overdue.");
})->purpose('Mark unpaid invoices past their due date as overdue');

Artisan::command('payments:reconcile', function (PaymentProcessor $processor) {
    $count = $processor->reconcilePending();

    $this->info("Reconciled {$count} pending payment(s).");
})->purpose('Verify pending Flutterwave payments that already have transaction IDs');

Schedule::command('invoices:generate-monthly')->monthlyOn(1, '01:00')->withoutOverlapping();
Schedule::command('invoices:mark-overdue')->dailyAt('01:30')->withoutOverlapping();
Schedule::command('payments:reconcile')->hourly()->withoutOverlapping();
