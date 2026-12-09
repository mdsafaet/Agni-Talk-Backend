<?php

namespace App\Filament\Resources\Inquiries;

use App\Filament\Resources\Inquiries\Pages\ManageInquiries;
use App\Models\Inquiry;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class InquiryResource extends Resource
{
    protected static ?string $model = Inquiry::class;

    protected static ?string $recordTitleAttribute = 'subject';

    protected static string | BackedEnum | null $navigationIcon =
        'heroicon-o-inbox';

    protected static string | UnitEnum | null $navigationGroup =
        'Support';

    protected static ?string $navigationLabel = 'Inquiries';

    protected static ?int $navigationSort = 1;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $count = Inquiry::query()
            ->where('status', 'new')
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string | array | null
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('reference_display')
                    ->label('Enquiry Reference')
                    ->formatStateUsing(
                        fn (?Inquiry $record): string => $record
                            ? 'AGNI-' . $record->id
                            : ''
                    )
                    ->disabled()
                    ->dehydrated(false),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'new' => 'New',
                        'in_progress' => 'In progress',
                        'resolved' => 'Resolved',
                    ])
                    ->required(),

                TextInput::make('name')
                    ->label('Name')
                    ->disabled()
                    ->dehydrated(false),

                TextInput::make('email')
                    ->label('Email')
                    ->disabled()
                    ->dehydrated(false),

                TextInput::make('phone')
                    ->label('Phone')
                    ->disabled()
                    ->dehydrated(false),

                TextInput::make('subject')
                    ->label('Subject')
                    ->disabled()
                    ->dehydrated(false)
                    ->columnSpanFull(),

                Textarea::make('message')
                    ->label('Message')
                    ->rows(8)
                    ->disabled()
                    ->dehydrated(false)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('Reference')
                    ->formatStateUsing(
                        fn ($state): string => 'AGNI-' . $state
                    )
                    ->badge()
                    ->color('primary')
                    ->searchable(
                        query: function (
                            Builder $query,
                            string $search
                        ): Builder {
                            $id = preg_replace(
                                '/^AGNI-/i',
                                '',
                                trim($search)
                            );

                            if (! ctype_digit($id)) {
                                return $query->whereRaw('1 = 0');
                            }

                            return $query->where(
                                $query->getModel()->qualifyColumn('id'),
                                $id
                            );
                        }
                    )
                    ->sortable()
                    ->copyable()
                    ->copyableState(
                        fn (Inquiry $record): string =>
                            'AGNI-' . $record->id
                    )
                    ->copyMessage('Reference copied')
                    ->copyMessageDuration(1500),

                TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('subject')
                    ->label('Subject')
                    ->searchable()
                    ->limit(50)
                    ->wrap(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(
                        fn (string $state): string => match ($state) {
                            'new' => 'New',
                            'in_progress' => 'In progress',
                            'resolved' => 'Resolved',
                            default => $state,
                        }
                    )
                    ->color(
                        fn (string $state): string => match ($state) {
                            'new' => 'warning',
                            'in_progress' => 'info',
                            'resolved' => 'success',
                            default => 'gray',
                        }
                    ),

                TextColumn::make('created_at')
                    ->label('Received')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'new' => 'New',
                        'in_progress' => 'In progress',
                        'resolved' => 'Resolved',
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make()
                    ->label('Open')
                    ->icon('heroicon-o-envelope-open')
                    ->modalHeading(
                        fn (Inquiry $record): string =>
                            'Enquiry details — AGNI-' . $record->id
                    )
                    ->modalSubmitActionLabel('Save status')
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Inquiry updated')
                            ->body('The status has been saved.')
                            ->duration(4000)
                    ),

                DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete inquiry')
                    ->modalDescription(
                        'This will permanently delete the enquiry and its reference.'
                    )
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Inquiry deleted')
                            ->duration(4000)
                    ),
            ])
            ->emptyStateHeading('No inquiries yet')
            ->emptyStateDescription(
                'Messages submitted through your website will appear here.'
            )
            ->emptyStateIcon('heroicon-o-inbox');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageInquiries::route('/'),
        ];
    }
}