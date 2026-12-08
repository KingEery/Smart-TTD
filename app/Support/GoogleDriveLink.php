<?php

namespace App\Support;

class GoogleDriveLink
{
    /**
     * Host Google yang diizinkan untuk menyimpan bukti video.
     * Hanya file Google Drive, bukan domain lain yang kebetulan
     * mengandung teks "drive.google.com" di URL-nya.
     */
    private const ALLOWED_HOSTS = [
        'drive.google.com',
        'docs.google.com',
    ];

    /**
     * Ambil ID file dari tautan Google Drive.
     */
    public static function fileId(?string $url): ?string
    {
        if (! is_string($url) || trim($url) === '') {
            return null;
        }

        $parts = parse_url(trim($url));

        if (! is_array($parts)) {
            return null;
        }

        $scheme = strtolower($parts['scheme'] ?? '');
        $host = strtolower($parts['host'] ?? '');

        if (! in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        if (! in_array($host, self::ALLOWED_HOSTS, true)) {
            return null;
        }

        // Tolak URL dengan userinfo, mis. https://drive.google.com@evil.test/
        if (isset($parts['user']) || isset($parts['pass'])) {
            return null;
        }

        $path = $parts['path'] ?? '';

        if (preg_match('#/file/d/([a-zA-Z0-9_-]+)#', $path, $matches)) {
            return $matches[1];
        }

        parse_str($parts['query'] ?? '', $query);

        if (isset($query['id']) && is_string($query['id']) && preg_match('/^[a-zA-Z0-9_-]+$/', $query['id'])) {
            return $query['id'];
        }

        return null;
    }

    /**
     * Ubah tautan apa pun yang valid menjadi tautan "view" yang konsisten.
     */
    public static function canonical(?string $url): ?string
    {
        $fileId = self::fileId($url);

        return $fileId === null
            ? null
            : "https://drive.google.com/file/d/{$fileId}/view";
    }

    /**
     * Apakah host tautan termasuk host Google Drive yang diizinkan.
     */
    public static function isAllowedHost(?string $url): bool
    {
        if (! is_string($url) || trim($url) === '') {
            return false;
        }

        $host = strtolower((string) parse_url(trim($url), PHP_URL_HOST));

        return in_array($host, self::ALLOWED_HOSTS, true);
    }
}
