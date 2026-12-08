<?php

namespace App\Providers;

use App\Mail\Transport\MailyTransport;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Gunakan tampilan pagination milik aplikasi agar tidak bergantung
        // pada kelas Tailwind yang tidak dimuat di layout.
        Paginator::defaultView('pagination.sahabat');

        // Transport khusus Maily (email API, bukan SMTP).
        Mail::extend('maily', function (array $config) {
            return new MailyTransport(
                apiKey: (string) ($config['api_key'] ?? ''),
                endpoint: (string) ($config['endpoint'] ?? 'https://maily.id/api/v1/emails/send'),
            );
        });
    }
}
