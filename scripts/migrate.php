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

$migrationsDir = __DIR__ . '/../database/migrations';
$migrationsTable = 'migrations';

if (!$capsule::schema()->hasTable($migrationsTable)) {
    $capsule::schema()->create($migrationsTable, function ($table) {
        $table->id();
        $table->string('migration');
        $table->integer('batch');
    });
}

$files = glob($migrationsDir . '/*.php');
$ranMigrations = $capsule::table($migrationsTable)->pluck('migration')->toArray();

$pendingMigrations = array_filter($files, function ($file) use ($ranMigrations) {
    $migrationName = basename($file);
    return !in_array($migrationName, $ranMigrations);
});

if (empty($pendingMigrations)) {
    echo "Nenhuma migration pendente.\n";
    exit;
}

$batch = $capsule::table($migrationsTable)->max('batch') + 1;

foreach ($pendingMigrations as $file) {
    $migrationName = basename($file);
    echo "Executando migration: {$migrationName}\n";
    
    try {
        require_once $file;
        $capsule::table($migrationsTable)->insert([
            'migration' => $migrationName,
            'batch' => $batch
        ]);
        echo "✓ Migration {$migrationName} executada com sucesso!\n";
    } catch (Exception $e) {
        echo "✗ Erro ao executar migration {$migrationName}: " . $e->getMessage() . "\n";
    }
}

echo "Todas as migrations foram executadas!\n";
