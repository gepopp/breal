<?php

namespace App\Filament\Schemas\Resources\BlogPostResource\Schemas;

use App\Enums\BlogTagEnum;
use App\Models\BlogPost;
use App\Services\BlogLinks;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BlogPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextInput::make('title.de')
                            ->label('Titel Deutsch')
                            ->required(),
                        TextInput::make('title.en')
                            ->label('Titel Englisch')
                            ->required(),
                        RichEditor::make('body.de')
                            ->label('Text Deutsch')
                            ->helperText('Solange in einem der beiden Texte "Lorem ipsum" oder eine gelb markierte Stelle steht, ist der Beitrag für Suchmaschinen gesperrt.')
                            ->required(),
                        RichEditor::make('body.en')
                            ->label('Text Englisch')
                            ->required(),
                    ])->columns(2),

                Section::make()
                    ->schema([
                        Select::make('tags')
                            ->label('Schlagwörter')
                            ->options(fn (): array => collect(BlogTagEnum::cases())
                                ->mapWithKeys(fn (BlogTagEnum $tag): array => [$tag->value => $tag->getLabel()])
                                ->all())
                            ->multiple()
                            ->required(),
                        Select::make('related')
                            ->label('Weiterführende Links')
                            ->helperText('Zwei bis drei Links. Bei weniger als zwei werden passende Beiträge ergänzt.')
                            ->options(fn (?BlogPost $record): array => BlogLinks::options($record))
                            ->multiple()
                            ->searchable()
                            ->maxItems(BlogLinks::MAX),
                        DateTimePicker::make('published_at')
                            ->label('Veröffentlicht ab')
                            ->helperText('Leer lassen für einen Entwurf.'),
                    ])->columns(3),
            ])
            ->columns(1);
    }
}
