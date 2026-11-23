<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Packages\PackageResource;
use App\Models\Package;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestPackages extends TableWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Latest packages')
            ->description('Your five most recently created packages.')
            ->query(
                Package::query()
                    ->latest('created_at')
                    ->latest('id')
                    ->limit(5)
            )
            ->paginated(false)
            ->columns([
                TextColumn::make('name')
                    ->label('Package'),

                TextColumn::make('price')
                    ->label('Price')
                    ->money('BDT'),

                TextColumn::make('minutes')
                    ->label('Minutes')
                    ->numeric(),

                TextColumn::make('validity_days')
                    ->label('Validity')
                    ->suffix(' days'),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('d M Y'),
            ])
            ->headerActions([
                Action::make('managePackages')
                    ->label('Manage packages')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(PackageResource::getUrl('index')),
            ])
            ->emptyStateHeading('No packages yet')
            ->emptyStateDescription(
                'Use Manage packages to create your first package.'
            )
            ->emptyStateIcon('heroicon-o-cube');
    }
}