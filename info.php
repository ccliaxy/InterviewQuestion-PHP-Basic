<?php

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');

    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);

    exit;
}

$username = $_POST['username'] ?? '';

if (!is_string($username) || trim($username) === '') {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Please enter a username.'
    ]);

    exit;
}

$isVerified = ($username === 'abc');

echo json_encode([
    'success' => $isVerified,
    'message' => $isVerified ? 'Verified' : 'Error'
]);
