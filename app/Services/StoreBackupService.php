<?php

namespace App\Services;

use App\Models\BackupRun;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Process;

class StoreBackupService
{
    public function create(string $type = 'full', ?int $requestedBy = null): BackupRun
    {
        if (! in_array($type, ['database', 'files', 'full'], true)) {
            throw new RuntimeException('نوع النسخة الاحتياطية غير صالح.');
        }

        $run = BackupRun::create([
            'backup_number' => 'BKP-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5)),
            'backup_type' => $type,
            'status' => 'running',
            'storage_disk' => 'private-local',
            'requested_by' => $requestedBy,
            'started_at' => now(),
        ]);

        $directory = storage_path('app/private/backups');
        File::ensureDirectoryExists($directory, 0750, true);
        $stamp = now()->format('Y-m-d_H-i-s');
        $databaseFile = null;

        try {
            if (in_array($type, ['database', 'full'], true)) {
                $databaseFile = $directory . "/database_{$stamp}.sql.gz";
                $this->dumpDatabase($databaseFile);
            }

            if ($type === 'files') {
                $finalFile = $directory . "/files_{$stamp}.tar.gz";
                $this->archiveFiles($finalFile);
            } elseif ($type === 'full') {
                $finalFile = $directory . "/full_{$stamp}.tar.gz";
                $this->archiveFull($finalFile, $databaseFile);
                @unlink($databaseFile);
            } else {
                $finalFile = $databaseFile;
            }

            clearstatcache(true, $finalFile);
            $run->update([
                'status' => 'completed',
                'file_path' => 'backups/' . basename($finalFile),
                'size_bytes' => filesize($finalFile) ?: null,
                'checksum' => hash_file('sha256', $finalFile),
                'completed_at' => now(),
            ]);

            $this->removeExpired($directory);
            return $run->fresh();
        } catch (\Throwable $e) {
            if ($databaseFile && is_file($databaseFile)) @unlink($databaseFile);
            $run->update([
                'status' => 'failed',
                'error_message' => Str::limit($e->getMessage(), 4000, ''),
                'completed_at' => now(),
            ]);
            throw $e;
        }
    }

    private function dumpDatabase(string $output): void
    {
        $config = config('database.connections.' . config('database.default'));
        if (($config['driver'] ?? null) !== 'mysql') {
            throw new RuntimeException('النسخ التلقائي الحالي يدعم قاعدة MySQL فقط.');
        }

        $finder = Process::fromShellCommandline('command -v mysqldump || command -v mariadb-dump');
        $finder->run();
        $binary = trim($finder->getOutput());
        if (! $finder->isSuccessful() || $binary === '') {
            throw new RuntimeException('لم يتم العثور على mysqldump أو mariadb-dump في الخادم.');
        }

        $optionFile = tempnam(storage_path('app/private/backups'), 'mysql_');
        if ($optionFile === false) throw new RuntimeException('تعذر إنشاء ملف إعداد مؤقت.');

        $contents = "[client]\n"
            . 'host=' . $this->optionValue((string) ($config['host'] ?? '127.0.0.1')) . "\n"
            . 'port=' . (int) ($config['port'] ?? 3306) . "\n"
            . 'user=' . $this->optionValue((string) ($config['username'] ?? '')) . "\n"
            . 'password=' . $this->optionValue((string) ($config['password'] ?? '')) . "\n";
        file_put_contents($optionFile, $contents, LOCK_EX);
        chmod($optionFile, 0600);

        $handle = gzopen($output, 'wb9');
        if ($handle === false) {
            @unlink($optionFile);
            throw new RuntimeException('تعذر إنشاء ملف نسخة قاعدة البيانات.');
        }

        try {
            $process = new Process([
                $binary,
                "--defaults-extra-file={$optionFile}",
                '--single-transaction', '--quick', '--skip-lock-tables',
                '--default-character-set=utf8mb4',
                (string) $config['database'],
            ]);
            $process->setTimeout(600);
            $process->run(function (string $type, string $buffer) use ($handle) {
                if ($type === Process::OUT) gzwrite($handle, $buffer);
            });
            if (! $process->isSuccessful()) {
                throw new RuntimeException(trim($process->getErrorOutput()) ?: 'فشل نسخ قاعدة البيانات.');
            }
        } finally {
            gzclose($handle);
            @unlink($optionFile);
        }
    }

    private function archiveFiles(string $output): void
    {
        $source = storage_path('app/public');
        File::ensureDirectoryExists($source, 0755, true);
        $this->runProcess(['tar', '-czf', $output, '-C', storage_path('app'), 'public']);
    }

    private function archiveFull(string $output, string $databaseFile): void
    {
        $source = storage_path('app/public');
        File::ensureDirectoryExists($source, 0755, true);
        $this->runProcess([
            'tar', '-czf', $output,
            '-C', dirname($databaseFile), basename($databaseFile),
            '-C', storage_path('app'), 'public',
        ]);
    }

    private function runProcess(array $command): void
    {
        $process = new Process($command);
        $process->setTimeout(900);
        $process->run();
        if (! $process->isSuccessful()) {
            throw new RuntimeException(trim($process->getErrorOutput()) ?: 'فشل إنشاء أرشيف النسخة الاحتياطية.');
        }
    }

    private function removeExpired(string $directory): void
    {
        $days = max((int) env('BACKUP_RETENTION_DAYS', 14), 1);
        $cutoff = now()->subDays($days)->timestamp;
        foreach (File::files($directory) as $file) {
            if ($file->getMTime() < $cutoff) File::delete($file->getPathname());
        }
    }

    private function optionValue(string $value): string
    {
        return '"' . str_replace(['\\', '"'], ['\\\\', '\\"'], $value) . '"';
    }
}
