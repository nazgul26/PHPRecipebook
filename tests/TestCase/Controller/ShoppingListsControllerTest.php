<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Model\Entity\ShoppingList;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * Creating the default shopping list, and listing its ingredients by store section.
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

    public function testSelectShowsIngredientsWithoutSection(): void
    {
        $this->prepareSections();
        $this->get('/shopping-lists/select/1');
        $this->assertResponseOk();
        $this->assertSame([
            ['Milk', 'Dairy'],
            ['Basil', 'Produce'],
            ['Candles', 'No store section'],
            ['Batteries', 'No store section'],
        ], $this->shownItems());
        $this->assertSame(3, substr_count((string)$this->_response->getBody(), 'class="storeLocation"'));
    }

    public function testInstoreShowsSectionsMissingFromLayout(): void
    {
        $this->prepareSections();
        // 99 was deleted, and 2 is listed twice
        $this->insert('Stores', ['id' => 1, 'name' => 'Corner shop', 'layout' => '2,99,2']);
        $this->post('/shopping-lists/instore/1');
        $this->assertResponseOk();
        $this->assertSame([
            ['Basil', 'Produce'],
            ['Milk', 'Dairy'],
            ['Candles', 'No store section'],
            ['Batteries', 'No store section'],
        ], $this->shownItems());
    }

    public function testInstoreWithoutLayoutShowsEverything(): void
    {
        $this->prepareSections();
        $this->insert('Stores', ['id' => 1, 'name' => 'Corner shop', 'layout' => null]);
        $this->post('/shopping-lists/instore/1');
        $this->assertResponseOk();
        $this->assertSame(['Milk', 'Basil', 'Candles', 'Batteries'], array_column($this->shownItems(), 0));
    }

    public function testInstoreHidesSelectedIngredientWithoutSection(): void
    {
        $this->prepareSections();
        $this->insert('Stores', ['id' => 1, 'name' => 'Corner shop', 'layout' => '2']);
        $this->get('/shopping-lists/select/1');
        $remove = [];
        foreach ($this->viewVariable('list') as $i => $lines) {
            foreach ($lines as $j => $line) {
                if ($line->name === 'Candles') {
                    $remove[] = "$i-$j";
                }
            }
        }
        $this->assertCount(1, $remove);

        $this->post('/shopping-lists/instore/1', ['remove' => $remove]);
        $this->assertResponseOk();
        $this->assertResponseNotContains('Candles');
        foreach (['Basil', 'Milk', 'Batteries'] as $name) {
            $this->assertResponseContains($name);
        }
    }

    public function testShoppingPagesEscapeNames(): void
    {
        $this->prepareSections();
        $this->insert('Stores', ['id' => 1, 'name' => '<i>store', 'layout' => '1']);
        $this->fetchTable('Ingredients')->updateAll(['name' => '<i>ingredient'], ['id' => 4]);
        $this->fetchTable('Units')->updateAll(['name' => '<i>unit'], ['id' => 1]);
        $this->fetchTable('Locations')->updateAll(['name' => '<i>section'], ['id' => 1]);
        $this->fetchTable('ShoppingListIngredients')->updateAll(['qualifier' => '"><i>qualifier'], ['id' => 4]);

        $this->get('/shopping-lists');
        $this->assertEscaped(['ingredient', 'unit', 'qualifier']);

        $this->get('/shopping-lists/select/1');
        $this->assertEscaped(['ingredient', 'unit', 'section']);

        $this->post('/shopping-lists/instore/1', ['remove' => ['0-0-"><i>remove']]);
        $this->assertEscaped(['unit', 'store', 'remove']);

        $this->post('/shopping-lists/instore/1');
        $this->assertEscaped(['ingredient', 'unit', 'section', 'store']);
    }

    /**
     * @param array<string> $names Values stored or posted with `<i>` in front
     */
    private function assertEscaped(array $names): void
    {
        $this->assertResponseOk();
        foreach ($names as $name) {
            $this->assertResponseContains("&lt;i&gt;$name");
            $this->assertResponseNotContains("<i>$name");
        }
    }

    /**
     * A list with one ingredient in each of two sections, one without a section and one whose section was deleted.
     */
    private function prepareSections(): void
    {
        $this->insert('Units', ['id' => 1, 'name' => 'piece', 'abbreviation' => 'pc', 'system_type' => 0,
            'sort_order' => 1]);
        $this->insert('Locations', ['id' => 1, 'name' => 'Dairy']);
        $this->insert('Locations', ['id' => 2, 'name' => 'Produce']);
        $this->insert('ShoppingLists', ['id' => 1, 'user_id' => self::USER, 'name' => 'DEFAULT']);
        $ingredients = [1 => ['Candles', null], 2 => ['Batteries', 99], 3 => ['Basil', 2], 4 => ['Milk', 1]];
        foreach ($ingredients as $id => [$name, $locationId]) {
            $this->insert('Ingredients', ['id' => $id, 'user_id' => self::USER, 'name' => $name, 'unit_id' => 1,
                'location_id' => $locationId, 'solid' => true, 'system_type' => 'usa']);
            $this->insert('ShoppingListIngredients', ['id' => $id, 'shopping_list_id' => 1, 'ingredient_id' => $id,
                'unit_id' => 1, 'quantity' => 1, 'user_id' => self::USER]);
        }
    }

    /**
     * Name and section of each line, in the order shown.
     */
    private function shownItems(): array
    {
        $items = [];
        foreach ($this->viewVariable('list') as $lines) {
            foreach ($lines as $line) {
                $items[] = [$line->name, $line->locationName];
            }
        }

        return $items;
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
            'MealNames', 'Ingredients', 'Units', 'Locations', 'Stores', 'Users'];
        foreach ($tables as $table) {
            $this->fetchTable($table)->deleteAll([]);
        }
    }
}
