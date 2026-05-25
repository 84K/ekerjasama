<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pic extends Model
{
    /** @use HasFactory<\Database\Factories\PicFactory> */
    use HasFactory;

    protected $fillable = [
        'kerjasama_id',
        'jenis_pic',
        'nama',
        'jabatan',
        'email',
        'no_telp',
    ];

    public function kerjasama(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Kerjasama::class, 'kerjasama_id');
    }
}
