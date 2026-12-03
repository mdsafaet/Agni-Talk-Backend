<?php

namespace App\Filament\Resources\CallingRates;

use App\Filament\Resources\CallingRates\Pages\ManageCallingRates;
use App\Models\CallingRate;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;
use UnitEnum;

class CallingRateResource extends Resource
{
    protected static ?string $model = CallingRate::class;

    protected static ?string $recordTitleAttribute = 'country';

    protected static string | BackedEnum | null $navigationIcon =
        'heroicon-o-globe-alt';

    protected static string | UnitEnum | null $navigationGroup =
        'Calling Services';

    protected static ?string $navigationLabel = 'Calling Rates';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('pulse')
                    ->label('Pulse (seconds)')
                    ->placeholder('15/15')
                    ->helperText('Use the exact tariff value, e.g. 15/15, 60/1 or 60/60.')
                    ->maxLength(20)
                    ->regex('/^[1-9][0-9]{0,5}\/[1-9][0-9]{0,5}$/')
                    ->required(),

                TextInput::make('country')
                    ->label('Country')
                    ->placeholder('Bangladesh')
                    ->required()
                    ->maxLength(100)
                    ->columnSpanFull(),

                TextInput::make('prefix')
                    ->label('Dialing prefix')
                    ->placeholder('+880')
                    ->helperText(
                        'Include + and digits only, for example +880.'
                    )
                    ->required()
                    ->maxLength(10)
                    ->regex('/^\+[1-9][0-9]{0,8}$/')
                    ->rules([
                        fn (Get $get, ?CallingRate $record) =>
                            Rule::unique('calling_rates', 'prefix')
                                ->where('country', $get('country'))
                                ->ignore($record?->getKey()),
                    ])
                    ->validationMessages([
                        'regex' => 'Enter a valid prefix, such as +880.',
                        'unique' => 'This country and prefix already exist.',
                    ]),

                TextInput::make('rate_per_minute')
                    ->label('Rate per minute')
                    ->prefix('৳')
                    ->suffix('/ min')
                    ->placeholder('0.4000')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(999999.9999)
                    ->step(0.0001)
                    ->rules(['decimal:0,4'])
                    ->helperText(
                        'Enter the rate in BDT, with up to 4 decimal places.'
                    )
                    ->required(),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('pulse')->label('Pulse (sec)'),
                TextColumn::make('country')
                    ->label('Country')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('prefix')
                    ->label('Prefix')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                TextColumn::make('rate_per_minute')
                    ->label('Rate / minute')
                    ->formatStateUsing(
                        fn ($state): string =>
                            '৳' . number_format((float) $state, 4)
                    )
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Last updated')
                    ->dateTime('d M Y, h:i A')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('d M Y, h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('country', 'asc')
            ->recordActions([
                EditAction::make()
                    ->modalHeading('Edit calling rate')
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Calling rate updated')
                            ->body('Your changes have been saved.')
                            ->duration(4000)
                    ),

                DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete calling rate')
                    ->modalDescription(
                        'Are you sure you want to delete this calling rate? This cannot be undone.'
                    )
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Calling rate deleted')
                            ->body('The calling rate has been removed.')
                            ->duration(4000)
                    ),
            ])
            ->emptyStateHeading('No calling rates yet')
            ->emptyStateDescription(
                'Click New calling rate to add a destination and its rate.'
            )
            ->emptyStateIcon('heroicon-o-globe-alt');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCallingRates::route('/'),
        ];
    }
}
