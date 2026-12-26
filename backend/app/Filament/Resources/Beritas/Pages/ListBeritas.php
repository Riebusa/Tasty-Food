<?php

namespace App\Filament\Resources\Beritas\Pages;

use App\Filament\Resources\Beritas\BeritaResource;
use App\Models\Berita;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListBeritas extends ListRecords
{
    protected static string $resource = BeritaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tulis berita')
                ->icon('heroicon-o-pencil-square'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'semua' => Tab::make('Semua')
                ->badge(Berita::count()),

            'headline' => Tab::make('Headline')
                ->icon('heroicon-o-star')
                ->badge(Berita::where('is_utama', true)->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->where('is_utama', true)),

            'terbit' => Tab::make('Terbit')
                ->badge(Berita::terbit()->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->terbit()),

            'terjadwal' => Tab::make('Terjadwal')
                ->icon('heroicon-o-clock')
                ->badge(Berita::where('is_terbit', true)->where('diterbitkan_pada', '>', now())->count())
                ->modifyQueryUsing(fn (Builder $query) => $query
                    ->where('is_terbit', true)
                    ->where('diterbitkan_pada', '>', now())),

            'draf' => Tab::make('Draf')
                ->badge(Berita::where('is_terbit', false)->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->where('is_terbit', false)),
        ];
    }
}