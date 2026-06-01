<?php

namespace App\Filament\Landlord\Resources\Complaints;

use App\Filament\Landlord\Resources\Complaints\Pages\EditComplaint;
use App\Filament\Landlord\Resources\Complaints\Pages\ListComplaints;
use App\Models\Complaint;
use App\Models\ComplaintReply;
use App\Services\BrevoSmsService;
use Filament\Actions\Action;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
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
            TextInput::make('subject')->disabled(),
            Textarea::make('description')->disabled()->columnSpanFull(),
            Select::make('status')->options(['open' => 'Open', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'closed' => 'Closed', 'disputed' => 'Disputed'])->native(false)->required(),
            DateTimePicker::make('resolved_at'),
            Placeholder::make('reply_thread')
                ->label('Reply history')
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
            TextColumn::make('subject')->searchable()->sortable(),
            TextColumn::make('tenant.name')->label('Tenant')->searchable(),
            TextColumn::make('unit.name')->label('Unit')->searchable(),
            TextColumn::make('priority')->badge()->color(fn (string $state): string => match ($state) {'urgent' => 'danger', 'high' => 'warning', 'medium' => 'info', default => 'gray'}),
            TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {'resolved', 'closed' => 'success', 'disputed' => 'danger', 'in_progress' => 'info', default => 'warning'})->formatStateUsing(fn (string $state): string => str($state)->headline()->toString()),
            TextColumn::make('replies_count')->counts('replies')->label('Replies'),
        ])->filters([SelectFilter::make('status')->options(['open' => 'Open', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'closed' => 'Closed', 'disputed' => 'Disputed'])])->recordActions([
            Action::make('reply')
                ->icon('heroicon-o-chat-bubble-bottom-center-text')
                ->schema([
                    Textarea::make('message')->required()->rows(4),
                ])
                ->action(function (Complaint $record, array $data): void {
                    ComplaintReply::query()->create([
                        'complaint_id' => $record->id,
                        'author_id' => auth()->id(),
                        'message' => $data['message'],
                    ]);

                    if ($record->status === 'open') {
                        $record->update(['status' => 'in_progress']);
                    }

                    app(BrevoSmsService::class)->send(
                        $record->tenant,
                        'TenPay: your complaint "'.$record->subject.'" has a new landlord reply.',
                        'complaint-reply',
                    );
                }),
            EditAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListComplaints::route('/'), 'edit' => EditComplaint::route('/{record}/edit')];
    }
}
