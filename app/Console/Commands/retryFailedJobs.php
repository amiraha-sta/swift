<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class retryFailedJobs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'retry:failed';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Retry failed jobs and log to log file';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        /* \Artisan::call('queue:retry all', function () {
            Log::channel('schedule')->info('Retry failed jobs ran at: '.now());
        }); */
        \Artisan::call('queue:retry all');
        Log::channel('schedule')->info('Retry failed jobs ran at: '.now());

        
        /* \Artisan::call('cache:clear');

        dd('cache clear successfully'); */
        
    }
}
