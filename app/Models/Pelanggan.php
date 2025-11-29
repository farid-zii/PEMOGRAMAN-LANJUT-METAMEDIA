<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    /** @use HasFactory<\Database\Factories\PelangganFactory> */
    use HasFactory;

    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $today = now()->format('Ymd');

            // Cari ID terakhir yang memiliki prefix tanggal hari ini
            $latest = self::where('id_pel', 'like', "PEL-$today-%")
                ->orderBy('id_pel', 'desc')
                ->first();

            // Ambil nomor urut terakhir
            if ($latest) {
                $lastNumber = intval(substr($latest->id_pel, -5)) + 1;
            } else {
                $lastNumber = 1; // reset setiap hari
            }

            $model->id_pel = 'PEL-' . $today . '-' . str_pad($lastNumber, 5, '0', STR_PAD_LEFT);
        });
}

}
