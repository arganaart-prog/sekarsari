<?php

// Load Laravel Bootstrap
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Create request for unified search
$request = Illuminate\Http\Request::create('/api/search', 'GET', ['q' => 'bunga']);
$response = $kernel->handle($request);

echo "Status: " . $response->getStatusCode() . "\n";
echo "Content: \n";
$content = json_decode($response->getContent(), true);
echo json_encode($content, JSON_PRETTY_PRINT) . "\n";

$kernel->terminate($request, $response);
