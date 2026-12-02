<?php

namespace App\Filament\Resources\Packages;

use App\Filament\Resources\Packages\Pages\ManagePackages;
use App\Models\Package;
use BackedEnum;
use Closure;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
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
                    ->label('Package name — English')
                    ->placeholder('Talk 500 Pack')
                    ->required()
                    ->maxLength(255),

                TextInput::make('name_bn')
                    ->label('Package name — বাংলা')
                    ->placeholder('টক ৫০০ প্যাক')
                    ->maxLength(255),

                TextInput::make('price')
                    ->label('Price')
                    ->prefix('৳')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(99999999.99)
                    ->step(0.01)
                    ->rules(['decimal:0,2'])
                    ->required(),

                TextInput::make('validity_days')
                    ->label('Validity')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(3650)
                    ->step(1)
                    ->rules(['integer'])
                    ->suffix('days')
                    ->required(),

                TextInput::make('minutes')
                    ->label('Total minutes including bonus')
                    ->helperText(
                        'For 500 + 50 bonus minutes, enter 550.'
                    )
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(1000000)
                    ->step(1)
                    ->rules(['integer'])
                    ->required(),

                TextInput::make('bonus_minutes')
                    ->label('Bonus minutes')
                    ->helperText(
                        'Already included in total minutes. Enter 0 for no bonus.'
                    )
                    ->numeric()
                    ->default(0)
                    ->minValue(0)
                    ->maxValue(1000000)
                    ->step(1)
                    ->required()
                    ->rules([
                        'integer',

                        fn (Get $get): Closure =>
                            function (
                                string $attribute,
                                mixed $value,
                                Closure $fail
                            ) use ($get): void {
                                $total = $get('minutes');

                                if (
                                    is_numeric($value)
                                    && is_numeric($total)
                                    && (float) $value > (float) $total
                                ) {
                                    $fail(
                                        'Bonus minutes cannot exceed total minutes.'
                                    );
                                }
                            },
                    ]),

                Textarea::make('description')
                    ->label('Description — English')
                    ->rows(3)
                    ->maxLength(2000)
                    ->required()
                    ->columnSpanFull(),

                Textarea::make('description_bn')
                    ->label('Description — বাংলা')
                    ->rows(3)
                    ->maxLength(2000)
                    ->columnSpanFull(),

                TextInput::make('badge')
                    ->label('Badge — English')
                    ->placeholder('Best Value')
                    ->helperText('Leave empty to hide the badge.')
                    ->maxLength(100),

                TextInput::make('badge_bn')
                    ->label('Badge — বাংলা')
                    ->placeholder('সেরা মূল্য')
                    ->maxLength(100),

                Toggle::make('is_highlighted')
                    ->label('Highlight this package')
                    ->default(false),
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
                    ->money('BDT')
                    ->sortable(),

                TextColumn::make('minutes')
                    ->label('Total minutes')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('bonus_minutes')
                    ->label('Bonus')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('validity_days')
                    ->label('Validity')
                    ->suffix(' days')
                    ->sortable(),

                TextColumn::make('badge')
                    ->label('Badge')
                    ->placeholder('—'),

                IconColumn::make('is_highlighted')
                    ->label('Highlighted')
                    ->boolean(),

                TextColumn::make('updated_at')
                    ->label('Updated')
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
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Package deleted')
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