<?php

namespace App\Filament\Resources\Notices\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class NoticeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('author_id')->relationship('author', 'name')->searchable()->preload()->required(),
            Select::make('target')->options(['all' => 'All Users', 'landlords' => 'Landlords', 'tenants' => 'Tenants', 'property' => 'Specific Property', 'tenant' => 'Specific Tenant'])->native(false)->required(),
            Select::make('property_id')->relationship('property', 'name')->searchable()->preload(),
            Select::make('tenant_id')->relationship('tenant', 'name', fn ($query) => $query->where('role', 'tenant'))->searchable()->preload(),
            TextInput::make('title')->maxLength(255)->required(),
            Textarea::make('body')->required()->columnSpanFull(),
            DateTimePicker::make('published_at'),
        ]);
    }
}
