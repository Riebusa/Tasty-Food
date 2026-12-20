<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Pesans\PesanResource;
use App\Models\Pesan;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class PesanTerbaru extends TableWidget
{
    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Pesan terbaru')
            ->query(fn (): Builder => Pesan::query()->latest()->limit(5))
            ->columns([
                IconColumn::make('sudah_dibaca')
                    ->label('')
                    ->boolean()
                    ->trueIcon('heroicon-o-envelope-open')
                    ->falseIcon('heroicon-s-envelope')
                    ->trueColor('gray')
                    ->falseColor('warning'),

                TextColumn::make('subject')
                    ->label('Subjek')
                    ->limit(28)
                    ->description(fn (Pesan $record): string => $record->nama)
                    ->weight(fn (Pesan $record) => $record->sudah_dibaca ? FontWeight::Normal : FontWeight::Bold),

                TextColumn::make('created_at')
                    ->label('Dikirim')
                    ->since(),
            ])
            ->paginated(false)
            ->recordUrl(fn (Pesan $record): string => PesanResource::getUrl('edit', ['record' => $record]))
            ->emptyStateHeading('Belum ada pesan masuk');
    }
}