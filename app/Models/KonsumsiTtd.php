<?php
namespace App\Models;

use App\Models\JadwalTtd;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KonsumsiTtd extends Model
{
    protected $table = 'konsumsi_ttd';

    protected $fillable = [
        'user_id',
        'jadwal_ttd_id',
        'tanggal_konsumsi',
        'status_konsumsi',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_konsumsi' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(
            JadwalTtd::class,
            'jadwal_ttd_id'
        );
    }

    public function buktiVideo(): HasMany
    {
        return $this->hasMany(BuktiVideo::class);
    }
}
