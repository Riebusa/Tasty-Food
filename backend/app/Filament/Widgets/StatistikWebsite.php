<?php

namespace App\Filament\Widgets;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Pesan;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatistikWebsite extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $terbit = Berita::terbit()->count();
        $draf = Berita::count() - $terbit;
        $belumDibaca = Pesan::where('sudah_dibaca', false)->count();
        $tujuhHari = Pesan::jumlahPerHari(7);

        return [
            Stat::make('Berita terbit', $terbit)
                ->description($draf > 0 ? "{$draf} masih draf" : 'Semua berita sudah terbit')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('success'),

            Stat::make('Foto galeri', Galeri::count())
                ->description(Galeri::where('is_home', true)->count().' tampil di Home')
                ->descriptionIcon('heroicon-m-photo')
                ->color('info'),

            Stat::make('Pesan belum dibaca', $belumDibaca)
                ->description($belumDibaca > 0 ? 'Perlu dibalas' : 'Tidak ada pesan baru')
                ->descriptionIcon('heroicon-m-envelope')
                ->color($belumDibaca > 0 ? 'warning' : 'gray'),

            Stat::make('Pesan 7 hari terakhir', $tujuhHari->sum())
                ->description('Total semua pesan: '.Pesan::count())
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->chart($tujuhHari->values()->all())
                ->color('primary'),
        ];
    }
}