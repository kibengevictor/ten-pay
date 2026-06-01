<?php

namespace App\Filament\Resources\Receipts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ReceiptForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('payment_id')->relationship('payment', 'reference')->searchable()->preload()->required(),
            TextInput::make('receipt_number')->maxLength(255)->unique(ignoreRecord: true)->required(),
            TextInput::make('amount')->numeric()->prefix('UGX')->required(),
            DateTimePicker::make('issued_at'),
        ]);
    }
}
