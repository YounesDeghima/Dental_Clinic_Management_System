<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PDO;

class SetupDatabase extends Command
{
    protected $signature = 'db:setup {name? : Database name}';
    protected $description = 'Create a MySQL database, use it, and run migrations';

    public function handle(): int
    {
        $name = $this->argument('name') ?? $this->ask('Database name?');

        if (!preg_match('/^[A-Za-z0-9_]+$/', (string) $name)) {
            $this->error('Use only letters, numbers and underscores.');
            return self::FAILURE;
        }

        // Connect to the MySQL server without selecting a database
        $db = config('database.connections.mysql');
        $pdo = new PDO(
            "mysql:host={$db['host']};port={$db['port']}",
            $db['username'],
            $db['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        // Save it in .env
        $this->setEnv('DB_CONNECTION', 'mysql');
        $this->setEnv('DB_DATABASE', $name);
        $this->call('config:clear');

        // Use it right away
        config([
            'database.default' => 'mysql',
            'database.connections.mysql.database' => $name,
        ]);
        DB::purge('mysql');

        $this->info("Database '$name' is ready.");

        return $this->call('migrate');
    }

    private function setEnv(string $key, string $value): void
    {
        $path = base_path('.env');
        $env = file_get_contents($path);
        $pattern = "/^[# \t]*{$key}=[^\r\n]*/m";
        $line = "{$key}={$value}";

        $env = preg_match($pattern, $env)
            ? preg_replace($pattern, $line, $env, 1)
            : rtrim($env) . PHP_EOL . $line . PHP_EOL;

        file_put_contents($path, $env);
    }
}
