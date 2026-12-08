<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmail extends BaseVerifyEmail
{
    /**
     * Versi Bahasa Indonesia dari email verifikasi bawaan Laravel.
     */
    protected function buildMailMessage($url): MailMessage
    {
        return (new MailMessage)
            ->subject('Verifikasi Email - Smart TTD')
            ->greeting('Halo, Sahabat Sehat!')
            ->line('Terima kasih sudah mendaftar di Smart TTD.')
            ->line('Klik tombol di bawah ini untuk memverifikasi alamat email kamu.')
            ->action('Verifikasi Email', $url)
            ->line('Tautan ini berlaku 60 menit.')
            ->line('Kalau kamu tidak merasa mendaftar, abaikan email ini.');
    }
}
