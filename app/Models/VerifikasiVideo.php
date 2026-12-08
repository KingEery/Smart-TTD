<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerifikasiVideo extends Model
{
    protected $table = 'verifikasi_video';

    protected $fillable = [
        'bukti_video_id',
        'petugas_id',
        'hasil',
        'catatan_verifikasi',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
        ];
    }

    public function buktiVideo(): BelongsTo
    {
        return $this->belongsTo(
            BuktiVideo::class,
            'bukti_video_id'
        );
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'petugas_id'
        );
    }
}
