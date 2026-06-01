<?php

namespace App\Filament\Resources\Payments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('invoice_id')->relationship('invoice', 'invoice_number')->searchable()->preload()->required(),
            Select::make('tenant_id')->relationship('tenant', 'name', fn ($query) => $query->where('role', 'tenant'))->searchable()->preload()->required(),
            TextInput::make('amount')->numeric()->prefix('UGX')->required(),
            Select::make('method')->options(['mobile_money' => 'Mobile Money', 'card' => 'Card', 'cash' => 'Cash', 'bank_transfer' => 'Bank Transfer'])->native(false)->required(),
            TextInput::make('provider')->maxLength(255),
            TextInput::make('reference')->maxLength(255)->unique(ignoreRecord: true),
            Select::make('status')->options(['pending' => 'Pending', 'processing' => 'Processing', 'successful' => 'Successful', 'failed' => 'Failed', 'cancelled' => 'Cancelled', 'refunded' => 'Refunded'])->native(false)->required(),
            DateTimePicker::make('paid_at'),
        ]);
    }
}
