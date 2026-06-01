<?php

namespace App\Providers;

use App\Models\Complaint;
use App\Models\ComplaintReply;
use App\Models\Invoice;
use App\Models\Notice;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Receipt;
use App\Models\SystemSetting;
use App\Models\Unit;
use App\Models\User;
use App\Observers\AuditObserver;
use App\Observers\UnitObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach ([
            User::class,
            Property::class,
            Unit::class,
            Invoice::class,
            Payment::class,
            Receipt::class,
            Complaint::class,
            ComplaintReply::class,
            Notice::class,
            SystemSetting::class,
        ] as $model) {
            $model::observe(AuditObserver::class);
        }

        Unit::observe(UnitObserver::class);
    }
}
