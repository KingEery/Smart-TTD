<?php

namespace Tests\Feature;

use App\Mail\Transport\MailyTransport;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mime\Email;
use Tests\TestCase;

class MailyTransportTest extends TestCase
{
    public function test_mengirim_email_lewat_api_maily(): void
    {
        Http::fake([
            'https://maily.id/*' => Http::response([
                'id' => 'abc123',
                'status' => 'queued',
            ], 202),
        ]);

        $transport = new MailyTransport('ml_live_test');

        $email = (new Email)
            ->from('Smart TTD <noreply@contoh.test>')
            ->to('peserta@contoh.test')
            ->replyTo('petugas@contoh.test')
            ->subject('Pengingat Jadwal TTD')
            ->html('<p>Jangan lupa minum TTD.</p>')
            ->text('Jangan lupa minum TTD.');

        $sent = $transport->send($email);

        $this->assertSame('abc123', $sent->getMessageId());

        Http::assertSent(function (Request $request) {
            $data = $request->data();

            return $request->url() === 'https://maily.id/api/v1/emails/send'
                && $request->hasHeader('X-API-Key', 'ml_live_test')
                && $data['from'] === 'Smart TTD <noreply@contoh.test>'
                && $data['to'] === 'peserta@contoh.test'
                && $data['reply_to'] === 'petugas@contoh.test'
                && $data['subject'] === 'Pengingat Jadwal TTD'
                && $data['html'] === '<p>Jangan lupa minum TTD.</p>'
                && $data['text'] === 'Jangan lupa minum TTD.';
        });
    }

    public function test_menolak_email_dengan_lebih_dari_satu_penerima(): void
    {
        $transport = new MailyTransport('ml_live_test');

        $email = (new Email)
            ->from('noreply@contoh.test')
            ->to('satu@contoh.test')
            ->cc('dua@contoh.test')
            ->subject('Uji')
            ->html('<p>Uji</p>');

        $this->expectException(TransportException::class);

        $transport->send($email);
    }

    public function test_melempar_error_jika_maily_menolak_email(): void
    {
        Http::fake([
            'https://maily.id/*' => Http::response([
                'error' => 'Domain is not verified.',
                'code' => 'domain_not_verified',
            ], 403),
        ]);

        $transport = new MailyTransport('ml_live_test');

        $email = (new Email)
            ->from('noreply@contoh.test')
            ->to('peserta@contoh.test')
            ->subject('Uji')
            ->html('<p>Uji</p>');

        $this->expectException(TransportException::class);
        $this->expectExceptionMessage('domain_not_verified');

        $transport->send($email);
    }
}
