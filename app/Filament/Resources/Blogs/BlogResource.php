<?php

namespace App\Filament\Resources\Blogs;

use App\Filament\Resources\Blogs\Pages\ManageBlogs;
use App\Models\Blog;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class BlogResource extends Resource
{
    protected static ?string $model = Blog::class;

    protected static ?string $recordTitleAttribute = 'title';

    protected static string | BackedEnum | null $navigationIcon =
        'heroicon-o-newspaper';

    protected static string | UnitEnum | null $navigationGroup =
        'Content';

    protected static ?string $navigationLabel = 'Blog';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Title')
                    ->placeholder('Enter the blog title')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(
                        function (
                            Get $get,
                            Set $set,
                            ?string $old,
                            ?string $state,
                            string $operation,
                        ): void {
                            // Keep existing URLs unchanged when editing.
                            if ($operation !== 'create') {
                                return;
                            }

                            // Preserve a manually entered slug.
                            if (
                                filled($get('slug')) &&
                                $get('slug') !== Str::slug($old ?? '')
                            ) {
                                return;
                            }

                            $set('slug', Str::slug($state ?? ''));
                        }
                    ),

                TextInput::make('slug')
                    ->label('Slug')
                    ->placeholder('how-to-use-agnitalk')
                    ->helperText(
                        'Use lowercase English letters, numbers and hyphens. For Bengali titles, enter an English slug manually.'
                    )
                    ->required()
                    ->maxLength(255)
                    ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                    ->unique(ignoreRecord: true)
                    ->validationMessages([
                        'regex' => 'Use lowercase letters, numbers and single hyphens between words.',
                        'unique' => 'This slug is already used by another blog post.',
                    ]),

                FileUpload::make('cover_image')
                    ->label('Cover image')
                    ->image()
                    ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                    ])
                    ->disk('public')
                    ->directory('blogs/covers')
                    ->visibility('public')
                    ->maxSize(2048)
                    ->helperText('JPG, PNG or WebP. Maximum size: 2 MB.')
                    ->columnSpanFull(),

                Textarea::make('excerpt')
                    ->label('Short description')
                    ->placeholder('A short summary for the blog card')
                    ->rows(3)
                    ->maxLength(500)
                    ->columnSpanFull(),

                RichEditor::make('content')
                    ->label('Content')
                    ->required()
                    ->toolbarButtons([
                        ['bold', 'italic', 'underline', 'link'],
                        ['h2', 'h3'],
                        ['bulletList', 'orderedList', 'blockquote'],
                        ['undo', 'redo'],
                    ])
                    ->columnSpanFull(),

                Toggle::make('is_published')
                    ->label('Published')
                    ->helperText(
                        'Leave this off to save the post as a draft.'
                    )
                    ->default(false),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover_image')
                    ->label('Cover')
                    ->disk('public')
                    ->visibility('public')
                    ->imageHeight(48),

                TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable()
                    ->limit(55)
                    ->wrap(),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('is_published')
                    ->label('Status')
                    ->formatStateUsing(
                        fn (bool $state): string =>
                            $state ? 'Published' : 'Draft'
                    )
                    ->badge()
                    ->color(
                        fn (bool $state): string =>
                            $state ? 'success' : 'gray'
                    )
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Last updated')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('d M Y, h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_published')
                    ->label('Publication status')
                    ->placeholder('All posts')
                    ->trueLabel('Published')
                    ->falseLabel('Drafts'),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make()
                    ->modalHeading('Edit blog post')
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Blog post updated')
                            ->body('Your changes have been saved.')
                            ->duration(4000)
                    ),

                DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete blog post')
                    ->modalDescription(
                        'Are you sure you want to delete this post? This cannot be undone.'
                    )
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Blog post deleted')
                            ->body('The post has been removed.')
                            ->duration(4000)
                    ),
            ])
            ->emptyStateHeading('No blog posts yet')
            ->emptyStateDescription(
                'Click New blog post to write your first article.'
            )
            ->emptyStateIcon('heroicon-o-newspaper');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageBlogs::route('/'),
        ];
    }
}