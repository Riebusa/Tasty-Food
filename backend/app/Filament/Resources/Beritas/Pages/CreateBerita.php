<?php

namespace App\Filament\Resources\Beritas\Pages;

use App\Filament\Resources\Beritas\BeritaResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;

class CreateBerita extends CreateRecord
{
    protected static string $resource = BeritaResource::class;

    protected function getFormActions(): array
    {
        return [
            // Mengikuti saklar "Terbitkan" di form
            $this->getCreateFormAction()->label('Simpan'),

            Action::make('simpanDraf')
                ->label('Simpan sebagai draf')
                ->color('gray')
                ->action(fn () => $this->simpanSebagaiDraf()),

            $this->getCancelFormAction(),
        ];
    }

    public function simpanSebagaiDraf(): void
    {
        // Matikan status terbit dan lepas headline sebelum validasi,
        // sehingga ringkasan dan isi boleh masih kosong.
        $this->data['is_terbit'] = false;
        $this->data['is_utama'] = false;

        $this->create();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}