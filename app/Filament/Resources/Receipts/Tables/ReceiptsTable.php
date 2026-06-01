<?php

namespace App\Filament\Resources\Receipts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReceiptsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('receipt_number')->searchable()->sortable(),
            TextColumn::make('payment.reference')->label('Payment Ref')->searchable(),
            TextColumn::make('payment.tenant.name')->label('Tenant')->searchable(),
            TextColumn::make('amount')->money('UGX')->sortable(),
            TextColumn::make('issued_at')->dateTime()->sortable(),
        ])->recordActions([EditAction::make()])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
