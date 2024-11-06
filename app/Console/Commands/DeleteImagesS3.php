<?php

namespace App\Console\Commands;

use Aws\S3\S3Client;
use Illuminate\Console\Command;

class DeleteImagesS3 extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-images-s3';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete images s3 when image name length more than 30';

    /**
     * Execute the console command.
     */

    public function handle()
    {
        $this->info('Starting deleting process.');
        $this->deleteLongNamedFiles();
        $this->info('Finish deleting process.');
    }


    private function deleteLongNamedFiles()
    {

        $s3Client = new S3Client([
            'version' => 'latest',
            'region' => env('AWS_DEFAULT_REGION'),
            'credentials' => [
                'key' => env('AWS_ACCESS_KEY_ID'),
                'secret' => env('AWS_SECRET_ACCESS_KEY'),
            ],
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'http' => [
                'verify' => false,
            ],
        ]);


        $bucket = env('AWS_BUCKET');

        try {
            $objects = [];
            $result = $s3Client->listObjectsV2([
                'Bucket' => $bucket,
                'Prefix' => 'images/',
            ]);


            $objects = array_merge($objects, $result['Contents']);


            while ($result['IsTruncated']) {
                $result = $s3Client->listObjectsV2([
                    'Bucket' => $bucket,
                    'Prefix' => 'images/',
                    'ContinuationToken' => $result['NextContinuationToken'],
                ]);
                $objects = array_merge($objects, $result['Contents']);
            }


            foreach ($objects as $object) {
                $fileName = $object['Key'];
                $actualFileName = substr($fileName, strlen('/images'));

                if (strlen($actualFileName) > 30) {
                    $this->info("Deleting: $actualFileName");
                    $s3Client->deleteObject([
                        'Bucket' => $bucket,
                        'Key' => $fileName,
                    ]);
                }
            }
        } catch (\Exception $e) {
            $this->error("Error - " . $e->getMessage());
        }
    }
}
