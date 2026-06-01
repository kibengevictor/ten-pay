<?php

namespace App\Filament\Tenant\Resources\Invoices;

use App\Filament\Tenant\Resources\Invoices\Pages\ListInvoices;
use App\Models\Invoice;
use App\Services\PaymentProcessor;
use Filament\Actions\Action;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static UnitEnum|string|null $navigationGroup = 'Billing';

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
            TextColumn::make('invoice_number')->searchable()->sortable(),
            TextColumn::make('unit.name')->label('Unit'),
            TextColumn::make('amount')->money('UGX')->sortable(),
            TextColumn::make('paid_amount')->money('UGX')->sortable(),
            TextColumn::make('due_date')->date()->sortable(),
            TextColumn::make('status')->badge(),
        ])->filters([
            SelectFilter::make('status')->options(['pending' => 'Pending', 'partially_paid' => 'Partially Paid', 'paid' => 'Paid', 'overdue' => 'Overdue']),
        ])->recordActions([
            Action::make('pay')
                ->label('Pay')
                ->icon('heroicon-o-credit-card')
                ->color('success')
                ->visible(fn (Invoice $record): bool => $record->status !== 'paid')
                ->requiresConfirmation()
                ->modalHeading('Pay invoice')
                ->modalDescription('You will continue to Flutterwave to authorize the payment. TenPay updates the invoice only after gateway verification.')
                ->schema([
                    Select::make('method')
                        ->label('Payment method')
                        ->options([
                            'mobile_money' => 'Uganda Mobile Money',
                            'card' => 'Card',
                        ])
                        ->default('mobile_money')
                        ->required(),
                ])
                ->action(function (Invoice $record, array $data) {
                    $payment = app(PaymentProcessor::class)->initiate($record, $data['method']);

                    return redirect()->away($payment->checkout_url);
                }),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListInvoices::route('/')];
    }
}
