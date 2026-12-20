<?php

namespace App\Filament\Widgets;

use App\Models\Pesan;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class PesanPerHari extends ChartWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 1;

    public function getHeading(): ?string
    {
        return 'Pesan masuk 14 hari terakhir';
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $data = Pesan::jumlahPerHari(14);

        return [
            'datasets' => [
                [
                    'label' => 'Pesan',
                    'data' => $data->values()->all(),
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $data->keys()->map(fn (string $tgl) => Carbon::parse($tgl)->format('d M'))->all(),
        ];
    }
}