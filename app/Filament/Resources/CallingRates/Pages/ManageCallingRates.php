<?php

namespace App\Filament\Resources\CallingRates\Pages;

use App\Filament\Resources\CallingRates\CallingRateResource;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;

class ManageCallingRates extends ManageRecords
{
    protected static string $resource = CallingRateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('New calling rate')
                ->modalHeading('Create calling rate')
                ->createAnother(false)
                ->successNotification(
                    Notification::make()
                        ->success()
                        ->title('Calling rate created')
                        ->body('The new calling rate has been saved.')
                        ->duration(4000)
                ),
        ];
    }
}