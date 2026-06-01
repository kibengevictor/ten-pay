<?php

namespace App\Filament\Resources\Payments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('invoice.invoice_number')->label('Invoice')->searchable(),
            TextColumn::make('tenant.name')->label('Tenant')->searchable(),
            TextColumn::make('amount')->money('UGX')->sortable(),
            TextColumn::make('method')->badge()->formatStateUsing(fn (string $state): string => str($state)->headline()->toString()),
            TextColumn::make('provider')->searchable()->toggleable(),
            TextColumn::make('reference')->searchable()->toggleable(),
            TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {'successful' => 'success', 'failed' => 'danger', 'processing' => 'info', 'refunded' => 'gray', default => 'warning'})->formatStateUsing(fn (string $state): string => str($state)->headline()->toString()),
            TextColumn::make('paid_at')->dateTime()->sortable(),
        ])->filters([
            SelectFilter::make('status')->options(['pending' => 'Pending', 'processing' => 'Processing', 'successful' => 'Successful', 'failed' => 'Failed', 'cancelled' => 'Cancelled', 'refunded' => 'Refunded']),
            SelectFilter::make('method')->options(['mobile_money' => 'Mobile Money', 'card' => 'Card', 'cash' => 'Cash', 'bank_transfer' => 'Bank Transfer']),
        ])->recordActions([EditAction::make()])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
