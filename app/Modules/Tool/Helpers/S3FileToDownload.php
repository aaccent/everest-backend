<?php

namespace App\Modules\Tool\Helpers;

use Illuminate\Support\Facades\Storage;

class S3FileToDownload
{
    /**
     * @param string $filename
     * @param string $filePath
     * @return string
     */
    public static  function generatePresignedUrl(string $filename, string $filePath): string
    {
        $disk = Storage::disk('s3');

        $filePath = $filePath;
        $presignedUrl = $disk->temporaryUrl(
            $filePath,
            now()->addMinutes(15),
            [
                'ResponseContentDisposition' => 'attachment; filename="' . $filename . '"',
                'ResponseCacheControl' => 'no-cache',
            ]
        );

        return $presignedUrl;
    }
}
