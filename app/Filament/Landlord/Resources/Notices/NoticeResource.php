<?php

namespace App\Filament\Landlord\Resources\Notices;

use App\Filament\Landlord\Resources\Notices\Pages\CreateNotice;
use App\Filament\Landlord\Resources\Notices\Pages\EditNotice;
use App\Filament\Landlord\Resources\Notices\Pages\ListNotices;
use App\Models\Notice;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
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

class NoticeResource extends Resource
{
    protected static ?string $model = Notice::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;
    protected static UnitEnum|string|null $navigationGroup = 'Support';
    protected static ?int $navigationSort = 2;

    public static function canViewAny(): bool
    {
        return auth()->user()?->status === 'active';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('author_id', auth()->id());
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Hidden::make('author_id')->default(fn () => auth()->id()),
            Select::make('target')->options(['tenants' => 'All My Tenants', 'property' => 'Specific Property', 'tenant' => 'Specific Tenant'])->native(false)->required(),
            Select::make('property_id')->relationship('property', 'name', fn (Builder $query) => $query->where('landlord_id', auth()->id()))->searchable()->preload(),
            Select::make('tenant_id')->relationship('tenant', 'name', fn (Builder $query) => $query->where('role', 'tenant')->whereHas('rentedUnits.property', fn (Builder $propertyQuery) => $propertyQuery->where('landlord_id', auth()->id())))->searchable()->preload(),
            TextInput::make('title')->maxLength(255)->required(),
            Textarea::make('body')->required()->columnSpanFull(),
            DateTimePicker::make('published_at'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->searchable()->sortable(),
            TextColumn::make('target')->badge()->formatStateUsing(fn (string $state): string => str($state)->headline()->toString()),
            TextColumn::make('property.name')->label('Property')->placeholder('N/A')->toggleable(),
            TextColumn::make('tenant.name')->label('Tenant')->placeholder('N/A')->toggleable(),
            TextColumn::make('published_at')->dateTime()->sortable(),
        ])->filters([SelectFilter::make('target')->options(['tenants' => 'All My Tenants', 'property' => 'Specific Property', 'tenant' => 'Specific Tenant'])])->recordActions([EditAction::make()])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ListNotices::route('/'), 'create' => CreateNotice::route('/create'), 'edit' => EditNotice::route('/{record}/edit')];
    }
}
