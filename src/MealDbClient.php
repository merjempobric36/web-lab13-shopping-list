<?php
namespace App;

/**
 * The only class that talks to the public API (TheMealDB, no key needed).
 */
class MealDbClient
{
    private const URL = 'https://www.themealdb.com/api/json/v1/1/search.php';

    public function search(string $dish): array
    {
        $url = self::URL . '?' . http_build_query(['s' => $dish]);
        $context = stream_context_create(['http' => ['timeout' => 8, 'ignore_errors' => true]]);
        $body = @file_get_contents($url, false, $context);
        if ($body === false) {
            throw new \RuntimeException('The recipe API cannot be reached.');
        }
        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new \RuntimeException('The recipe API sent no JSON.');
        }
        return $data;
    }
}
