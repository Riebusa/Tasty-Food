<?php

namespace App\Filament\Resources\Beritas\Pages;

use App\Filament\Resources\Beritas\BeritaResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBerita extends EditRecord
{
    protected static string $resource = BeritaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('lihat')
                ->label('Lihat di website')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(fn (): string => route('berita.show', $this->getRecord()->slug))
                ->openUrlInNewTab()
                ->visible(fn (): bool => $this->getRecord()->is_terbit),

            DeleteAction::make(),
        ];
    }

    protected function getFormActions(): array
    {
        return [
            // Mengikuti saklar "Terbitkan" di form
            $this->getSaveFormAction()->label('Simpan perubahan'),

            Action::make('simpanDraf')
                ->label('Simpan sebagai draf')
                ->color('gray')
                ->action(fn () => $this->simpanSebagaiDraf()),

            $this->getCancelFormAction(),
        ];
    }

    public function simpanSebagaiDraf(): void
    {
        $this->data['is_terbit'] = false;
        $this->data['is_utama'] = false;

        $this->save();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}