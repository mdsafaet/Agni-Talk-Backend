<?php

namespace App\Filament\Resources\CampaignImages;

use App\Filament\Resources\CampaignImages\Pages\ManageCampaignImages;
use App\Models\CampaignImage;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class CampaignImageResource extends Resource
{
    protected static ?string $model = CampaignImage::class;

    protected static string | BackedEnum | null $navigationIcon =
        'heroicon-o-photo';

    protected static string | UnitEnum | null $navigationGroup =
        'Content';

    protected static ?string $navigationLabel = 'Campaign Image';

    protected static ?string $modelLabel = 'Campaign Image';

    protected static ?string $pluralModelLabel = 'Campaign Image';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->label('Campaign image')
                    ->image()
                    ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                    ])
                    ->disk('public')
                    ->directory('campaign-images')
                    ->visibility('public')
                    ->maxSize(4096)
                    ->imagePreviewHeight('280')
                    ->helperText(
                        'Upload JPG, PNG or WebP. Maximum 4 MB. '
                        . 'A square image around 1000 × 1000 px is recommended.'
                    )
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Preview')
                    ->disk('public')
                    ->visibility('public')
                    ->imageHeight(100),

                TextColumn::make('placement')
                    ->label('Website section')
                    ->state('Home — Final CTA'),

                TextColumn::make('updated_at')
                    ->label('Last updated')
                    ->dateTime('d M Y, h:i A'),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Change image')
                    ->modalHeading('Update campaign image')
                    ->modalSubmitActionLabel('Save image')
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Campaign image updated')
                            ->body('The image has been saved successfully.')
                            ->duration(4000)
                    ),
            ])
            ->paginated(false);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCampaignImages::route('/'),
        ];
    }
}