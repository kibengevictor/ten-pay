<?php

namespace App\Filament\Landlord\Resources\Invoices;

use App\Filament\Landlord\Resources\Invoices\Pages\CreateInvoice;
use App\Filament\Landlord\Resources\Invoices\Pages\EditInvoice;
use App\Filament\Landlord\Resources\Invoices\Pages\ListInvoices;
use App\Models\Invoice;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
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

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentCurrencyDollar;

    protected static UnitEnum|string|null $navigationGroup = 'Billing';

    public static function canViewAny(): bool
    {
        return auth()->user()?->status === 'active';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereHas('unit.property', fn (Builder $query) => $query->where('landlord_id', auth()->id()));
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('tenant_id')->relationship('tenant', 'name', fn (Builder $query) => $query->where('role', 'tenant')->whereHas('rentedUnits.property', fn (Builder $propertyQuery) => $propertyQuery->where('landlord_id', auth()->id())))->searchable()->preload()->required(),
            Select::make('unit_id')->relationship('unit', 'name', fn (Builder $query) => $query->whereHas('property', fn (Builder $propertyQuery) => $propertyQuery->where('landlord_id', auth()->id())))->searchable()->preload()->required(),
            DatePicker::make('billing_period')->default(now()->startOfMonth())->required(),
            TextInput::make('invoice_number')->maxLength(255)->unique(ignoreRecord: true)->placeholder('Auto-generated if left blank'),
            TextInput::make('amount')->numeric()->prefix('UGX')->required(),
            TextInput::make('paid_amount')->numeric()->prefix('UGX')->default(0)->required(),
            DatePicker::make('due_date')->required(),
            Select::make('status')->options(['pending' => 'Pending', 'partially_paid' => 'Partially Paid', 'paid' => 'Paid', 'overdue' => 'Overdue', 'cancelled' => 'Cancelled'])->native(false)->required(),
            Textarea::make('notes')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('invoice_number')->searchable()->sortable(),
            TextColumn::make('tenant.name')->label('Tenant')->searchable(),
            TextColumn::make('unit.name')->label('Unit')->searchable(),
            TextColumn::make('amount')->money('UGX')->sortable(),
            TextColumn::make('paid_amount')->money('UGX')->sortable(),
            TextColumn::make('due_date')->date()->sortable(),
            TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {'paid' => 'success', 'partially_paid' => 'info', 'overdue' => 'danger', 'cancelled' => 'gray', default => 'warning'})->formatStateUsing(fn (string $state): string => str($state)->headline()->toString()),
        ])->filters([SelectFilter::make('status')->options(['pending' => 'Pending', 'partially_paid' => 'Partially Paid', 'paid' => 'Paid', 'overdue' => 'Overdue', 'cancelled' => 'Cancelled'])])->recordActions([EditAction::make()])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ListInvoices::route('/'), 'create' => CreateInvoice::route('/create'), 'edit' => EditInvoice::route('/{record}/edit')];
    }
}
