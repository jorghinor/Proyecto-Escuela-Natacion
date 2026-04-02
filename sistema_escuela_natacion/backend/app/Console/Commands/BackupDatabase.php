<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class BackupDatabase extends Command
{
    protected $signature = 'backup:database';
    protected $description = 'Genera un backup SQL de la base de datos';

    public function handle(): int
    {
        $host = env('DB_HOST', '127.0.0.1');
        $port = env('DB_PORT', '3306');
        $database = env('DB_DATABASE');
        $user = env('DB_USERNAME');
        $password = env('DB_PASSWORD');

        $backupDir = storage_path('app/backups');
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $filename = sprintf('%s/backup_%s.sql', $backupDir, now()->format('Ymd_His'));

        $process = new Process([
            'mysqldump',
            "-h{$host}",
            "-P{$port}",
            "-u{$user}",
            "-p{$password}",
            $database,
        ]);
        $process->run();

        if (!$process->isSuccessful()) {
            $this->error($process->getErrorOutput());
            return Command::FAILURE;
        }

        file_put_contents($filename, $process->getOutput());

        $this->info('Backup generado: ' . $filename);

        return Command::SUCCESS;
    }
}
