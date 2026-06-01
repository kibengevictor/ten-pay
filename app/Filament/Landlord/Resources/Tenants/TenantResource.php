<?php

namespace App\Filament\Landlord\Resources\Tenants;

use App\Filament\Landlord\Resources\Tenants\Pages\CreateTenant;
use App\Filament\Landlord\Resources\Tenants\Pages\EditTenant;
use App\Filament\Landlord\Resources\Tenants\Pages\ListTenants;
use App\Models\User;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class TenantResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $navigationLabel = 'Tenants';

    protected static ?string $modelLabel = 'Tenant';

    protected static ?string $pluralModelLabel = 'Tenants';

    protected static UnitEnum|string|null $navigationGroup = 'Tenants';

    public static function canViewAny(): bool
    {
        return auth()->user()?->status === 'active';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('role', 'tenant')
            ->whereHas('rentedUnits.property', fn (Builder $query) => $query->where('landlord_id', auth()->id()));
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Hidden::make('role')->default('tenant'),
            TextInput::make('name')->maxLength(255)->required(),
            TextInput::make('email')->email()->maxLength(255)->unique(ignoreRecord: true)->required(),
            TextInput::make('phone')->tel()->maxLength(255)->helperText('The tenant will receive an email invitation to set their own password.'),
            Select::make('assigned_unit_id')
                ->label('Assigned unit')
                ->options(fn (?User $record): array => \App\Models\Unit::query()
                    ->whereHas('property', fn (Builder $query) => $query->where('landlord_id', auth()->id()))
                    ->where(fn (Builder $query) => $query->whereNull('tenant_id')->orWhere('tenant_id', $record?->id))
                    ->with('property')
                    ->get()
                    ->mapWithKeys(fn ($unit) => [$unit->id => $unit->property->name . ' - ' . $unit->name])
                    ->all())
                ->searchable()
                ->required(),
            Select::make('status')->options(['active' => 'Active', 'suspended' => 'Suspended'])->native(false)->default('active')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->searchable()->sortable(),
            TextColumn::make('email')->searchable()->sortable(),
            TextColumn::make('phone')->searchable()->toggleable(),
            TextColumn::make('rentedUnits.name')->label('Units')->listWithLineBreaks()->bulleted(),
            TextColumn::make('status')->badge()->color(fn (string $state): string => $state === 'active' ? 'success' : 'danger'),
        ])->filters([
            SelectFilter::make('status')->options(['active' => 'Active', 'suspended' => 'Suspended']),
        ])->recordActions([EditAction::make()])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ListTenants::route('/'), 'create' => CreateTenant::route('/create'), 'edit' => EditTenant::route('/{record}/edit')];
    }
}
