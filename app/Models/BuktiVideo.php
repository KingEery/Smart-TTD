<?php

namespace App\Models;

use App\Support\GoogleDriveLink;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BuktiVideo extends Model
{
    protected $table = 'bukti_video';

    protected $fillable = [
        'user_id',
        'konsumsi_ttd_id',
        'link_drive',
        'file_path',
        'nama_file_asli',
        'mime_type',
        'ukuran_file',
        'catatan',
        'status_verifikasi',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function konsumsi(): BelongsTo
    {
        return $this->belongsTo(
            KonsumsiTtd::class,
            'konsumsi_ttd_id'
        );
    }

    public function verifikasi(): HasOne
    {
        return $this->hasOne(
            VerifikasiVideo::class,
            'bukti_video_id'
        );
    }

    /**
     * Tautan Google Drive yang sudah dinormalisasi (format /file/d/ID/view).
     */
    public function getDriveUrlAttribute(): ?string
    {
        return GoogleDriveLink::canonical($this->link_drive);
    }

    /**
     * Mendapatkan URL embed Google Drive untuk pemutar video di iframe.
     */
    public function getDriveEmbedUrlAttribute(): ?string
    {
        $fileId = GoogleDriveLink::fileId($this->link_drive);

        return $fileId === null
            ? null
            : "https://drive.google.com/file/d/{$fileId}/preview";
    }
}
