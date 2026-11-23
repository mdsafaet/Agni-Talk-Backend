<?php

namespace App\Filament\Resources\Blogs\Pages;

use App\Filament\Resources\Blogs\BlogResource;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;

class ManageBlogs extends ManageRecords
{
    protected static string $resource = BlogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('New blog post')
                ->modalHeading('Create blog post')
                ->createAnother(false)
                ->successNotification(
                    Notification::make()
                        ->success()
                        ->title('Blog post created')
                        ->body('The post has been saved.')
                        ->duration(4000)
                ),
        ];
    }
}