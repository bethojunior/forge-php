<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use Illuminate\Database\Capsule\Manager as Capsule;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$capsule = new Capsule;
$capsule->addConnection([
    'driver' => $_ENV['DB_CONNECTION'],
    'host' => $_ENV['DB_HOST'],
    'port' => $_ENV['DB_PORT'],
    'database' => $_ENV['DB_DATABASE'],
    'username' => $_ENV['DB_USERNAME'],
    'password' => $_ENV['DB_PASSWORD'],
    'charset' => 'utf8',
    'collation' => 'utf8_unicode_ci',
    'prefix' => '',
]);
$capsule->setAsGlobal();
$capsule->bootEloquent();

$migrationsTable = 'migrations';

if (!$capsule::schema()->hasTable($migrationsTable)) {
    echo "Nenhuma migration executada ainda.\n";
    exit;
}

$lastBatch = $capsule::table($migrationsTable)->max('batch');
$lastBatchMigrations = $capsule::table($migrationsTable)
    ->where('batch', $lastBatch)
    ->orderBy('id', 'desc')
    ->get();

if ($lastBatchMigrations->isEmpty()) {
    echo "Nenhuma migration para reverter.\n";
    exit;
}

echo "Revertendo migrations do batch {$lastBatch}:\n";

foreach ($lastBatchMigrations as $migration) {
    $migrationFile = __DIR__ . '/../database/migrations/' . $migration->migration;
    
    if (file_exists($migrationFile)) {
        echo "Revertendo: {$migration->migration}\n";
        
        try {
            $capsule::schema()->dropIfExists('users');
            $capsule::table($migrationsTable)->where('id', $migration->id)->delete();
            echo "✓ Migration {$migration->migration} revertida!\n";
        } catch (Exception $e) {
            echo "✗ Erro ao reverter migration {$migration->migration}: " . $e->getMessage() . "\n";
        }
    }
}

echo "Rollback concluído!\n";
