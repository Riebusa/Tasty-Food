<?php

namespace App\Filament\Resources\Pesans\Tables;

use App\Models\Pesan;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class PesansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                IconColumn::make('sudah_dibaca')
                    ->label('')
                    ->boolean()
                    ->trueIcon('heroicon-o-envelope-open')
                    ->falseIcon('heroicon-s-envelope')
                    ->trueColor('gray')
                    ->falseColor('warning')
                    ->tooltip(fn (bool $state): string => $state ? 'Sudah dibaca' : 'Belum dibaca'),

                TextColumn::make('subject')
                    ->label('Subjek')
                    ->searchable()
                    ->limit(40)
                    ->weight(fn (Pesan $record) => $record->sudah_dibaca ? FontWeight::Normal : FontWeight::Bold),

                TextColumn::make('nama')->label('Nama')->searchable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-m-envelope'),

                TextColumn::make('created_at')
                    ->label('Dikirim')
                    ->since()
                    ->dateTimeTooltip('d M Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->filters([
                TernaryFilter::make('sudah_dibaca')
                    ->label('Status')
                    ->placeholder('Semua pesan')
                    ->trueLabel('Sudah dibaca')
                    ->falseLabel('Belum dibaca'),
            ])
            ->recordActions([
                Action::make('balas')
                    ->label('Balas')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('gray')
                    ->url(fn (Pesan $record): string => 'mailto:'.$record->email.'?subject='.rawurlencode('Re: '.$record->subject))
                    ->openUrlInNewTab(),

                Action::make('tandaiDibaca')
                    ->label('Tandai dibaca')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->action(fn (Pesan $record) => $record->update(['sudah_dibaca' => true]))
                    ->hidden(fn (Pesan $record): bool => $record->sudah_dibaca),

                EditAction::make()->label('Buka'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('tandaiDibaca')
                        ->label('Tandai sudah dibaca')
                        ->icon('heroicon-o-check')
                        ->action(fn (Collection $records) => $records->each->update(['sudah_dibaca' => true]))
                        ->deselectRecordsAfterCompletion(),

                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada pesan masuk')
            ->emptyStateDescription('Pesan dari form Kontak di website akan muncul di sini.')
            ->emptyStateIcon('heroicon-o-envelope');
    }
}