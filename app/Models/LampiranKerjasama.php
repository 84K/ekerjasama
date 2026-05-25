<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LampiranKerjasama extends Model
{
    /** @use HasFactory<\Database\Factories\LampiranKerjasamaFactory> */
    use HasFactory;

    protected $fillable = [
        'kerjasama_id',
        'nama_lampiran',
        'file_path',
        'file_size',
        'mime_type',
    ];

    protected static function booted()
    {
        static::saving(function (LampiranKerjasama $model) {
            if ($model->isDirty('file_path') && $model->file_path) {
                $disk = \Illuminate\Support\Facades\Storage::disk('local');
                if ($disk->exists($model->file_path)) {
                    $model->file_size = $disk->size($model->file_path);
                    $model->mime_type = $disk->mimeType($model->file_path);
                }
            }
        });
    }

    public function kerjasama(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Kerjasama::class, 'kerjasama_id');
    }
}
