<?php

namespace App\Notifications;

use App\Models\JadwalTtd;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class JadwalTtdReminder extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public JadwalTtd $jadwal) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pengingat Jadwal TTD - '.$this->jadwal->tanggal_jadwal->translatedFormat('d F Y'))
            ->markdown('mail.jadwal-ttd-reminder', [
                'nama' => $notifiable->name,
                'jadwal' => $this->jadwal,
                'url' => route('dashboard.remaja'),
            ]);
    }
}
