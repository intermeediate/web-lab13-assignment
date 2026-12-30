<?php
// GET /api/weather.php?city=sarajevo  ->  {"city":"Sarajevo","temperature":4,...}
require __DIR__ . '/../../vendor/autoload.php';

use App\OpenMeteoClient;
use App\Weather;

header('Content-Type: application/json');

$key = $_GET['city'] ?? 'sarajevo';
if (!isset(Weather::CITIES[$key])) {
    http_response_code(400);
    echo json_encode(['error' => 'Unknown city. Use one of: ' . implode(', ', array_keys(Weather::CITIES))]);
    exit;
}

$city = Weather::CITIES[$key];
try {
    $raw = (new OpenMeteoClient())->current($city['lat'], $city['lon']);
    echo json_encode(Weather::summarize($city['name'], $raw));
} catch (Throwable $e) {
    http_response_code(502);                       // 502 Bad Gateway: the API behind us failed
    echo json_encode(['error' => $e->getMessage()]);
}
