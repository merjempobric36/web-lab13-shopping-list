<?php
namespace App;

/**
 * Pure functions: no network, no database - easy to test.
 */
class Recipe
{
    /**
     * TheMealDB sends ingredients as strIngredient1..20 and strMeasure1..20.
     * This turns them into one clean list and skips the empty ones.
     */
    public static function ingredients(array $meal): array
    {
        $list = [];
        for ($i = 1; $i <= 20; $i++) {
            $name = trim((string) ($meal["strIngredient$i"] ?? ''));
            if ($name === '') {
                continue;
            }
            $list[] = [
                'name'    => $name,
                'measure' => trim((string) ($meal["strMeasure$i"] ?? '')),
            ];
        }
        return $list;
    }

    /** How big is the shopping trip? Based on the number of ingredients. */
    public static function effort(int $count): string
    {
        return match (true) {
            $count === 0  => 'Unknown',
            $count <= 7   => 'Quick shop',
            $count <= 12  => 'Normal shop',
            default       => 'Big shop',
        };
    }

    /** The raw API answer -> only what the page needs, shortest recipes first. */
    public static function summarize(array $raw): array
    {
        // TheMealDB answers {"meals": null} when nothing is found
        $recipes = [];
        foreach ($raw['meals'] ?? [] as $meal) {
            $ingredients = self::ingredients($meal);
            $recipes[] = [
                'name'        => $meal['strMeal'] ?? 'Unnamed recipe',
                'area'        => $meal['strArea'] ?? '',
                'image'       => $meal['strMealThumb'] ?? '',
                'effort'      => self::effort(count($ingredients)),
                'ingredients' => $ingredients,
            ];
        }
        usort($recipes, fn ($a, $b) => count($a['ingredients']) <=> count($b['ingredients']));
        return $recipes;
    }
}
