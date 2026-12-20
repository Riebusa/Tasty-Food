<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Beritas\BeritaResource;
use App\Filament\Resources\Galeris\GaleriResource;
use App\Filament\Resources\Pesans\PesanResource;
use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getHeading(): string
    {
        $jam = now()->hour;

        $sapa = match (true) {
            $jam < 11 => 'Selamat pagi',
            $jam < 15 => 'Selamat siang',
            $jam < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };

        return $sapa.', '.auth()->user()->name;
    }

    public function getSubheading(): ?string
    {
        return 'Kelola berita, galeri, dan isi website Tasty Food dari sini.';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('tambahBerita')
                ->label('Tambah berita')
                ->icon('heroicon-o-plus')
                ->url(BeritaResource::getUrl('create')),

            Action::make('unggahFoto')
                ->label('Unggah foto')
                ->icon('heroicon-o-photo')
                ->color('gray')
                ->url(GaleriResource::getUrl('index')),

            Action::make('lihatPesan')
                ->label('Pesan masuk')
                ->icon('heroicon-o-envelope')
                ->color('gray')
                ->url(PesanResource::getUrl('index')),

            Action::make('lihatWebsite')
                ->label('Lihat website')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(url('/'), shouldOpenInNewTab: true),
        ];
    }
}