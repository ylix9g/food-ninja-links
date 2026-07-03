<?php

namespace App\Filament\Resources\ShortLinks\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ShortLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('original_url')
                    ->label('Оригинальный URL')
                    ->placeholder('https://example.com/some/long/page')
                    ->url()
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('code')
                    ->label('Короткий код (Алиас)')
                    ->placeholder('Оставьте пустым для автогенерации')
                    ->unique(ignorable: fn ($record) => $record)
                    ->nullable()
                    ->alphaDash()
                    ->maxLength(30),
            ]);
    }
}
