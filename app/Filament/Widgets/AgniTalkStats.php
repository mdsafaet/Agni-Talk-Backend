<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\CallingRates\CallingRateResource;
use App\Filament\Resources\Packages\PackageResource;
use App\Models\CallingRate;
use App\Models\Package;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AgniTalkStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = null;

    protected ?string $heading = 'Calling services overview';

    protected ?string $description =
        'A summary of your packages and destination rates.';

    protected function getStats(): array
    {
        $packageCount = Package::query()->count();

        $destinationCount = CallingRate::query()
            ->distinct()
            ->count('country');

        $lowestPackagePrice = Package::query()->min('price');

        $lowestCallingRate = CallingRate::query()
            ->min('rate_per_minute');

        return [
            Stat::make(
                'Packages',
                number_format($packageCount),
            )
                ->description('Manage calling packages')
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary')
                ->url(PackageResource::getUrl('index')),

            Stat::make(
                'Destinations',
                number_format($destinationCount),
            )
                ->description('Countries with configured rates')
                ->descriptionIcon('heroicon-m-globe-alt')
                ->color('success')
                ->url(CallingRateResource::getUrl('index')),

            Stat::make(
                'Lowest package price',
                $lowestPackagePrice === null
                    ? '—'
                    : '৳' . number_format((float) $lowestPackagePrice, 2),
            )
                ->description('Starting package price')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning')
                ->url(PackageResource::getUrl('index')),

            Stat::make(
                'Lowest calling rate',
                $lowestCallingRate === null
                    ? '—'
                    : '৳' . number_format((float) $lowestCallingRate, 4),
            )
                ->description('Per minute')
                ->descriptionIcon('heroicon-m-phone')
                ->color('info')
                ->url(CallingRateResource::getUrl('index')),
        ];
    }
}