<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;

class ApplyWatermarkTest implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    protected $media;

    public function __construct($media)
    {
        $this->media = $media;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $finalImage = Image::make($this->media->getPath());
        $watermarkPath = $this->getWatermarkPath();
        $watermark = Image::make($watermarkPath);

        // Calculate the target width for the watermark based on a percentage of the image width
        $targetWatermarkWidth = $finalImage->width() * 0.2; // You can adjust the percentage as needed
        $watermark->resize($targetWatermarkWidth, null, function ($constraint) {
            $constraint->aspectRatio();
        });

        // Calculate the number of times to repeat the watermark
        $repeatCount = ceil($finalImage->width() / $watermark->width());

        // Calculate the position to place the watermark at the center vertically
        $yPosition = ceil($finalImage->height() / 2);

        // Insert the resized watermark multiple times horizontally
        for ($i = 0; $i < $repeatCount; $i++) {
            $xPosition = $i * $watermark->width();
            $finalImage->insert($watermark, 'top-left', $xPosition, $yPosition);
        }

        $finalImage->save();
    }

    protected function getWatermarkPath()
    {
        // You can retrieve the watermark path from a config file or database
        // For now, let's assume it's stored in the storage/app/public directory
        return public_path('/images/watermark.png');
    }
}
