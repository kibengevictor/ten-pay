<?php

namespace App\Filament\Tenant\Resources\Complaints;

use App\Filament\Tenant\Resources\Complaints\Pages\CreateComplaint;
use App\Filament\Tenant\Resources\Complaints\Pages\ListComplaints;
use App\Filament\Tenant\Resources\Complaints\Pages\ViewComplaint;
use App\Models\Complaint;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Placeholder;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class ComplaintResource extends Resource
{
    protected static ?string $model = Complaint::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static UnitEnum|string|null $navigationGroup = 'Support';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('tenant_id', auth()->id());
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('unit_id')
                ->label('Unit')
                ->options(fn (): array => \App\Models\Unit::query()->where('tenant_id', auth()->id())->pluck('name', 'id')->all())
                ->required(),
            Select::make('category')->options(['water' => 'Water', 'electricity' => 'Electricity', 'repairs' => 'Repairs', 'security' => 'Security', 'other' => 'Other'])->native(false)->required(),
            Select::make('priority')->options(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent'])->native(false)->default('medium')->required(),
            TextInput::make('subject')->maxLength(255)->required(),
            Textarea::make('description')->rows(5)->required(),
            Placeholder::make('landlord_replies')
                ->label('Landlord replies')
                ->content(fn (?Complaint $record): string => $record?->replies()
                    ->with('author')
                    ->oldest()
                    ->get()
                    ->map(fn ($reply): string => $reply->author?->name.' ('.$reply->created_at->format('d M Y, H:i').'): '.$reply->message)
                    ->implode("\n\n") ?: 'No replies yet.')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('subject')->searchable(),
            TextColumn::make('unit.name')->label('Unit'),
            TextColumn::make('category')->badge(),
            TextColumn::make('priority')->badge(),
            TextColumn::make('status')->badge(),
            TextColumn::make('created_at')->dateTime()->sortable(),
        ])->filters([
            SelectFilter::make('status')->options(['open' => 'Open', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'closed' => 'Closed']),
        ])->recordActions([
            ViewAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListComplaints::route('/'), 'create' => CreateComplaint::route('/create'), 'view' => ViewComplaint::route('/{record}')];
    }
}
