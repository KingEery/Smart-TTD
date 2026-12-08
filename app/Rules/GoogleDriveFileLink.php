<?php

namespace App\Rules;

use App\Support\GoogleDriveLink;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class GoogleDriveFileLink implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || GoogleDriveLink::fileId($value) === null) {
            $fail('Tautan harus berupa link file Google Drive yang valid, contoh: https://drive.google.com/file/d/ID_FILE/view.');
        }
    }
}
