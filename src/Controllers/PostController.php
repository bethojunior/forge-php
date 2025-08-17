<?php

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class PostController
{
    public function index(Request $request, Response $response): Response
    {
        $response->getBody()->write(json_encode(['message' => 'Post Controller']));
        return $response->withHeader('Content-Type', 'application/json');
    }
    
    public function show(Request $request, Response $response, array $args): Response
    {
        $id = $args['id'];
        $response->getBody()->write(json_encode(['id' => $id, 'message' => 'Post show']));
        return $response->withHeader('Content-Type', 'application/json');
    }
    
    public function store(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        $response->getBody()->write(json_encode(['data' => $data, 'message' => 'Post created']));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(201);
    }
    
    public function update(Request $request, Response $response, array $args): Response
    {
        $id = $args['id'];
        $data = $request->getParsedBody();
        $response->getBody()->write(json_encode(['id' => $id, 'data' => $data, 'message' => 'Post updated']));
        return $response->withHeader('Content-Type', 'application/json');
    }
    
    public function destroy(Request $request, Response $response, array $args): Response
    {
        $id = $args['id'];
        $response->getBody()->write(json_encode(['id' => $id, 'message' => 'Post deleted']));
        return $response->withHeader('Content-Type', 'application/json');
    }
}
