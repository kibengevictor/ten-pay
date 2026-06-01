<?php

namespace App\Filament\Landlord\Resources\Properties;

use App\Filament\Landlord\Resources\Properties\Pages\CreateProperty;
use App\Filament\Landlord\Resources\Properties\Pages\EditProperty;
use App\Filament\Landlord\Resources\Properties\Pages\ListProperties;
use App\Models\Property;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Hidden;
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

class PropertyResource extends Resource
{
    protected static ?string $model = Property::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static UnitEnum|string|null $navigationGroup = 'Properties';

    protected static ?int $navigationSort = 1;

    public static function canViewAny(): bool
    {
        return auth()->user()?->status === 'active';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('landlord_id', auth()->id());
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Hidden::make('landlord_id')->default(fn () => auth()->id()),
            TextInput::make('name')->maxLength(255)->required(),
            Select::make('type')->options(['residential' => 'Residential', 'commercial' => 'Commercial', 'hostel' => 'Hostel', 'apartment' => 'Apartment'])->native(false)->required(),
            TextInput::make('address')->maxLength(255)->required(),
            TextInput::make('city')->maxLength(255),
            Select::make('status')->options(['active' => 'Active', 'inactive' => 'Inactive'])->native(false)->required(),
            Textarea::make('description')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->searchable()->sortable(),
            TextColumn::make('type')->badge()->formatStateUsing(fn (string $state): string => str($state)->headline()->toString()),
            TextColumn::make('address')->searchable()->toggleable(),
            TextColumn::make('city')->searchable()->toggleable(),
            TextColumn::make('status')->badge()->color(fn (string $state): string => $state === 'active' ? 'success' : 'gray')->formatStateUsing(fn (string $state): string => str($state)->headline()->toString()),
            TextColumn::make('units_count')->counts('units')->label('Units')->sortable(),
        ])->filters([
            SelectFilter::make('status')->options(['active' => 'Active', 'inactive' => 'Inactive']),
        ])->recordActions([EditAction::make()])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProperties::route('/'),
            'create' => CreateProperty::route('/create'),
            'edit' => EditProperty::route('/{record}/edit'),
        ];
    }
}
