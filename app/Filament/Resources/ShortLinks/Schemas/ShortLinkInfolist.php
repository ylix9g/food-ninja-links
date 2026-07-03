<?php

namespace App\Filament\Resources\ShortLinks\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ShortLinkInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('code')
                    ->label('Короткая ссылка')
                    ->state(fn ($record) => url($record->code))
                    ->copyable()
                    ->weight('bold')
                    ->color('primary'),
                TextEntry::make('original_url')
                    ->label('Оригинальный URL')
                    ->columnSpanFull()
                    ->url(fn ($record) => $record->original_url)
                    ->openUrlInNewTab(),
                TextEntry::make('created_at')
                    ->label('Создана')
                    ->dateTime('d.m.Y H:i:s'),
            ]);
    }
}
