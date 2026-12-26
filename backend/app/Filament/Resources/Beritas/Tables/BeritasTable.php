<?php

namespace App\Filament\Resources\Beritas\Tables;

use App\Models\Berita;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class BeritasTable
{
    /** Berita siap terbit jika ringkasan dan isi sudah terisi. */
    private static function lengkap(Berita $berita): bool
    {
        return filled($berita->ringkasan) && filled($berita->isi);
    }

    public static function configure(Table $table): Table
    {
        return $table
            // Headline selalu di paling atas, lalu berita terbaru
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->orderByDesc('is_utama')
                ->orderByDesc('diterbitkan_pada')
                ->orderByDesc('id'))
            ->columns([
                Stack::make([
                    // Gambar: tinggi seragam, terpotong rapi; placeholder jika belum ada gambar
                    ImageColumn::make('gambar')
                        ->label('Gambar')
                        ->disk('public')
                        ->defaultImageUrl(url('images/placeholder.svg'))
                        ->imageWidth('100%')
                        ->imageHeight(180),

                    // Judul maksimal 2 baris, tinggi minimal dijaga agar kartu sejajar
                    TextColumn::make('judul')
                        ->label('Judul berita')
                        ->searchable()
                        ->weight(FontWeight::Bold)
                        ->lineClamp(2)
                        ->extraAttributes(['style' => 'min-height: 3rem;']),

                    // Label: Headline (jika ada) + status
                    Split::make([
                        TextColumn::make('headline')
                            ->state(fn (Berita $record): ?string => $record->is_utama ? 'Headline' : null)
                            ->badge()
                            ->icon('heroicon-s-star')
                            ->color('warning')
                            ->grow(false),

                        TextColumn::make('status')
                            ->state(function (Berita $record): string {
                                if (! $record->is_terbit) {
                                    return 'Draf';
                                }

                                $tanggal = $record->diterbitkan_pada ?? $record->created_at;

                                return $tanggal->isFuture() ? 'Terjadwal' : 'Terbit';
                            })
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'Terbit' => 'success',
                                'Terjadwal' => 'info',
                                default => 'gray',
                            })
                            ->grow(false),
                    ]),

                    // Tanggal terbit, jadwal tayang, atau kapan draf terakhir diedit
                    TextColumn::make('tanggal')
                        ->state(function (Berita $record): string {
                            if (! $record->is_terbit) {
                                return 'Diubah '.$record->updated_at->diffForHumans();
                            }

                            $tanggal = $record->diterbitkan_pada ?? $record->created_at;

                            return $tanggal->isFuture()
                                ? 'Tayang '.$tanggal->translatedFormat('d M Y, H:i')
                                : $tanggal->translatedFormat('d M Y');
                        })
                        ->icon('heroicon-m-calendar-days')
                        ->color('gray'),

                    // Saklar diterbitkan / draf
                    ToggleColumn::make('is_terbit')
                        ->label('Terbit')
                        ->disabled(fn (Berita $record): bool => ! $record->is_terbit && ! self::lengkap($record))
                        ->tooltip(fn (Berita $record): ?string => ! $record->is_terbit && ! self::lengkap($record)
                            ? 'Lengkapi ringkasan dan isi dulu sebelum menerbitkan'
                            : null)
                        ->afterStateUpdated(function (Berita $record, bool $state): void {
                            // Headline yang dijadikan draf tidak lagi jadi headline
                            if (! $state && $record->is_utama) {
                                $record->update(['is_utama' => false]);
                            }
                        }),
                ])->space(2),
            ])
            ->contentGrid([
                'md' => 2,
                'xl' => 3,
            ])
            ->recordActions([
                Action::make('jadikanHeadline')
                    ->label('Jadikan headline')
                    ->icon('heroicon-o-star')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Jadikan headline?')
                    ->modalDescription('Berita ini akan tampil besar di Home dan halaman Berita, menggantikan headline sebelumnya.')
                    ->action(function (Berita $record): void {
                        $record->update(['is_utama' => true, 'is_terbit' => true]);

                        Notification::make()->success()->title('Headline diperbarui')->send();
                    })
                    ->hidden(fn (Berita $record): bool => $record->is_utama || ! self::lengkap($record)),

                Action::make('lepasHeadline')
                    ->label('Lepas headline')
                    ->icon('heroicon-s-star')
                    ->color('gray')
                    ->action(function (Berita $record): void {
                        $record->update(['is_utama' => false]);

                        Notification::make()->success()->title('Headline dilepas')->send();
                    })
                    ->visible(fn (Berita $record): bool => $record->is_utama),

                EditAction::make()->label('Edit'),

                ActionGroup::make([
                    Action::make('lihat')
                        ->label('Lihat di website')
                        ->icon('heroicon-o-arrow-top-right-on-square')
                        ->url(fn (Berita $record): string => route('berita.show', $record->slug))
                        ->openUrlInNewTab()
                        ->visible(fn (Berita $record): bool => $record->is_terbit),

                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('terbitkan')
                        ->label('Terbitkan')
                        ->icon('heroicon-o-eye')
                        ->action(function (Collection $records): void {
                            $siap = $records->filter(fn (Berita $berita) => self::lengkap($berita));
                            $dilewati = $records->count() - $siap->count();

                            $siap->each->update(['is_terbit' => true]);

                            $notifikasi = Notification::make()->title($siap->count().' berita diterbitkan');

                            if ($dilewati > 0) {
                                $notifikasi
                                    ->body("{$dilewati} berita dilewati karena ringkasan atau isinya masih kosong.")
                                    ->warning();
                            } else {
                                $notifikasi->success();
                            }

                            $notifikasi->send();
                        })
                        ->deselectRecordsAfterCompletion(),

                    BulkAction::make('jadikanDraf')
                        ->label('Jadikan draf')
                        ->icon('heroicon-o-eye-slash')
                        ->color('gray')
                        ->action(fn (Collection $records) => $records->each->update(['is_terbit' => false, 'is_utama' => false]))
                        ->deselectRecordsAfterCompletion(),

                    DeleteBulkAction::make(),
                ]),
            ])
            ->paginated([12, 24, 48])
            ->defaultPaginationPageOption(12)
            ->emptyStateHeading('Belum ada berita')
            ->emptyStateDescription('Klik "Tulis berita" di kanan atas untuk membuat berita pertama.')
            ->emptyStateIcon('heroicon-o-newspaper');
    }
}