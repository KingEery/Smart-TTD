<?php

namespace App\Notifications;

use App\Models\BuktiVideo;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BuktiVideoDiterima extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public BuktiVideo $bukti) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->bukti->loadMissing(['user', 'konsumsi.jadwal']);

        $tanggal = $this->bukti->konsumsi?->jadwal?->tanggal_jadwal;

        return (new MailMessage)
            ->subject('Bukti TTD baru menunggu verifikasi')
            ->markdown('mail.bukti-video-diterima', [
                'nama' => $notifiable->name,
                'peserta' => $this->bukti->user?->name ?? 'Peserta',
                'tanggal' => $tanggal?->translatedFormat('l, d F Y') ?? '-',
                'waktuKirim' => $this->bukti->created_at?->translatedFormat('d F Y, H:i').' WIB',
                'url' => route('admin.bukti-video.index', ['status' => 'menunggu_verifikasi']),
            ]);
    }
}
