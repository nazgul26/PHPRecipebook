<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Model\Entity\ShoppingList;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * The default shopping list is created the first time it is needed.
 */
class ShoppingListsControllerTest extends TestCase
{
    use IntegrationTestTrait;

    private const USER = 201;
    private const EDITOR = 202;

    protected function setUp(): void
    {
        parent::setUp();
        $this->enableCsrfToken();
        $this->clear();
        foreach ([self::USER => 30, self::EDITOR => 60] as $id => $level) {
            $this->insert('Users', [
                'id' => $id, 'username' => "user$id", 'password' => 'x', 'name' => "User $id",
                'access_level' => $level, 'language' => 'eng', 'country' => 'us', 'email' => "u$id@example.com",
                'locked' => false, 'meal_plan_start_day' => 0, 'dinner_reminders_enabled' => false,
            ]);
        }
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

    public function testIndexCreatesDefaultListOnce(): void
    {
        $this->get('/shopping-lists');
        $this->assertResponseOk();
        $id = $this->onlyList()->id;

        $this->get('/shopping-lists');
        $this->assertResponseOk();
        $this->assertSame($id, $this->onlyList()->id);
    }

    public function testAddRecipeCreatesDefaultList(): void
    {
        $this->post('/shopping-lists/add-recipe/0/1/2');
        $this->assertRedirect();
        $this->assertRecipeListed();
    }

    public function testAddMealPlanCreatesDefaultList(): void
    {
        // SQLite compares the week's dates as text and they lack leading zeros, so use two-digit days and months
        $this->insert('MealPlans', ['id' => 1, 'user_id' => self::USER, 'mealday' => '2030-10-16', 'meal_name_id' => 1,
            'recipe_id' => 1, 'servings' => 2]);
        $this->post('/meal-plans/add-to-shopping-list/10-16-2030');
        $this->assertRedirect();
        $this->assertRecipeListed();
    }

    public function testListOfAnotherUserIsNotFound(): void
    {
        $this->insert('ShoppingLists', ['id' => 1, 'user_id' => self::USER, 'name' => 'DEFAULT']);
        $this->session(['AuthUserId' => self::EDITOR]);
        $this->get('/shopping-lists/index/1');
        $this->assertResponseCode(404);
        $this->assertSame(1, $this->onlyList()->id);
    }

    private function onlyList(): ShoppingList
    {
        $lists = $this->fetchTable('ShoppingLists')->find()->all()->toList();
        $this->assertCount(1, $lists);
        $this->assertSame('DEFAULT', $lists[0]->name);
        $this->assertSame(self::USER, $lists[0]->user_id);

        return $lists[0];
    }

    private function assertRecipeListed(): void
    {
        $items = $this->fetchTable('ShoppingListRecipes')->find()->all()->toList();
        $this->assertCount(1, $items);
        $this->assertSame($this->onlyList()->id, $items[0]->shopping_list_id);
        $this->assertSame(1, $items[0]->recipe_id);
        $this->assertEquals(2, $items[0]->servings);
    }

    private function insert(string $table, array $row): void
    {
        $this->fetchTable($table)->insertQuery()->insert(array_keys($row))->values($row)->execute();
    }

    private function clear(): void
    {
        $tables = ['ShoppingListRecipes', 'ShoppingListIngredients', 'ShoppingLists', 'MealPlans', 'Recipes',
            'MealNames', 'Users'];
        foreach ($tables as $table) {
            $this->fetchTable($table)->deleteAll([]);
        }
    }
}
