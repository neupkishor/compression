<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Intervention\Image\ImageManagerStatic as Image;

class ApplyWatermark implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public $tries = 3;

    /**
     * The number of seconds the job can run before timing out.
     */
    public $timeout = 120; // 2 minutes max per image

    /**
     * The number of seconds to wait before retrying the job.
     */
    public $backoff = 30;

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
        try {
            $finalImage = Image::make($this->media->getPath());
            $watermarkPath = $this->getWatermarkPath();

            if (!file_exists($watermarkPath)) {
                \Log::warning("Watermark file not found: {$watermarkPath}");
                return;
            }

            $watermark = Image::make($watermarkPath)->opacity(75);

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
        } catch (\Exception $e) {
            \Log::error("Watermark job failed for media ID: {$this->media->id}", [
                'error' => $e->getMessage()
            ]);
            throw $e; // Re-throw to trigger retry
        }
    }

    protected function getWatermarkPath(): string
    {
        return public_path('/images/watermark.png');
    }
}
