<?php

namespace App\Console;

use App\Modules\Tool\Commands\UpdateCustomFieldAnswersCommand;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();
        $schedule->command(UpdateCustomFieldAnswersCommand::class)->daily()->runInBackground();
//        $schedule->command('app:pars')->cron('0 */5 * * *');
    }
    protected $commands = [
        \App\Console\Commands\ParsTopnlab::class
    ];
    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
