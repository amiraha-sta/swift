<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Swift_Plus;
use Illuminate\Support\Facades\Log;

class removeSwiftTokens extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'token:removeSwift';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove Swift Tokens from database';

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
        Log::channel('action_request')->info('Inside'); 
        $swiftTokens = Swift_Plus::all();
        foreach($swiftTokens as $swiftToken){
           $diff = now()->diffInDays($swiftToken->created_at); 
           if($diff >= 2){
                Swift_Plus::destroy($swiftToken->id);
           }
        }
    }
}
