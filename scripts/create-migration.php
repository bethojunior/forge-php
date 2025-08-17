<?php

global $argv;
$migrationName = $argv[2];
$timestamp = date('Y_m_d_His');
$filename = "{$timestamp}_{$migrationName}.php";
$migrationsDir = __DIR__ . '/../database/migrations';
$filepath = $migrationsDir . '/' . $filename;

if (!is_dir($migrationsDir)) {
    mkdir($migrationsDir, 0755, true);
}

$template = "<?php

use Illuminate\\Database\\Capsule\\Manager as Capsule;

\$schema = Capsule::schema();

\$schema->create('table_name', function (\$table) {
    \$table->id();
    \$table->string('name');
    \$table->timestamps();
});
";

file_put_contents($filepath, $template);

echo "Migration criada: {$filename}\n";
echo "Localização: {$filepath}\n";
echo "Edite o arquivo para definir a estrutura da tabela.\n";
