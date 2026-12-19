<?php

namespace App\Console\Commands;

use App\Models\JadwalTtd;
use App\Models\User;
use App\Notifications\JadwalTtdReminder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class KirimPengingatJadwal extends Command
{
    protected $signature = 'ttd:kirim-pengingat
        {--hari=1 : Kirim pengingat untuk jadwal H+N (default H-1)}
        {--force : Kirim ulang meski pengingat sudah pernah ditandai}
        {--dry-run : Tampilkan calon penerima tanpa mengirim email}';

    protected $description = 'Kirim email pengingat jadwal TTD kepada seluruh akun remaja';

    public function handle(): int
    {
        $hari = max(0, (int) $this->option('hari'));
        $tanggal = today()->addDays($hari);

        $jadwals = JadwalTtd::query()
            ->where('is_active', true)
            ->whereDate('tanggal_jadwal', $tanggal->toDateString())
            ->when(! $this->option('force'), fn ($query) => $query->whereNull('reminder_sent_at'))
            ->orderBy('jam_jadwal')
            ->get();

        if ($jadwals->isEmpty()) {
            $this->info("Tidak ada jadwal aktif tanpa pengingat untuk {$tanggal->format('d-m-Y')}.");

            return self::SUCCESS;
        }

        foreach ($jadwals as $jadwal) {
            $remaja = User::query()
                ->where('role', 'remaja')
                ->when(
                    $jadwal->school_id,
                    fn ($query) => $query->where('school_id', $jadwal->school_id)
                )
                ->get();

            if ($remaja->isEmpty()) {
                $this->warn(
                    'Tidak ada akun remaja untuk jadwal '
                    .$jadwal->tanggal_jadwal->format('d-m-Y')
                    .'. Pengingat tidak dikirim dan jadwal tidak ditandai.'
                );

                continue;
            }

            $label = $jadwal->tanggal_jadwal->format('d-m-Y').' '.substr($jadwal->jam_jadwal, 0, 5).' WIB';

            if ($this->option('dry-run')) {
                $this->line("[dry-run] {$label} -> {$remaja->count()} akun remaja");

                continue;
            }

            Notification::send($remaja, new JadwalTtdReminder($jadwal));

            $jadwal->forceFill(['reminder_sent_at' => now()])->save();

            $this->info("Pengingat {$label} dikirim ke {$remaja->count()} akun remaja.");
        }

        return self::SUCCESS;
    }
}
