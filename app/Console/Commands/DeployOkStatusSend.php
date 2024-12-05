<?php

namespace App\Console\Commands;

use App\Modules\Logger\Dto\Info\TelegramInfo;
use App\Modules\Logger\Helpers\LoggerHelper;
use Illuminate\Console\Command;

class DeployOkStatusSend extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:deploy-ok-status-send';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
//        LoggerHelper::log(
//            new TelegramInfo(
//                message: 'Деплой прошел успешно'
//            )
//        );
    }
}
