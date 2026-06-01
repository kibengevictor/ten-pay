<?php

namespace App\Filament\Resources\Units\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UnitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('property_id')
                    ->relationship('property', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('tenant_id')
                    ->relationship('tenant', 'name', fn ($query) => $query->where('role', 'tenant'))
                    ->searchable()
                    ->preload(),
                TextInput::make('name')->maxLength(255)->required(),
                TextInput::make('type')->maxLength(255),
                TextInput::make('rent_amount')->numeric()->prefix('UGX')->required(),
                Select::make('status')
                    ->options([
                        'vacant' => 'Vacant',
                        'occupied' => 'Occupied',
                        'maintenance' => 'Maintenance',
                        'inactive' => 'Inactive',
                    ])
                    ->native(false)
                    ->required(),
                Textarea::make('description')->columnSpanFull(),
            ]);
    }
}
