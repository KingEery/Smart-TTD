<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalTtd extends Model
{
    protected $table = 'jadwal_ttd';

    protected $fillable = [
        'tanggal_jadwal',
        'jam_jadwal',
        'keterangan',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_jadwal' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function konsumsi(): HasMany
    {
        return $this->hasMany(
            KonsumsiTtd::class,
            'jadwal_ttd_id'
        );
    }
}
