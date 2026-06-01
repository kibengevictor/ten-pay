<?php

namespace App\Filament\Tenant\Resources\Notices\Pages;

use App\Filament\Tenant\Resources\Notices\NoticeResource;
use Filament\Resources\Pages\ListRecords;

class ListNotices extends ListRecords
{
    protected static string $resource = NoticeResource::class;
}
