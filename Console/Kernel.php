<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Optimized queue worker with limits to prevent connection exhaustion
        $schedule->command('queue:work --stop-when-empty --timeout=60 --max-jobs=20 --max-time=300')
            ->everyMinute()
            ->withoutOverlapping(5) // Lock for 5 minutes to prevent overlapping
            ->runInBackground()
            ->appendOutputTo(storage_path('logs/queue-worker.log'));

        // Restart queue workers every hour to prevent connection leaks
        $schedule->command('queue:restart')
            ->hourly();

        $schedule->command('remove-watermarks')
            ->dailyAt('00:00')
            ->withoutOverlapping();

        // $schedule->call(function () {
        //     \DB::table('properties')
        //         ->where('property_for', 'sold')
        //         ->where('sold_date', '<=', now()->subMonth())
        //         ->delete();
        // })->daily();

    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
