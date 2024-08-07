<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ParsTopnlab extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:pars';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to pars topnlanb';

    /**
     * Execute the console command.
     */

    public function __construct()
    {
        parent::__construct();
    }
    public function handle()
    {
        $this->info('Starting to fetch order IDs...');

        try {
            // Fetch IDs from the API
            $response = Http::withOptions([
                'verify' => storage_path('cacert.pem'),
            ])->get('https://agencies-p.topnlab.ru/public/get-ids', [
                'key' => 'b1da8104e15922ef460b19732e1f',
                'type' => 'order',
            ]);

            if ($response->successful()) {
                $ids = $response->json();
                $this->info('Fetched IDs: ' . implode(', ', $ids));

                foreach ($ids as $id) {
                    $this->info("Fetching details for ID: $id");

                    // Fetch details for each ID
                    $detailsResponse = Http::withOptions([
                        'verify' => storage_path('cacert.pem'),
                    ])->get('https://agencies-p.topnlab.ru/public/get-entities', [
                        'id' => $id,
                        'key' => 'b1da8104e15922ef460b19732e1f',
                        'type' => 'order',
                    ]);

                    if ($detailsResponse->successful()) {
                        $details = $detailsResponse->json();
                        $this->info("Details for ID $id: " . json_encode($details));

                        // Process the details or save them to the database here
                    } else {
                        $this->error('Failed to fetch details for ID: ' . $id);
                    }
                }
            } else {
                $this->error('Failed to fetch IDs.');
            }
        } catch (\Exception $e) {
            $this->error('Exception: ' . $e->getMessage());
        }

        $this->info('Finished processing.');
    }
}
