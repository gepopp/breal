<?php

namespace App\Filament\Tables\Resources\BlogPostResource\Schemas;

use App\Enums\BlogTagEnum;
use App\Models\BlogPost;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BlogPostTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Titel')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('tags')
                    ->label('Schlagwörter')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => BlogTagEnum::tryFrom($state)?->getLabel() ?? $state),
                IconColumn::make('text_ready')
                    ->label('Text fertig')
                    ->state(fn (BlogPost $record): bool => ! $record->isPlaceholder())
                    ->boolean(),
                TextColumn::make('published_at')
                    ->label('Veröffentlicht ab')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
