<?php

namespace App\Filament\Resources\Notices\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class NoticesTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->searchable()->sortable(),
            TextColumn::make('author.name')->label('Author')->searchable(),
            TextColumn::make('target')->badge()->formatStateUsing(fn (string $state): string => str($state)->headline()->toString()),
            TextColumn::make('property.name')->label('Property')->placeholder('N/A')->toggleable(),
            TextColumn::make('tenant.name')->label('Tenant')->placeholder('N/A')->toggleable(),
            TextColumn::make('published_at')->dateTime()->sortable(),
        ])->filters([
            SelectFilter::make('target')->options(['all' => 'All Users', 'landlords' => 'Landlords', 'tenants' => 'Tenants', 'property' => 'Specific Property', 'tenant' => 'Specific Tenant']),
        ])->recordActions([EditAction::make()])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
