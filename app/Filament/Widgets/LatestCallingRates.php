<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\CallingRates\CallingRateResource;
use App\Models\CallingRate;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestCallingRates extends TableWidget
{
    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Recently updated calling rates')
            ->description('The five most recently updated destinations.')
            ->query(
                CallingRate::query()
                    ->latest('updated_at')
                    ->latest('id')
                    ->limit(5)
            )
            ->paginated(false)
            ->columns([
                TextColumn::make('country')
                    ->label('Country'),

                TextColumn::make('prefix')
                    ->label('Prefix')
                    ->badge()
                    ->color('info'),

                TextColumn::make('rate_per_minute')
                    ->label('Rate / minute')
                    ->formatStateUsing(
                        fn ($state): string =>
                            '৳' . number_format((float) $state, 4)
                    ),

                TextColumn::make('updated_at')
                    ->label('Last updated')
                    ->dateTime('d M Y, h:i A'),
            ])
            ->headerActions([
                Action::make('manageRates')
                    ->label('Manage rates')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(CallingRateResource::getUrl('index')),
            ])
            ->emptyStateHeading('No calling rates yet')
            ->emptyStateDescription(
                'Use Manage rates to add your first destination.'
            )
            ->emptyStateIcon('heroicon-o-globe-alt');
    }
}