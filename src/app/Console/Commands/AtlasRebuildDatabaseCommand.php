<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use PDO;
use Throwable;

class AtlasRebuildDatabaseCommand extends Command
{
    protected $signature = 'atlas:db:rebuild
                            {--force : Confirm the destructive local rebuild}';

    protected $description = 'Create the local atlas_core database when missing, then rebuild and seed it safely';

    public function handle(): int
    {
        if (! $this->option('force')) {
            $this->error('This command is destructive. Re-run it with --force after verifying the local target.');

            return self::FAILURE;
        }

        if (app()->environment() !== 'local') {
            $this->error('Blocked: APP_ENV must be exactly local.');

            return self::FAILURE;
        }

        if (config('database.default') !== 'mysql') {
            $this->error('Blocked: DB_CONNECTION must be exactly mysql.');

            return self::FAILURE;
        }

        $connection = config('database.connections.mysql');
        $database = $connection['database'] ?? null;

        if ($database !== 'atlas_core') {
            $this->error('Blocked: DB_DATABASE must be exactly atlas_core.');

            return self::FAILURE;
        }

        $adminUsername = trim((string) env('MVP1_ADMIN_USERNAME', 'julian')) ?: 'julian';
        $adminPassword = env('MVP1_ADMIN_PASSWORD');

        if (! is_string($adminPassword) || $adminPassword === '') {
            $this->error('Blocked: MVP1_ADMIN_PASSWORD must be defined before rebuilding.');

            return self::FAILURE;
        }

        $host = (string) ($connection['host'] ?? '127.0.0.1');
        $port = (string) ($connection['port'] ?? '3306');
        $username = (string) ($connection['username'] ?? '');
        $password = (string) ($connection['password'] ?? '');

        $this->components->info('Atlas Core local database rebuild');
        $this->line("Target database: {$database}");
        $this->line("Host: {$host}");
        $this->line("Port: {$port}");
        $this->line("Initial admin username: {$adminUsername}");

        try {
            $pdo = new PDO(
                "mysql:host={$host};port={$port};charset=utf8mb4",
                $username,
                $password,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],
            );

            $exists = $pdo->prepare(
                'SELECT COUNT(*) FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = ?'
            );
            $exists->execute(['atlas_core']);
            $alreadyExisted = (int) $exists->fetchColumn() === 1;

            // The database name, charset and collation are fixed literals. No
            // user-provided identifier is ever interpolated into this statement.
            $pdo->exec(
                'CREATE DATABASE IF NOT EXISTS `atlas_core` '
                .'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
            );

            $this->components->info(
                $alreadyExisted
                    ? 'Database atlas_core already exists.'
                    : 'Database atlas_core created.'
            );

            DB::purge('mysql');

            $exitCode = Artisan::call('migrate:fresh', [
                '--database' => 'mysql',
                '--seed' => true,
                '--force' => true,
            ]);

            $this->output->write(Artisan::output());

            if ($exitCode !== self::SUCCESS) {
                $this->error('migrate:fresh --seed did not complete successfully.');

                return self::FAILURE;
            }

            $this->components->info('migrate:fresh --seed completed successfully.');
            $this->components->info('Atlas Core local rebuild completed.');

            return self::SUCCESS;
        } catch (Throwable $exception) {
            $message = $this->redact($exception->getMessage(), [
                $password,
                $adminPassword,
                (string) env('MVP1_ADMIN_PIN', ''),
            ]);

            $this->error('Atlas Core rebuild failed: '.$message);

            return self::FAILURE;
        }
    }

    /**
     * @param  list<string>  $secrets
     */
    private function redact(string $message, array $secrets): string
    {
        foreach ($secrets as $secret) {
            if ($secret !== '') {
                $message = str_replace($secret, '[REDACTED]', $message);
            }
        }

        return $message;
    }
}
