<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kerjasama extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipe',
        'parent_id',
        'judul_kerjasama',
        'nomor_dokumen',
        'mitra',
        'kategori_mitra',
        'tanggal_mulai',
        'tanggal_berakhir',
        'status',
        'ringkasan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_berakhir' => 'date',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Kerjasama::class, 'parent_id');
    }

    public function subKerjasamas(): HasMany
    {
        return $this->hasMany(Kerjasama::class, 'parent_id');
    }

    public function lampirans(): HasMany
    {
        return $this->hasMany(LampiranKerjasama::class, 'kerjasama_id');
    }

    public function pics(): HasMany
    {
        return $this->hasMany(Pic::class, 'kerjasama_id');
    }

    public function realisasis(): HasMany
    {
        return $this->hasMany(RealisasiKegiatan::class, 'kerjasama_id');
    }

    public function scopeExpiringSoon(Builder $query, int $days = 90): Builder
    {
        $today = now()->toDateString();
        $threshold = now()->addDays($days)->toDateString();

        return $query
            ->where('status', 'aktif')
            ->whereNotNull('tanggal_berakhir')
            ->whereBetween('tanggal_berakhir', [$today, $threshold]);
    }
}
