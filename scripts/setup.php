<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use Illuminate\Database\Capsule\Manager as Capsule;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

echo "Aguardando banco de dados estar disponível...\n";
$maxAttempts = 30;
$attempt = 0;

while ($attempt < $maxAttempts) {
    try {
        $pdo = new PDO(
            "mysql:host={$_ENV['DB_HOST']};port={$_ENV['DB_PORT']}",
            $_ENV['DB_USERNAME'],
            $_ENV['DB_PASSWORD']
        );
        echo "Conexão com banco estabelecida!\n";
        break;
    } catch (PDOException $e) {
        $attempt++;
        echo "Tentativa {$attempt}/{$maxAttempts}: Aguardando banco...\n";
        if ($attempt >= $maxAttempts) {
            echo "Erro: Não foi possível conectar ao banco após {$maxAttempts} tentativas\n";
            exit(1);
        }
        sleep(2);
    }
}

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

echo "Verificando se as tabelas já existem...\n";
try {
    $capsule::connection()->getPdo()->query("SELECT 1 FROM users LIMIT 1");
    echo "Tabela 'users' já existe!\n";
    echo "Deseja fazer refresh do banco de dados? (s/N): ";
    $handle = fopen("php://stdin", "r");
    $line = fgets($handle);
    fclose($handle);
    
    if (trim(strtolower($line)) === 's' || trim(strtolower($line)) === 'sim') {
        echo "Fazendo refresh do banco...\n";
        $capsule::schema()->dropIfExists('users');
        echo "Executando migrações...\n";
        require_once __DIR__ . '/../database/migrations/create_users_table.php';
        echo "Executando seeders...\n";
        require_once __DIR__ . '/../database/seeders/UserSeeder.php';
        echo "Refresh concluído!\n";
    } else {
        echo "Executando apenas seeders...\n";
        require_once __DIR__ . '/../database/seeders/UserSeeder.php';
        echo "Seeders executados!\n";
    }
} catch (Exception $e) {
    echo "Tabela 'users' não existe. Executando migrações...\n";
    require_once __DIR__ . '/../database/migrations/create_users_table.php';
    echo "Executando seeders...\n";
    require_once __DIR__ . '/../database/seeders/UserSeeder.php';
    echo "Configuração concluída!\n";
}
