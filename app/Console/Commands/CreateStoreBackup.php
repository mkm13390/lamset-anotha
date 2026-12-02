<?php

namespace App\Console\Commands;

use App\Services\StoreBackupService;
use Illuminate\Console\Command;

class CreateStoreBackup extends Command
{
    protected $signature = 'store:backup {type=full : database, files, or full}';
    protected $description = 'Create a private backup of the store database and uploaded files';

    public function handle(StoreBackupService $backups): int
    {
        try {
            $run = $backups->create((string) $this->argument('type'));
            $this->info("Backup completed: {$run->file_path}");
            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }
    }
}
