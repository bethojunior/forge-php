<?php

global $argv;
$modelName = $argv[2];
$modelsDir = __DIR__ . '/../src/Models';
$filepath = $modelsDir . '/' . $modelName . '.php';

if (!is_dir($modelsDir)) {
    mkdir($modelsDir, 0755, true);
}

$tableName = strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $modelName)) . 's';

$template = "<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;

class {$modelName} extends Model
{
    protected \$table = '{$tableName}';
    
    protected \$fillable = [
        'name',
    ];
    
    protected \$hidden = [
        'password',
    ];
}
";

file_put_contents($filepath, $template);

echo "Modelo criado: {$modelName}.php\n";
echo "Localização: {$filepath}\n";
echo "Tabela associada: {$tableName}\n";
