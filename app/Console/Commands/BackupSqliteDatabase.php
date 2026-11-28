<?php

namespace App\Console\Commands;

use App\Services\SqliteBackupService;
use Illuminate\Console\Command;
use Throwable;

class BackupSqliteDatabase extends Command
{
    protected $signature = 'app:backup-database';

    protected $description = 'Create a SQLite database backup on the Desktop';

    public function handle(SqliteBackupService $backupService): int
    {
        try {
            $path = $backupService->create();
            $this->info("Backup created: {$path}");

            return self::SUCCESS;
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }
}
