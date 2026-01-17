<?php

require 'vendor/autoload.php';

use GraphQL\GraphQL;
use App\Schema;

try {
    // 1. Leer query desde POST o GET
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $rawInput = file_get_contents('php://input');
        $input = json_decode($rawInput, true);
        $query = $input['query'] ?? null;
    } else {
        // GET
        $query = $_GET['query'] ?? null;
    }

    if (!$query) {
        throw new Exception("No se recibió ninguna query");
    }

    // 2. Ejecutar GraphQL
    $schema = Schema::build();
    $result = GraphQL::executeQuery($schema, $query);
    $output = $result->toArray();

} catch (Exception $e) {
    $output = ['error' => $e->getMessage()];
}

header('Content-Type: application/json');
echo json_encode($output);