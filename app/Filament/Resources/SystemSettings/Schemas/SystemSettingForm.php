<?php

namespace App\Filament\Resources\SystemSettings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SystemSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('key')->maxLength(255)->unique(ignoreRecord: true)->required(),
            Textarea::make('value')->columnSpanFull(),
            Select::make('group')->options(['general' => 'General', 'billing' => 'Billing', 'payments' => 'Payments', 'notifications' => 'Notifications'])->native(false)->required(),
            Toggle::make('is_public')->label('Public setting'),
        ]);
    }
}
