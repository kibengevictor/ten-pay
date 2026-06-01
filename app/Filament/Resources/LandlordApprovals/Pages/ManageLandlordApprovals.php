<?php

namespace App\Filament\Resources\LandlordApprovals\Pages;

use App\Filament\Resources\LandlordApprovals\LandlordApprovalResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageLandlordApprovals extends ManageRecords
{
    protected static string $resource = LandlordApprovalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
