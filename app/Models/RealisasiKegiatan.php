<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RealisasiKegiatan extends Model
{
    /** @use HasFactory<\Database\Factories\RealisasiKegiatanFactory> */
    use HasFactory;

    protected $fillable = [
        'kerjasama_id',
        'judul_kegiatan',
        'tanggal_kegiatan',
        'deskripsi',
        'anggaran',
        'bukti_kegiatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
        ];
    }

    public function kerjasama(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Kerjasama::class, 'kerjasama_id');
    }
}
