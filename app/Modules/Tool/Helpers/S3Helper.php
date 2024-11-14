<?php

namespace App\Modules\Tool\Helpers;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Spatie\Image\Image;
use Spatie\Image\Manipulations;

class S3Helper
{
    /**
     * @param string $filename
     * @param mixed $filePath
     * @return string|null
     */
    public static function generateUrl(string $filename, mixed $filePath): string|null
    {

        if (!$filePath) {
            return null;
        }

        $disk = Storage::disk('s3');

        $filePath = $filePath;
        $presignedUrl = $disk->temporaryUrl(
            $filePath,
            now()->addMinutes(15),
            [
                'ResponseContentDisposition' => 'attachment; filename="' . $filename . '.pdf"',
                'ResponseCacheControl' => 'no-cache',
            ]
        );

        return $presignedUrl;
    }

    public static function getUrl(?string $path): ?string
    {
        return is_null($path) ? null : Storage::disk('s3')->url($path);
    }

    public static function uploadFile(string $path)
    {
        $img = Image::load($path)->optimize();

        $img->save(($path));

        dd(2);
    }
}
