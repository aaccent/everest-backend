<?php

namespace App\Modules\System\Helpers;

use Illuminate\Support\Facades\Storage;

class S3Helper
{
    public static function getImage(?string $path): ?string
    {
        return !is_null($path)
            ? Storage::disk('s3')->url($path)
            : null;
    }

    public function uploadImage()
    {

    }
}
