<?php

require 'vendor/autoload.php';

use GraphQL\Type\Definition\Type;
use GraphQL\Type\Definition\ObjectType;
use GraphQL\Type\Schema;
use GraphQL\GraphQL;

// Validar método HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'error' => 'Método no permitido. Este endpoint solo acepta POST con JSON.'
    ]);
    exit;
}

// Leer body
$rawInput = file_get_contents('php://input');  // ESTA LINEA ES LA SUPER IMPORTANTE PORQUE ES LA QUE RECIBE LOS POST DE LOS HTTP

$input = json_decode($rawInput, true);

// Validar body vacío o sin query
if (!$input || !isset($input['query']) || trim($input['query']) === '') {
    http_response_code(400);
    echo json_encode([
        'error' => 'Acción no válida: se requiere una query GraphQL en el body JSON.'
    ]);
    exit;
}

$query = $input['query'];
$variables = $input['variables'] ?? null;

// Cargar JSON
$movies = json_decode(file_get_contents(__DIR__ . '/data/movies.json'), true);
$clients = json_decode(file_get_contents(__DIR__ . '/data/clients.json'), true);

// Tipos GraphQL
$movieType = new ObjectType([
    'name' => 'Movie',
    'fields' => [
        'id' => Type::int(),
        'titulo' => Type::string(),
        'anio' => Type::int(),
        'protagonistas' => Type::listOf(Type::string())
    ]
]);

$clientType = new ObjectType([
    'name' => 'Client',
    'fields' => [
        'id' => Type::int(),
        'dni' => Type::string(),
        'nombre' => Type::string(),
        'direccion' => Type::string(),
        'telefono' => Type::string()
    ]
]);

// Query Root
$queryType = new ObjectType([
    'name' => 'Query',
    'fields' => [
        'movies' => [
            'type' => Type::listOf($movieType),
            'resolve' => fn() => $movies
        ],
        'movie' => [
            'type' => $movieType,
            'args' => ['id' => Type::int()],
            'resolve' => fn($root, $args) =>
                array_values(array_filter($movies, fn($m) => $m['id'] == $args['id']))[0] ?? null
        ],
        'clients' => [
            'type' => Type::listOf($clientType),
            'resolve' => fn() => $clients
        ],
        'client' => [
            'type' => $clientType,
            'args' => ['id' => Type::int()],
            'resolve' => fn($root, $args) =>
                array_values(array_filter($clients, fn($c) => $c['id'] == $args['id']))[0] ?? null
        ]
    ]
]);

$schema = new Schema(['query' => $queryType]);

// Ejecutar consulta
try {
    $result = GraphQL::executeQuery($schema, $query, null, null, $variables);
    $output = $result->toArray();
} catch (Exception $e) {
    $output = ['error' => $e->getMessage()];
}

header('Content-Type: application/json');
echo json_encode($output);