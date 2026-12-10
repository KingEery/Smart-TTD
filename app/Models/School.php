<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'alamat',
        'kode_unik',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function students(): HasMany
    {
        return $this->hasMany(User::class, 'school_id')
            ->where('role', 'remaja');
    }

    public function pengurus(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(JadwalTtd::class, 'school_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Kode undangan sekolah yang tidak mengandung karakter ambigu.
     */
    public static function generateKodeUnik(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $kode = '';

            for ($i = 0; $i < 8; $i++) {
                $kode .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
        } while (static::query()->where('kode_unik', $kode)->exists());

        return $kode;
    }
}
