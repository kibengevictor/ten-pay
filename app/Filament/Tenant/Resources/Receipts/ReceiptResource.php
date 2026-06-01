<?php

namespace App\Filament\Tenant\Resources\Receipts;

use App\Filament\Tenant\Resources\Receipts\Pages\ListReceipts;
use App\Models\Receipt;
use BackedEnum;
use Filament\Actions\Action;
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

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereHas('payment', fn (Builder $query) => $query->where('tenant_id', auth()->id()));
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('receipt_number')->searchable()->sortable(),
            TextColumn::make('payment.invoice.invoice_number')->label('Invoice'),
            TextColumn::make('payment.reference')->label('Payment Ref')->searchable(),
            TextColumn::make('amount')->money('UGX')->sortable(),
            TextColumn::make('issued_at')->dateTime()->sortable(),
        ])->recordActions([
            Action::make('print')
                ->label('Print')
                ->icon('heroicon-o-printer')
                ->url(fn (Receipt $record): string => route('tenant.receipts.print', $record))
                ->openUrlInNewTab(),
            Action::make('pdf')
                ->label('Download PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(fn (Receipt $record): string => route('tenant.receipts.pdf', $record)),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListReceipts::route('/')];
    }
}
