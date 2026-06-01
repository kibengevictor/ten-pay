<?php

namespace App\Filament\Tenant\Resources\Notices;

use App\Filament\Tenant\Resources\Notices\Pages\ListNotices;
use App\Models\Notice;
use BackedEnum;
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

    protected static UnitEnum|string|null $navigationGroup = 'Communication';

    public static function getEloquentQuery(): Builder
    {
        $tenantId = auth()->id();
        $propertyIds = \App\Models\Unit::query()->where('tenant_id', $tenantId)->pluck('property_id');

        return parent::getEloquentQuery()
            ->whereNotNull('published_at')
            ->where(fn (Builder $query) => $query
                ->where('tenant_id', $tenantId)
                ->orWhereIn('property_id', $propertyIds)
                ->orWhere('target', 'all')
                ->orWhere(fn (Builder $broadcast) => $broadcast
                    ->where('target', 'tenants')
                    ->whereHas('author.properties.units', fn (Builder $units) => $units->where('tenant_id', $tenantId))));
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->searchable()->sortable(),
            TextColumn::make('author.name')->label('From'),
            TextColumn::make('target')->badge(),
            TextColumn::make('property.name')->label('Property')->toggleable(),
            TextColumn::make('body')->limit(80)->wrap(),
            TextColumn::make('published_at')->dateTime()->sortable(),
        ])->filters([
            SelectFilter::make('target')->options(['all' => 'All', 'tenants' => 'Tenants', 'property' => 'Property', 'tenant' => 'Tenant']),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListNotices::route('/')];
    }
}
