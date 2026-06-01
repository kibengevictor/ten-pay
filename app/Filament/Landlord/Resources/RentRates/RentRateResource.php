<?php

namespace App\Filament\Landlord\Resources\RentRates;

use App\Filament\Landlord\Resources\RentRates\Pages\ListRentRates;
use App\Models\UnitRentRate;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class RentRateResource extends Resource
{
    protected static ?string $model = UnitRentRate::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowTrendingUp;
    protected static UnitEnum|string|null $navigationGroup = 'Properties';
    protected static ?string $navigationLabel = 'Rent History';
    protected static ?string $modelLabel = 'Rent History';
    protected static ?int $navigationSort = 3;

    public static function canViewAny(): bool
    {
        return auth()->user()?->status === 'active';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('unit.property', fn (Builder $query) => $query->where('landlord_id', auth()->id()));
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('unit.property.name')->label('Property')->searchable(),
                TextColumn::make('unit.name')->label('Unit')->searchable(),
                TextColumn::make('old_amount')->label('Previous rent')->money('UGX')->placeholder('Initial rate'),
                TextColumn::make('new_amount')->label('New rent')->money('UGX'),
                TextColumn::make('reason')->wrap(),
                TextColumn::make('changedBy.name')->label('Changed by')->placeholder('System'),
                TextColumn::make('effective_from')->dateTime()->sortable(),
            ])
            ->defaultSort('effective_from', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ListRentRates::route('/')];
    }
}
