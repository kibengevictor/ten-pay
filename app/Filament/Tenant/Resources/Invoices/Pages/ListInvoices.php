<?php

namespace App\Filament\Tenant\Resources\Invoices\Pages;

use App\Filament\Tenant\Resources\Invoices\InvoiceResource;
use Filament\Resources\Pages\ListRecords;

class ListInvoices extends ListRecords
{
    protected static string $resource = InvoiceResource::class;
}
