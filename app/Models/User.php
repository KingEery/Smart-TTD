<?php

namespace App\Models;

use App\Notifications\VerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'kelas',
        'sekolah',
        'school_id',
        'school_status',
        'no_hp',
        'password',
    ];

    /**
     * Nilai default agar instance User baru langsung memiliki role
     * tanpa bergantung pada pembacaan ulang dari database.
     */
    protected $attributes = [
        'role' => 'remaja',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'school_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'school_id');
    }

    public function schoolVerifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'school_verified_by');
    }

    public function hasSchool(): bool
    {
        return $this->school_id !== null;
    }

    public function isSchoolApproved(): bool
    {
        return $this->school_status === 'disetujui';
    }

    public function isSchoolPending(): bool
    {
        return $this->school_status === 'menunggu';
    }

    public function isSchoolRejected(): bool
    {
        return $this->school_status === 'ditolak';
    }

    public function schoolStatusLabel(): string
    {
        if (! $this->hasSchool()) {
            return 'Belum terhubung ke sekolah';
        }

        return match ($this->school_status) {
            'menunggu' => 'Menunggu verifikasi petugas',
            'disetujui' => 'Terverifikasi',
            'ditolak' => 'Ditolak',
            default => 'Belum terhubung ke sekolah',
        };
    }

    public function konsumsi(): HasMany
    {
        return $this->hasMany(KonsumsiTtd::class);
    }

    public function buktiVideo(): HasMany
    {
        return $this->hasMany(BuktiVideo::class);
    }

    public function jadwalDibuat(): HasMany
    {
        return $this->hasMany(
            JadwalTtd::class,
            'created_by'
        );
    }

    public function edukasiDibuat(): HasMany
    {
        return $this->hasMany(
            Edukasi::class,
            'created_by'
        );
    }

    public function verifikasiDilakukan(): HasMany
    {
        return $this->hasMany(
            VerifikasiVideo::class,
            'petugas_id'
        );
    }

    public function isPetugas(): bool
    {
        return $this->role === 'petugas';
    }

    public function isRemaja(): bool
    {
        return $this->role === 'remaja';
    }

    /**
     * Kirim email verifikasi dengan template Bahasa Indonesia.
     */
    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifyEmail);
    }
}
