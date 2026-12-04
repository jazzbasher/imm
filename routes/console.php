<?php

use Illuminate\Foundation\Inspiring;
use App\Models\PodDocument;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


// Schedule::command('inspire')
//     ->everyMinute()
//     ->appendOutputTo(storage_path('logs/pod-index.log'));


Schedule::command('pod:index')->dailyAt('23:00')->withoutOverlapping()->appendOutputTo(storage_path('logs/pod-index.log'));


Schedule::command('model:prune', [
    '--model' => [PodDocument::class],
    '--chunk' => 250, 
])->dailyAt('02:00')->appendOutputTo(storage_path('logs/pod-index.log'));
