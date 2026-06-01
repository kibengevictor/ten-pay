<?php

namespace App\Filament\Landlord\Resources\Units;

use App\Filament\Landlord\Resources\Units\Pages\CreateUnit;
use App\Filament\Landlord\Resources\Units\Pages\EditUnit;
use App\Filament\Landlord\Resources\Units\Pages\ListUnits;
use App\Models\Unit;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class UnitResource extends Resource
{
    protected static ?string $model = Unit::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHomeModern;

    protected static UnitEnum|string|null $navigationGroup = 'Properties';

    protected static ?int $navigationSort = 2;

    public static function canViewAny(): bool
    {
        return auth()->user()?->status === 'active';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereHas('property', fn (Builder $query) => $query->where('landlord_id', auth()->id()));
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('property_id')->relationship('property', 'name', fn (Builder $query) => $query->where('landlord_id', auth()->id()))->searchable()->preload()->required(),
            Select::make('tenant_id')->relationship('tenant', 'name', fn (Builder $query) => $query->where('role', 'tenant')->whereHas('rentedUnits.property', fn (Builder $propertyQuery) => $propertyQuery->where('landlord_id', auth()->id())))->searchable()->preload(),
            TextInput::make('name')->maxLength(255)->required(),
            TextInput::make('type')->maxLength(255),
            TextInput::make('rent_amount')->numeric()->prefix('UGX')->required(),
            Select::make('status')->options(['vacant' => 'Vacant', 'occupied' => 'Occupied', 'maintenance' => 'Maintenance', 'inactive' => 'Inactive'])->native(false)->required(),
            Textarea::make('description')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->searchable()->sortable(),
            TextColumn::make('property.name')->label('Property')->searchable()->sortable(),
            TextColumn::make('tenant.name')->label('Tenant')->placeholder('Unassigned')->searchable(),
            TextColumn::make('rent_amount')->money('UGX')->sortable(),
            TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {'occupied' => 'success', 'vacant' => 'warning', 'maintenance' => 'info', default => 'gray'})->formatStateUsing(fn (string $state): string => str($state)->headline()->toString()),
        ])->filters([
            SelectFilter::make('status')->options(['vacant' => 'Vacant', 'occupied' => 'Occupied', 'maintenance' => 'Maintenance', 'inactive' => 'Inactive']),
        ])->recordActions([EditAction::make()])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ListUnits::route('/'), 'create' => CreateUnit::route('/create'), 'edit' => EditUnit::route('/{record}/edit')];
    }
}
