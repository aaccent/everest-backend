<?php

namespace App\Modules\System\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Spatie\Image\Image;

class S3Helper
{
    public static function getImage(?string $path): ?string
    {
        return Cache::remember(
            key: 'image_s3_' . md5($path),
            ttl: Carbon::now()->addHours(2),
            callback: function () use ($path) {
                return !is_null($path)
                    ? Storage::disk('s3')->url($path)
                    : null;
            }
        );
    }

    public function uploadImage(string $path)
    {
        Image::load($path)
            ->optimize()
            ->save($path);
    }
}
