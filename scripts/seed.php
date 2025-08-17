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

$seedersDir = __DIR__ . '/../database/seeders';
$seeders = glob($seedersDir . '/*.php');

if (empty($seeders)) {
    echo "Nenhum seeder encontrado.\n";
    exit;
}

echo "Executando seeders:\n";

foreach ($seeders as $seeder) {
    $seederName = basename($seeder);
    echo "Executando seeder: {$seederName}\n";
    
    try {
        require_once $seeder;
        echo "✓ Seeder {$seederName} executado com sucesso!\n";
    } catch (Exception $e) {
        echo "✗ Erro ao executar seeder {$seederName}: " . $e->getMessage() . "\n";
    }
}

echo "Todos os seeders foram executados!\n";
