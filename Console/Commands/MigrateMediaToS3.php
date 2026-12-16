<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MigrateMediaToS3 extends Command
{
    protected $signature = 'media:migrate-to-s3
                            {--dry-run : List files that would be migrated without uploading}
                            {--force : Skip confirmation prompt}';

    protected $description = 'Copy all files from storage/app/public (cPanel) to S3 and update media disk to s3';

    public function handle(): int
    {
        $dryRun = $this->option('dry-run');
        $force = $this->option('force');

        $publicDisk = Storage::disk('public');
        $s3Disk = Storage::disk('s3');

        // Check S3 is configured
        try {
            $s3Disk->getAdapter()->getClient()->getBucketLocation([
                'Bucket' => config('filesystems.disks.s3.bucket'),
            ]);
        } catch (\Throwable $e) {
            $this->error('S3 is not configured or inaccessible: ' . $e->getMessage());
            return self::FAILURE;
        }

        $this->info('Scanning storage/app/public for files...');
        $files = $publicDisk->allFiles();

        if (empty($files)) {
            $this->warn('No files found in storage/app/public.');
            return self::SUCCESS;
        }

        $this->info('Found ' . count($files) . ' file(s).');

        if (!$dryRun && !$force && !$this->confirm('Proceed with upload to S3?', true)) {
            return self::SUCCESS;
        }

        $bar = $this->output->createProgressBar(count($files));
        $bar->start();

        $uploaded = 0;
        $skipped = 0;
        $failed = [];

        foreach ($files as $path) {
            try {
                if ($dryRun) {
                    $skipped++;
                    $bar->advance();
                    continue;
                }

                // Skip if already on S3 with same size (optional: skip re-upload)
                if ($s3Disk->exists($path)) {
                    $localSize = $publicDisk->size($path);
                    $remoteSize = $s3Disk->size($path);
                    if ($localSize === $remoteSize) {
                        $skipped++;
                        $bar->advance();
                        continue;
                    }
                }

                $contents = $publicDisk->get($path);
                $s3Disk->put($path, $contents, 'public');
                $uploaded++;
            } catch (\Throwable $e) {
                $failed[] = ['path' => $path, 'error' => $e->getMessage()];
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        if (!$dryRun && $uploaded > 0) {
            $this->info("Uploaded {$uploaded} file(s) to S3.");
            if ($skipped > 0) {
                $this->info("Skipped {$skipped} (already on S3 or dry-run).");
            }
        }

        if (!empty($failed)) {
            $this->error('Failed: ' . count($failed));
            foreach (array_slice($failed, 0, 10) as $f) {
                $this->line("  - {$f['path']}: {$f['error']}");
            }
            if (count($failed) > 10) {
                $this->line('  ... and ' . (count($failed) - 10) . ' more.');
            }
        }

        // Update media table: point existing media to s3 disk
        if (!$dryRun && (count($failed) === 0 || $uploaded > 0)) {
            $updated = DB::table('media')->where('disk', 'public')->update(['disk' => 's3']);
            $this->info("Updated {$updated} media record(s) to use disk 's3'.");
        }

        if ($dryRun) {
            $this->info('Dry run complete. Run without --dry-run to perform migration.');
        }

        return empty($failed) ? self::SUCCESS : self::FAILURE;
    }
}