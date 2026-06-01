<?php

namespace App\Filament\Landlord\Resources\Payments;

use App\Filament\Landlord\Resources\Payments\Pages\ListPayments;
use App\Models\Payment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;
    protected static UnitEnum|string|null $navigationGroup = 'Billing';
    protected static ?int $navigationSort = 2;

    public static function canViewAny(): bool
    {
        return auth()->user()?->status === 'active';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereHas('invoice.unit.property', fn (Builder $query) => $query->where('landlord_id', auth()->id()));
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('invoice.invoice_number')->label('Invoice')->searchable(),
            TextColumn::make('tenant.name')->label('Tenant')->searchable(),
            TextColumn::make('amount')->money('UGX')->sortable(),
            TextColumn::make('method')->badge()->formatStateUsing(fn (string $state): string => str($state)->headline()->toString()),
            TextColumn::make('reference')->searchable()->toggleable(),
            TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {'successful' => 'success', 'failed' => 'danger', 'processing' => 'info', 'refunded' => 'gray', default => 'warning'})->formatStateUsing(fn (string $state): string => str($state)->headline()->toString()),
            TextColumn::make('paid_at')->dateTime()->sortable(),
        ])->filters([SelectFilter::make('status')->options(['pending' => 'Pending', 'processing' => 'Processing', 'successful' => 'Successful', 'failed' => 'Failed', 'cancelled' => 'Cancelled', 'refunded' => 'Refunded'])]);
    }

    public static function getPages(): array
    {
        return ['index' => ListPayments::route('/')];
    }
}
