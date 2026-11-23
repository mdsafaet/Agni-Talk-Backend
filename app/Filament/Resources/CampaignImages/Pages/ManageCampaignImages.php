<?php

namespace App\Filament\Resources\CampaignImages\Pages;

use App\Filament\Resources\CampaignImages\CampaignImageResource;
use Filament\Resources\Pages\ManageRecords;

class ManageCampaignImages extends ManageRecords
{
    protected static string $resource = CampaignImageResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}