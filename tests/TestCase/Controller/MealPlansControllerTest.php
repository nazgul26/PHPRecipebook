<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * Saving the meal plan dialog.
 */
class MealPlansControllerTest extends TestCase
{
    use IntegrationTestTrait;

    private const USER = 201;
    private const URL = '/meal-plans/edit/undefined/2030-02-01';
    private const MEAL = ['mealday' => '2030-02-01', 'meal_name_id' => 1, 'recipe_id' => 1, 'servings' => 2, 'days' => 1];

    protected function setUp(): void
    {
        parent::setUp();
        $this->enableCsrfToken();
        $this->clear();
        $this->insert('Users', [
            'id' => self::USER, 'username' => 'cook', 'password' => 'x', 'name' => 'Cook', 'access_level' => 30,
            'language' => 'eng', 'country' => 'us', 'email' => 'cook@example.com', 'locked' => false,
            'meal_plan_start_day' => 0, 'dinner_reminders_enabled' => false,
        ]);
        $this->insert('MealNames', ['id' => 1, 'name' => 'Dinner']);
        $this->insert('Recipes', ['id' => 1, 'user_id' => self::USER, 'name' => 'Tomato Soup', 'private' => false,
            'serving_size' => 2, 'system_type' => 'usa']);
        $this->session(['AuthUserId' => self::USER]);
    }

    protected function tearDown(): void
    {
        $this->clear();
        parent::tearDown();
    }

    public function testSavesMeal(): void
    {
        $this->post(self::URL, self::MEAL);
        $this->assertResponseOk();
        $this->assertResponseContains('saved.meal');
        $this->assertSame(1, $this->countMeals());
    }

    public function testMissingRecipeIsExplained(): void
    {
        $this->post(self::URL, ['recipe_id' => ''] + self::MEAL);
        $this->assertResponseOk();
        $this->assertResponseContains('alert-danger');
        $this->assertResponseContains('could not be saved. Choose a recipe from the list.');

        $meal = self::MEAL;
        unset($meal['recipe_id']);
        $this->post(self::URL, $meal);
        $this->assertResponseContains('could not be saved. Choose a recipe from the list.');
        $this->assertSame(0, $this->countMeals());
    }

    public function testSameMealTwiceIsExplained(): void
    {
        $this->post(self::URL, self::MEAL);
        $this->post(self::URL, self::MEAL);
        $this->assertResponseOk();
        $this->assertResponseContains('This recipe is already planned for that meal.');
        $this->assertResponseContains('value="Tomato Soup"');
        $this->assertSame(1, $this->countMeals());
    }

    public function testExistingMealCanBeSavedAgain(): void
    {
        $this->insert('MealPlans', ['id' => 1, 'user_id' => self::USER, 'mealday' => '2030-02-01', 'meal_name_id' => 1,
            'recipe_id' => 1, 'servings' => 2]);
        $this->post('/meal-plans/edit/1/2030-02-01', ['id' => 1, 'servings' => 5] + self::MEAL);
        $this->assertResponseContains('saved.meal');
        $this->assertSame(5, $this->fetchTable('MealPlans')->get(1)->servings);
    }

    public function testEmptyDaysMeansOneDay(): void
    {
        $this->post(self::URL, ['days' => ''] + self::MEAL);
        $this->assertResponseOk();
        $this->assertResponseContains('saved.meal');
        $this->assertSame(1, $this->countMeals());
    }

    private function countMeals(): int
    {
        return $this->fetchTable('MealPlans')->find()->count();
    }

    private function insert(string $table, array $row): void
    {
        $this->fetchTable($table)->insertQuery()->insert(array_keys($row))->values($row)->execute();
    }

    private function clear(): void
    {
        foreach (['MealPlans', 'Recipes', 'MealNames', 'Users'] as $table) {
            $this->fetchTable($table)->deleteAll([]);
        }
    }
}
