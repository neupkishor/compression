<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RemoveWatermarks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'remove-watermarks';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This removes the watermarks from the images.';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $this->info('Removing watermarks...');

        array_map('unlink', glob(public_path('images/watermark_*')));

        $this->info('Watermarks removed!');
    }
}
