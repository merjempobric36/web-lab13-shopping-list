<?php
// GET /api/recipes.php?dish=chicken  ->  {"recipes":[{"name":...,"ingredients":[...]}]}
require __DIR__ . '/../../vendor/autoload.php';

use App\MealDbClient;
use App\Recipe;

header('Content-Type: application/json');

$dish = $_GET['dish'] ?? '';
$dish = is_string($dish) ? trim($dish) : '';
if (strlen($dish) < 2 || strlen($dish) > 40) {
    http_response_code(400);
    echo json_encode(['error' => 'Type a dish name with 2 to 40 characters.']);
    exit;
}

try {
    $raw = (new MealDbClient())->search($dish);
    echo json_encode(['recipes' => Recipe::summarize($raw)]);
} catch (Throwable $e) {
    http_response_code(502);                       // the API behind us failed
    echo json_encode(['error' => $e->getMessage()]);
}
