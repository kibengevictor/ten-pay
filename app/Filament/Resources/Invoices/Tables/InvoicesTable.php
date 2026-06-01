<?php

namespace App\Filament\Resources\Invoices\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class InvoicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('invoice_number')->searchable()->sortable(),
                TextColumn::make('tenant.name')->label('Tenant')->searchable(),
                TextColumn::make('unit.name')->label('Unit')->searchable(),
                TextColumn::make('amount')->money('UGX')->sortable(),
                TextColumn::make('paid_amount')->money('UGX')->sortable(),
                TextColumn::make('due_date')->date()->sortable(),
                TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                    'paid' => 'success',
                    'partially_paid' => 'info',
                    'overdue' => 'danger',
                    'cancelled' => 'gray',
                    default => 'warning',
                })->formatStateUsing(fn (string $state): string => str($state)->headline()->toString()),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'pending' => 'Pending',
                    'partially_paid' => 'Partially Paid',
                    'paid' => 'Paid',
                    'overdue' => 'Overdue',
                    'cancelled' => 'Cancelled',
                ]),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
