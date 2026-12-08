<?php

namespace App\Mail\Transport;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

class MailyTransport extends AbstractTransport
{
    public function __construct(
        private readonly string $apiKey,
        private readonly string $endpoint = 'https://maily.id/api/v1/emails/send',
    ) {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        $email = $message->getOriginalMessage();

        if (! $email instanceof Email) {
            throw new TransportException('Maily hanya dapat mengirim pesan berupa Email.');
        }

        if ($this->apiKey === '') {
            throw new TransportException('MAILY_API_KEY belum diisi.');
        }

        if (count($email->getTo()) !== 1) {
            throw new TransportException('Maily hanya mendukung satu penerima per email.');
        }

        if ($email->getCc() !== [] || $email->getBcc() !== []) {
            throw new TransportException('Maily tidak mendukung cc atau bcc.');
        }

        if ($email->getAttachments() !== []) {
            throw new TransportException('Maily tidak mendukung lampiran.');
        }

        $from = $email->getFrom()[0] ?? null;

        if (! $from instanceof Address) {
            throw new TransportException('Email tidak memiliki alamat pengirim.');
        }

        $to = $email->getTo()[0];

        $html = $email->getHtmlBody();

        if (! is_string($html) || $html === '') {
            $text = $email->getTextBody();

            if (! is_string($text) || $text === '') {
                throw new TransportException('Email tidak memiliki isi HTML atau teks.');
            }

            $html = '<pre>'.htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</pre>';
        }

        if (strlen($html) > 262144) {
            throw new TransportException('Isi HTML melebihi batas 256 KB Maily.');
        }

        $payload = [
            'from' => $this->formatFrom($from),
            'to' => $to->getAddress(),
            'subject' => $email->getSubject() ?? '(tanpa subjek)',
            'html' => $html,
        ];

        $replyTo = $email->getReplyTo()[0] ?? null;

        if ($replyTo instanceof Address) {
            $payload['reply_to'] = $replyTo->getAddress();
        }

        $text = $email->getTextBody();

        if (is_string($text) && $text !== '') {
            $payload['text'] = $text;
        }

        try {
            $response = Http::withHeaders([
                'X-API-Key' => $this->apiKey,
            ])
                ->acceptJson()
                ->timeout(20)
                ->post($this->endpoint, $payload);
        } catch (ConnectionException $exception) {
            throw new TransportException(
                'Tidak dapat menghubungi Maily: '.$exception->getMessage(),
                0,
                $exception
            );
        }

        if ($response->failed()) {
            $code = $response->json('code');
            $error = $response->json('error') ?? $response->body();
            $retryAfter = $response->header('Retry-After');

            $detail = trim(sprintf(
                '%s%s%s',
                is_string($error) ? $error : 'Maily menolak email.',
                is_string($code) && $code !== '' ? " ({$code})" : '',
                is_string($retryAfter) && $retryAfter !== '' ? " [retry-after {$retryAfter}s]" : ''
            ));

            throw new TransportException(
                "Maily menolak email (HTTP {$response->status()}): {$detail}"
            );
        }

        $id = $response->json('id');

        if (is_string($id) && $id !== '') {
            $message->setMessageId($id);
        }
    }

    public function __toString(): string
    {
        return 'maily';
    }

    private function formatFrom(Address $from): string
    {
        return $from->getName() !== ''
            ? $from->getName().' <'.$from->getAddress().'>'
            : $from->getAddress();
    }
}
