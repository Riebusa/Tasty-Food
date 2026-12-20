<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Pesan extends Model
{
    protected $fillable = ['subject', 'nama', 'email', 'pesan', 'sudah_dibaca'];

    protected $casts = ['sudah_dibaca' => 'boolean'];

    public static function jumlahPerHari(int $hari): Collection
    {
        $mulai = today()->subDays($hari - 1);

        $data = static::where('created_at', '>=', $mulai)
            ->selectRaw('DATE(created_at) as tanggal, COUNT(*) as total')
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        return collect(range(0, $hari - 1))->mapWithKeys(function (int $i) use ($mulai, $data) {
            $tanggal = $mulai->copy()->addDays($i)->toDateString();

            return [$tanggal => (int) ($data[$tanggal] ?? 0)];
        });
    }
}