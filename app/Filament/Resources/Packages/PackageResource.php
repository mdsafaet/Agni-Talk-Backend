<?php

namespace App\Filament\Resources\Packages;

use App\Filament\Resources\Packages\Pages\ManagePackages;
use App\Models\Package;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PackageResource extends Resource
{
    protected static ?string $model = Package::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string | BackedEnum | null $navigationIcon =
        'heroicon-o-cube';

    protected static string | UnitEnum | null $navigationGroup =
        'Calling Services';

    protected static ?string $navigationLabel = 'Packages';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Package name')
                    ->placeholder('Talk100')
                    ->required()
                    ->maxLength(255),

                TextInput::make('price')
                    ->label('Price')
                    ->prefix('৳')
                    ->placeholder('49.00')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(99999999.99)
                    ->step(0.01)
                    ->rules(['decimal:0,2'])
                    ->required(),

                TextInput::make('minutes')
                    ->label('Minutes')
                    ->placeholder('100')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(1000000)
                    ->step(1)
                    ->rules(['integer'])
                    ->suffix('minutes')
                    ->required(),

                TextInput::make('validity_days')
                    ->label('Validity')
                    ->placeholder('7')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(3650)
                    ->step(1)
                    ->rules(['integer'])
                    ->suffix('days')
                    ->required(),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Package')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('price')
                    ->label('Price')
                    ->money('BDT')
                    ->sortable(),

                TextColumn::make('minutes')
                    ->label('Minutes')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('validity_days')
                    ->label('Validity')
                    ->suffix(' days')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('d M Y, h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make()
                    ->modalHeading('Edit package')
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Package updated')
                            ->body('Your changes have been saved.')
                            ->duration(4000)
                    ),

                DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete package')
                    ->modalDescription(
                        'Are you sure you want to delete this package? This cannot be undone.'
                    )
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Package deleted')
                            ->body('The package has been removed.')
                            ->duration(4000)
                    ),
            ])
            ->emptyStateHeading('No packages yet')
            ->emptyStateDescription(
                'Click New package to add your first calling package.'
            )
            ->emptyStateIcon('heroicon-o-cube');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePackages::route('/'),
        ];
    }
}