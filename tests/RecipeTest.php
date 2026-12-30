<?php
namespace Tests;

use App\Recipe;
use PHPUnit\Framework\TestCase;

class RecipeTest extends TestCase
{
    public function test_ingredients_skips_empty_slots_and_trims_spaces(): void
    {
        $meal = [
            'strIngredient1' => ' Flour ', 'strMeasure1' => '500g ',
            'strIngredient2' => '',        'strMeasure2' => ' ',
            'strIngredient3' => 'Salt',    'strMeasure3' => null,
            'strIngredient4' => null,
        ];

        $this->assertSame([
            ['name' => 'Flour', 'measure' => '500g'],
            ['name' => 'Salt', 'measure' => ''],
        ], Recipe::ingredients($meal));
    }

    public function test_effort_changes_at_the_limits(): void
    {
        $this->assertSame('Quick shop', Recipe::effort(7));
        $this->assertSame('Normal shop', Recipe::effort(8));
        $this->assertSame('Normal shop', Recipe::effort(12));
        $this->assertSame('Big shop', Recipe::effort(13));
    }

    public function test_summarize_puts_the_shortest_recipe_first(): void
    {
        $raw = ['meals' => [
            ['strMeal' => 'Long', 'strIngredient1' => 'Egg', 'strIngredient2' => 'Milk'],
            ['strMeal' => 'Short', 'strIngredient1' => 'Egg'],
        ]];

        $this->assertSame(['Short', 'Long'], array_column(Recipe::summarize($raw), 'name'));
    }

    public function test_summarize_returns_an_empty_list_when_nothing_is_found(): void
    {
        $this->assertSame([], Recipe::summarize(['meals' => null]));
    }
}
