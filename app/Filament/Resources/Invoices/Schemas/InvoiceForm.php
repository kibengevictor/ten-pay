<?php

namespace App\Filament\Resources\Invoices\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class InvoiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('tenant_id')->relationship('tenant', 'name', fn ($query) => $query->where('role', 'tenant'))->searchable()->preload()->required(),
            Select::make('unit_id')->relationship('unit', 'name')->searchable()->preload()->required(),
            TextInput::make('invoice_number')->maxLength(255)->unique(ignoreRecord: true)->required(),
            TextInput::make('amount')->numeric()->prefix('UGX')->required(),
            TextInput::make('paid_amount')->numeric()->prefix('UGX')->default(0)->required(),
            DatePicker::make('due_date')->required(),
            Select::make('status')->options([
                'pending' => 'Pending',
                'partially_paid' => 'Partially Paid',
                'paid' => 'Paid',
                'overdue' => 'Overdue',
                'cancelled' => 'Cancelled',
            ])->native(false)->required(),
            Textarea::make('notes')->columnSpanFull(),
        ]);
    }
}
