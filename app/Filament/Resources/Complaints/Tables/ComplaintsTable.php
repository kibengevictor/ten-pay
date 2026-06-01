<?php

namespace App\Filament\Resources\Complaints\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ComplaintsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('subject')->searchable()->sortable(),
            TextColumn::make('tenant.name')->label('Tenant')->searchable(),
            TextColumn::make('unit.name')->label('Unit')->placeholder('N/A')->searchable(),
            TextColumn::make('category')->badge()->formatStateUsing(fn (string $state): string => str($state)->headline()->toString()),
            TextColumn::make('priority')->badge()->color(fn (string $state): string => match ($state) {'urgent' => 'danger', 'high' => 'warning', 'medium' => 'info', default => 'gray'})->formatStateUsing(fn (string $state): string => str($state)->headline()->toString()),
            TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {'resolved', 'closed' => 'success', 'disputed' => 'danger', 'in_progress' => 'info', default => 'warning'})->formatStateUsing(fn (string $state): string => str($state)->headline()->toString()),
            TextColumn::make('created_at')->dateTime()->sortable(),
        ])->filters([
            SelectFilter::make('category')->options(['water' => 'Water', 'electricity' => 'Electricity', 'repairs' => 'Repairs', 'security' => 'Security', 'rent_issue' => 'Rent Issue', 'other' => 'Other']),
            SelectFilter::make('priority')->options(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent']),
            SelectFilter::make('status')->options(['open' => 'Open', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'closed' => 'Closed', 'disputed' => 'Disputed']),
        ])->recordActions([EditAction::make()])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
