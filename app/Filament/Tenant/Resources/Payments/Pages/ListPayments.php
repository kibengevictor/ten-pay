<?php

namespace App\Filament\Tenant\Resources\Payments\Pages;

use App\Filament\Tenant\Resources\Payments\PaymentResource;
use Filament\Resources\Pages\ListRecords;

class ListPayments extends ListRecords
{
    protected static string $resource = PaymentResource::class;
}
