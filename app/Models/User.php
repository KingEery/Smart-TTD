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
        'pengurus_status',
        'pengurus_school_address',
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
        return $this->role === 'petugas' || $this->role === 'pengurus';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPengurus(): bool
    {
        return $this->role === 'pengurus';
    }

    public function isSchoolOperator(): bool
    {
        return $this->isPetugas()
            && ! in_array($this->pengurus_status, ['menunggu', 'ditolak'], true);
    }

    public function canManageSchool(): bool
    {
        return $this->isAdmin() || $this->isSchoolOperator();
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'admin' => 'dashboard.admin',
            'petugas' => $this->pengurus_status === 'menunggu' ? 'pengurus.pending' : 'dashboard.admin',
            'pengurus' => $this->canManageSchool() ? 'dashboard.admin' : 'pengurus.pending',
            default => 'dashboard.remaja',
        };
    }

    public function isPengurusPending(): bool
    {
        return $this->isPengurus() && $this->pengurus_status === 'menunggu';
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
