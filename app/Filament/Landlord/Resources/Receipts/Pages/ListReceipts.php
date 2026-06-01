<?php

namespace App\Filament\Landlord\Resources\Receipts\Pages;

use App\Filament\Landlord\Resources\Receipts\ReceiptResource;
use Filament\Resources\Pages\ListRecords;

class ListReceipts extends ListRecords
{
    protected static string $resource = ReceiptResource::class;
}
