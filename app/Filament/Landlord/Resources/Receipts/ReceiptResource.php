<?php

namespace App\Filament\Landlord\Resources\Receipts;

use App\Filament\Landlord\Resources\Receipts\Pages\ListReceipts;
use App\Models\Receipt;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class ReceiptResource extends Resource
{
    protected static ?string $model = Receipt::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedReceiptPercent;

    protected static UnitEnum|string|null $navigationGroup = 'Billing';

    protected static ?int $navigationSort = 3;

    public static function canViewAny(): bool
    {
        return auth()->user()?->status === 'active';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereHas('payment.invoice.unit.property', fn (Builder $query) => $query->where('landlord_id', auth()->id()));
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('receipt_number')->searchable()->sortable(),
            TextColumn::make('payment.reference')->label('Payment Ref')->searchable(),
            TextColumn::make('payment.tenant.name')->label('Tenant')->searchable(),
            TextColumn::make('amount')->money('UGX')->sortable(),
            TextColumn::make('issued_at')->dateTime()->sortable(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListReceipts::route('/')];
    }
}
