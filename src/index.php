<?php

header("Content-Type: application/json");

// --- CORS ---
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

$allowedOrigins = [
    'http://localhost:3000',
];

if (in_array($origin, $allowedOrigins)) {
    header("Access-Control-Allow-Origin: $origin");
    header("Vary: Origin");
}

header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// ❗ ВАЖНО: OPTIONS должен ОБРАБАТЫВАТЬСЯ СРАЗУ
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}


// --- POST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $input = json_decode(file_get_contents('php://input'), true);

    echo json_encode([
        'success' => true,
        'message' => 'User created',
        'name' => $input['name'] ?? null
    ]);

    exit;
}


// --- fallback ---
http_response_code(405);

echo json_encode(['error' => 'Method not allowed']);