<?php

namespace App\Filament\Resources\Beritas\Tables;

use App\Models\Berita;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class BeritasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('gambar')
                    ->label('Gambar')
                    ->disk('public')
                    ->imageHeight(56)
                    ->imageWidth(84),

                TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable()
                    ->weight(FontWeight::Bold)
                    ->limit(55)
                    ->description(fn (Berita $record): string => Str::limit($record->ringkasan, 70)),

                ToggleColumn::make('is_utama')->label('Utama'),
                ToggleColumn::make('is_terbit')->label('Terbit'),

                TextColumn::make('diterbitkan_pada')
                    ->label('Tanggal terbit')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('diterbitkan_pada', 'desc')
            ->striped()
            ->filters([
                TernaryFilter::make('is_terbit')->label('Status terbit'),
                TernaryFilter::make('is_utama')->label('Berita utama'),
            ])
            ->recordActions([
                Action::make('lihat')
                    ->label('Lihat')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Berita $record): string => route('berita.show', $record->slug))
                    ->openUrlInNewTab()
                    ->visible(fn (Berita $record): bool => $record->is_terbit),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada berita')
            ->emptyStateDescription('Klik tombol "Tambah" di kanan atas untuk menulis berita pertama.')
            ->emptyStateIcon('heroicon-o-newspaper');
    }
}