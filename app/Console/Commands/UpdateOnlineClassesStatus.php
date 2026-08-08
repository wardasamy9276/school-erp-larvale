<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OnlineClass;
use Carbon\Carbon;

class UpdateOnlineClassesStatus extends Command
{
    protected $signature = 'classes:update-status';

    protected $description = 'Update online classes status automatically';


    public function handle()
    {

        $now = Carbon::now();


        OnlineClass::where('start_time','<=',$now)
        ->where('end_time','>=',$now)
        ->update([
            'status'=>'live'
        ]);


        OnlineClass::where('end_time','<',$now)
        ->update([
            'status'=>'finished'
        ]);


        $this->info('Classes status updated');

    }
}