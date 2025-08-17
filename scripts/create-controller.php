<?php

global $argv;
$controllerName = $argv[2];
$controllersDir = __DIR__ . '/../src/Controllers';
$filepath = $controllersDir . '/' . $controllerName . 'Controller.php';

if (!is_dir($controllersDir)) {
    mkdir($controllersDir, 0755, true);
}

$template = "<?php

namespace App\\Controllers;

use Psr\\Http\\Message\\ResponseInterface as Response;
use Psr\\Http\\Message\\ServerRequestInterface as Request;

class {$controllerName}Controller
{
    public function index(Request \$request, Response \$response): Response
    {
        \$response->getBody()->write(json_encode(['message' => '{$controllerName} Controller']));
        return \$response->withHeader('Content-Type', 'application/json');
    }
    
    public function show(Request \$request, Response \$response, array \$args): Response
    {
        \$id = \$args['id'];
        \$response->getBody()->write(json_encode(['id' => \$id, 'message' => '{$controllerName} show']));
        return \$response->withHeader('Content-Type', 'application/json');
    }
    
    public function store(Request \$request, Response \$response): Response
    {
        \$data = \$request->getParsedBody();
        \$response->getBody()->write(json_encode(['data' => \$data, 'message' => '{$controllerName} created']));
        return \$response->withHeader('Content-Type', 'application/json')->withStatus(201);
    }
    
    public function update(Request \$request, Response \$response, array \$args): Response
    {
        \$id = \$args['id'];
        \$data = \$request->getParsedBody();
        \$response->getBody()->write(json_encode(['id' => \$id, 'data' => \$data, 'message' => '{$controllerName} updated']));
        return \$response->withHeader('Content-Type', 'application/json');
    }
    
    public function destroy(Request \$request, Response \$response, array \$args): Response
    {
        \$id = \$args['id'];
        \$response->getBody()->write(json_encode(['id' => \$id, 'message' => '{$controllerName} deleted']));
        return \$response->withHeader('Content-Type', 'application/json');
    }
}
";

file_put_contents($filepath, $template);

echo "Controller criado: {$controllerName}Controller.php\n";
echo "Localização: {$filepath}\n";
