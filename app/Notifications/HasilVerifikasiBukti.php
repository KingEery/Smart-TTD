<?php

namespace App\Notifications;

use App\Models\BuktiVideo;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class HasilVerifikasiBukti extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public BuktiVideo $bukti,
        public string $hasil,
        public ?string $catatan = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->bukti->loadMissing('konsumsi.jadwal');

        $tanggal = $this->bukti->konsumsi?->jadwal?->tanggal_jadwal;
        $terverifikasi = $this->hasil === 'terverifikasi';

        return (new MailMessage)
            ->subject(
                $terverifikasi
                    ? 'Bukti TTD kamu sudah terverifikasi'
                    : 'Bukti TTD perlu dikirim ulang'
            )
            ->markdown('mail.hasil-verifikasi-bukti', [
                'nama' => $notifiable->name,
                'terverifikasi' => $terverifikasi,
                'tanggal' => $tanggal?->translatedFormat('l, d F Y') ?? '-',
                'catatan' => $this->catatan,
                'url' => $terverifikasi
                    ? route('remaja.bukti-video.index')
                    : route('remaja.bukti-video.create'),
            ]);
    }
}
