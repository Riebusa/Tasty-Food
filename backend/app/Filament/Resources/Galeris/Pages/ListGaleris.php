<?php

namespace App\Filament\Resources\Galeris\Pages;

use App\Filament\Resources\Galeris\GaleriResource;
use App\Models\Galeri;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListGaleris extends ListRecords
{
    protected static string $resource = GaleriResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('unggahBanyak')
                ->label('Unggah banyak foto')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('gray')
                ->modalHeading('Unggah banyak foto sekaligus')
                ->modalDescription('Pilih hingga 20 foto. Judul bisa diisi nanti lewat tombol Edit.')
                ->modalSubmitActionLabel('Unggah')
                ->schema([
                    FileUpload::make('files')
                        ->label('Foto')
                        ->image()
                        ->multiple()
                        ->maxFiles(20)
                        ->reorderable()
                        ->panelLayout('grid')
                        ->required()
                        ->disk('public')
                        ->directory('galeri')
                        ->visibility('public')
                        ->maxSize(5120)
                        ->automaticallyResizeImagesMode('contain')
                        ->automaticallyResizeImagesToWidth('1600')
                        ->automaticallyResizeImagesToHeight('1600'),

                    Toggle::make('is_home')->label('Tampilkan di Home'),
                    Toggle::make('is_slider')->label('Tampilkan di slider halaman Galeri'),
                ])
                ->action(function (array $data): void {
                    $urutan = (int) Galeri::max('urutan');

                    foreach ($data['files'] as $path) {
                        Galeri::create([
                            'gambar' => $path,
                            'urutan' => ++$urutan,
                            'is_home' => (bool) ($data['is_home'] ?? false),
                            'is_slider' => (bool) ($data['is_slider'] ?? false),
                        ]);
                    }

                    Notification::make()
                        ->success()
                        ->title(count($data['files']).' foto ditambahkan')
                        ->send();
                }),

            CreateAction::make(),
        ];
    }
}