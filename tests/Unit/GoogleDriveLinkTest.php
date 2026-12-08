<?php

namespace Tests\Unit;

use App\Support\GoogleDriveLink;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class GoogleDriveLinkTest extends TestCase
{
    public function test_mengambil_id_dari_berbagai_format_link_drive(): void
    {
        $this->assertSame('abc_123-XYZ', GoogleDriveLink::fileId('https://drive.google.com/file/d/abc_123-XYZ/view?usp=sharing'));
        $this->assertSame('abc_123-XYZ', GoogleDriveLink::fileId('https://drive.google.com/open?id=abc_123-XYZ'));
        $this->assertSame('https://drive.google.com/file/d/abc_123-XYZ/view', GoogleDriveLink::canonical('https://docs.google.com/uc?id=abc_123-XYZ'));
    }

    #[DataProvider('linkTidakValid')]
    public function test_menolak_link_yang_bukan_file_drive(string $url): void
    {
        $this->assertNull(GoogleDriveLink::fileId($url));
        $this->assertNull(GoogleDriveLink::canonical($url));
    }

    public static function linkTidakValid(): array
    {
        return [
            'domain lain yang menyebut drive.google.com di query' => ['https://evil.example/?drive.google.com/file/d/abc/view'],
            'domain mirip drive.google.com' => ['https://drive.google.com.evil.example/file/d/abc/view'],
            'userinfo untuk menyamarkan host' => ['https://drive.google.com@evil.example/file/d/abc/view'],
            'folder drive tanpa id file' => ['https://drive.google.com/drive/folders/abc'],
            'skema berbahaya' => ['javascript:alert(1)'],
            'bukan url' => ['drive.google.com/file/d/abc'],
        ];
    }

    public function test_mengizinkan_host_google_untuk_redirect_lama(): void
    {
        $this->assertTrue(GoogleDriveLink::isAllowedHost('https://drive.google.com/drive/folders/abc'));
        $this->assertFalse(GoogleDriveLink::isAllowedHost('https://evil.example/drive.google.com'));
    }
}
