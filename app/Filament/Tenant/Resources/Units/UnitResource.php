<?php

namespace App\Filament\Tenant\Resources\Units;

use App\Filament\Tenant\Resources\Units\Pages\ListUnits;
use App\Models\Unit;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class UnitResource extends Resource
{
    protected static ?string $model = Unit::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHomeModern;

    protected static UnitEnum|string|null $navigationGroup = 'My Tenancy';

    protected static ?string $navigationLabel = 'My Unit';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('tenant_id', auth()->id());
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('property.name')->label('Property')->searchable(),
            TextColumn::make('name')->label('Unit')->searchable(),
            TextColumn::make('type'),
            TextColumn::make('rent_amount')->money('UGX'),
            TextColumn::make('status')->badge(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListUnits::route('/')];
    }
}
