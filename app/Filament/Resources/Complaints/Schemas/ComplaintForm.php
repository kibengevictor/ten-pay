<?php

namespace App\Filament\Resources\Complaints\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ComplaintForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('tenant_id')->relationship('tenant', 'name', fn ($query) => $query->where('role', 'tenant'))->searchable()->preload()->required(),
            Select::make('unit_id')->relationship('unit', 'name')->searchable()->preload(),
            Select::make('category')->options(['water' => 'Water', 'electricity' => 'Electricity', 'repairs' => 'Repairs', 'security' => 'Security', 'rent_issue' => 'Rent Issue', 'other' => 'Other'])->native(false)->required(),
            Select::make('priority')->options(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent'])->native(false)->required(),
            Select::make('status')->options(['open' => 'Open', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'closed' => 'Closed', 'disputed' => 'Disputed'])->native(false)->required(),
            TextInput::make('subject')->maxLength(255)->required(),
            Textarea::make('description')->required()->columnSpanFull(),
            DateTimePicker::make('resolved_at'),
        ]);
    }
}
