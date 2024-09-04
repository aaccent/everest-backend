<?php

namespace App\Modules\Catalog\Helpers;

use Aws\S3\S3Client;
use League\Flysystem\AwsS3V3\AwsS3V3Adapter;
use League\Flysystem\Filesystem;

class S3Helper
{
    private static function getS3DiskWithNoSslVerification()
    {
        $client = new S3Client([
            'credentials' => [
                'key'    => env('AWS_ACCESS_KEY_ID'),
                'secret' => env('AWS_SECRET_ACCESS_KEY'),
            ],
            'region' => env('AWS_DEFAULT_REGION'),
            'version' => 'latest',
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'http' => [
                'verify' => false,
            ],
        ]);

        $adapter = new AwsS3V3Adapter($client, env('AWS_BUCKET'));
        return new Filesystem($adapter);
    }

    public static function getRandomImageFromS3($name = null)
    {
        $disk = self::getS3DiskWithNoSslVerification();

        $files = $disk->listContents('', true)
            ->filter(function ($item) {
                return $item['type'] === 'file';
            });

        $filesArray = iterator_to_array($files, false);

        if ($name !== null) {
            foreach ($filesArray as $file) {
                if (basename($file['path']) === $name) {
                    return $file['path'];
                }
            }

            return null;
        }
        if (empty($filesArray)) {
            return null;
        }

        $randomFile = $filesArray[array_rand($filesArray)];

        return $randomFile['path'];
    }

    public static function getRandomImagesFromS3(int $count = 4)
    {
        $images = [];

        for ($i = 0; $i < $count; $i++) {
            $images[] = self::getRandomImageFromS3();
        }

        return $images;
    }
}
