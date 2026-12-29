<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\ORM\Entity;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;

/**
 * Checks who may do what, through real requests.
 */
class AuthorizationTest extends TestCase
{
    use IntegrationTestTrait;

    private const OWNER = 101;
    private const OTHER = 102;
    private const EDITOR = 103;
    private const ADMIN = 104;

    private const TABLES = [
        'Users', 'Recipes', 'Ingredients', 'IngredientMappings', 'Units', 'Courses', 'Sources', 'Tags',
        'Restaurants', 'Reviews', 'MealPlans', 'MealNames', 'ShoppingLists', 'ShoppingListIngredients', 'ShoppingListRecipes',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->enableCsrfToken();
        $this->clear();

        $levels = [self::OWNER => 30, self::OTHER => 30, self::EDITOR => 60, self::ADMIN => 90];
        foreach ($levels as $id => $level) {
            $this->insert('Users', [
                'id' => $id, 'username' => "user$id", 'password' => 'x', 'name' => "User $id",
                'access_level' => $level, 'language' => 'eng', 'country' => 'us', 'email' => "u$id@example.com",
                'locked' => false, 'meal_plan_start_day' => 0, 'dinner_reminders_enabled' => false,
            ]);
        }
        $owned = ['id' => 1, 'user_id' => self::OWNER];
        $this->insert('Units', ['id' => 1, 'name' => 'cup', 'abbreviation' => 'c', 'system_type' => 0, 'sort_order' => 1]);
        $this->insert('Courses', ['id' => 1, 'name' => 'Lunch']);
        $this->insert('MealNames', ['id' => 1, 'name' => 'Dinner']);
        $this->insert('Recipes', $owned + ['name' => 'Soup', 'private' => false, 'serving_size' => 2, 'system_type' => 'usa']);
        $this->insert('Recipes', ['id' => 2, 'user_id' => self::OTHER, 'name' => 'Stew', 'private' => true,
            'serving_size' => 2, 'system_type' => 'usa']);
        $this->insert('Ingredients', $owned + ['name' => 'Salt', 'unit_id' => 1, 'solid' => true, 'system_type' => 'usa']);
        $this->insert('IngredientMappings', ['id' => 1, 'recipe_id' => 1, 'ingredient_id' => 1, 'quantity' => 1,
            'unit_id' => 1, 'optional' => false, 'sort_order' => 0, 'qualifier' => '', 'note' => '']);
        $this->insert('Sources', $owned + ['name' => 'Grandma']);
        $this->insert('Tags', $owned + ['name' => 'quick']);
        $this->insert('Restaurants', $owned + ['name' => 'Diner', 'delivery' => false, 'carry_out' => false,
            'dine_in' => true, 'credit' => true]);
        $this->insert('Reviews', $owned + ['recipe_id' => 1, 'comments' => 'ok', 'rating' => 4]);
        $this->insert('MealPlans', $owned + ['mealday' => '2030-01-01', 'meal_name_id' => 1, 'recipe_id' => 1, 'servings' => 2]);
        $this->insert('ShoppingLists', $owned + ['name' => 'DEFAULT']);
        $this->insert('ShoppingLists', ['id' => 2, 'user_id' => self::OTHER, 'name' => 'DEFAULT']);
        $this->insert('ShoppingListIngredients', $owned + ['shopping_list_id' => 1, 'ingredient_id' => 1,
            'unit_id' => 1, 'quantity' => 1, 'qualifier' => '']);
    }

    protected function tearDown(): void
    {
        $this->clear();
        parent::tearDown();
    }

    private function clear(): void
    {
        foreach (self::TABLES as $table) {
            $connection = $this->fetchTable($table)->getConnection()->configName();
            if ($connection !== 'test') {
                throw new RuntimeException("Refusing to delete from the `$connection` database.");
            }
            $this->fetchTable($table)->deleteAll('1 = 1');
        }
    }

    private function insert(string $table, array $row): void
    {
        $this->fetchTable($table)->insertQuery()->insert(array_keys($row))->values($row)->execute();
    }

    private function loginAs(int $id): void
    {
        $this->session(['Auth' => $this->fetchTable('Users')->get($id)]);
    }

    private function row(string $table, int $id = 1): Entity
    {
        return $this->fetchTable($table)->get($id);
    }

    public static function ownedRecords(): array
    {
        return [
            'recipe' => ['Recipes', '/recipes/delete/1'],
            'ingredient' => ['Ingredients', '/ingredients/delete/1'],
            'tag' => ['Tags', '/tags/delete/1'],
            'source' => ['Sources', '/sources/delete/1'],
            'restaurant' => ['Restaurants', '/restaurants/delete/1'],
            'review' => ['Reviews', '/reviews/delete/1/1'],
            'meal' => ['MealPlans', '/meal-plans/delete/1'],
        ];
    }

    #[DataProvider('ownedRecords')]
    public function testOnlyOwnerDeletes(string $table, string $url): void
    {
        $this->loginAs(self::OTHER);
        $this->post($url);
        $this->assertResponseCode(403);
        $this->assertHeader('X-Access-Denied', '1');
        $this->assertTrue($this->fetchTable($table)->exists(['id' => 1]));

        $this->loginAs(self::OWNER);
        $this->post($url);
        $this->assertRedirect();
        $this->assertFalse($this->fetchTable($table)->exists(['id' => 1]));
    }

    public static function deniedPages(): array
    {
        return array_map(fn($url) => [$url], [
            '/recipes/edit/1', '/recipes/view-nothing/../edit/1', '/ingredients/edit/1', '/tags/edit/1',
            '/sources/edit/1', '/restaurants/edit/1', '/reviews/edit/1/1', '/meal-plans/edit/1/2030-01-01',
            '/shopping-lists/index/1', '/shopping-lists/select/1',
            '/recipes/remove-ingredient-mapping/1/1', '/Recipes/RemoveIngredientMapping/1/1',
            '/users', '/users/index', '/users/edit/101', '/users/edit', '/users/add',
            '/courses', '/courses/edit/1', '/base_types', '/baseTypes', '/base-types/edit', '/stores', '/units/edit/1',
        ]);
    }

    #[DataProvider('deniedPages')]
    public function testAuthorIsDenied(string $url): void
    {
        $this->loginAs(self::OTHER);
        $this->get($url);
        $this->assertGreaterThanOrEqual(400, $this->_response->getStatusCode());
        $this->assertLessThan(500, $this->_response->getStatusCode());
        $this->assertSame(1, $this->fetchTable('IngredientMappings')->find()->count());
    }

    public static function odd(): array
    {
        return [['/recipes/eDIT/1'], ['/recipes/Edit/1'], ['/COURSES/edit/1'], ['/Courses/EDIT/1'], ['/recipes/is-authorized/1']];
    }

    #[DataProvider('odd')]
    public function testUrlSpellingDoesNotBypass(string $url): void
    {
        $this->loginAs(self::OTHER);
        $this->get($url);
        $this->assertGreaterThanOrEqual(400, $this->_response->getStatusCode());
    }

    public static function allowedPages(): array
    {
        return [
            [self::OWNER, '/recipes'], [self::OWNER, '/recipes/view/1'], [self::OWNER, '/recipes/edit/1'],
            [self::OWNER, '/recipes/edit'], [self::OWNER, '/ingredients'], [self::OWNER, '/ingredients/edit/1'],
            [self::OWNER, '/tags/edit/1'], [self::OWNER, '/sources'], [self::OWNER, '/restaurants'],
            [self::OWNER, '/reviews/edit/1'], [self::OWNER, '/meal-plans'], [self::OWNER, '/shopping-lists'],
            [self::OWNER, '/meal-plans/edit/undefined/2030-01-01'], [self::OWNER, '/shopping-lists/index/1'],
            [self::OWNER, '/users/edit/101'], [self::OTHER, '/recipes/view/1'], [self::EDITOR, '/recipes/edit/1'],
            [self::EDITOR, '/recipes/view/2'], [self::ADMIN, '/users'], [self::ADMIN, '/users/edit/101'],
            [self::ADMIN, '/users/add'], [self::ADMIN, '/courses/edit/1'], [self::ADMIN, '/stores'],
        ];
    }

    #[DataProvider('allowedPages')]
    public function testAllowed(int $user, string $url): void
    {
        $this->loginAs($user);
        $this->get($url);
        $this->assertResponseOk();
    }

    public function testVisitors(): void
    {
        $this->get('/recipes/view/1');
        $this->assertResponseOk();
        $this->get('/recipes/view/2');
        $this->assertResponseCode(403);
        $this->get('/recipes/edit/1');
        $this->assertRedirectContains('/users/login');
        $this->get('/users/login');
        $this->assertResponseOk();
    }

    public function testPrivateRecipeIsHiddenFromOtherAuthors(): void
    {
        $this->loginAs(self::OWNER);
        $this->get('/recipes/view/2');
        $this->assertResponseCode(403);
        $this->loginAs(self::OTHER);
        $this->get('/recipes/view/2');
        $this->assertResponseOk();
    }

    public function testEditorsMayNotTouchMealPlansOrLookups(): void
    {
        $this->loginAs(self::EDITOR);
        $this->get('/meal-plans/edit/1/2030-01-01');
        $this->assertResponseCode(403);
        $this->get('/courses/edit/1');
        $this->assertResponseCode(403);
    }

    private function profile(array $extra = []): array
    {
        return $extra + ['username' => 'changed', 'name' => 'Changed', 'email' => 'u101@example.com',
            'password1' => '', 'password2' => '', 'language' => 'eng', 'country' => 'us'];
    }

    public function testAuthorCannotRaiseOwnAccessLevel(): void
    {
        $this->loginAs(self::OWNER);
        $this->post('/users/edit/101', $this->profile(['access_level' => 90]));
        $this->assertRedirectContains('/users/edit/101');
        $this->assertSame('Changed', $this->row('Users', self::OWNER)->name);
        $this->assertSame(30, $this->row('Users', self::OWNER)->access_level);
    }

    public function testAdminChangesAccessLevel(): void
    {
        $this->loginAs(self::ADMIN);
        $this->post('/users/edit/101', $this->profile(['access_level' => 60]));
        $this->assertSame(60, $this->row('Users', self::OWNER)->access_level);
    }

    public function testNewAccountsAreAuthors(): void
    {
        $this->loginAs(self::ADMIN);
        $this->post('/users/add', $this->profile(['username' => 'newbie', 'email' => 'new@example.com',
            'password1' => 'pw', 'password2' => 'pw', 'access_level' => 90]));
        $user = $this->fetchTable('Users')->findByUsername('newbie')->firstOrFail();
        $this->assertSame(30, $user->access_level);
    }

    public function testNestedUserDataIsIgnored(): void
    {
        $this->loginAs(self::OWNER);
        $evil = ['user' => ['id' => self::OWNER, 'access_level' => 90, 'name' => 'Hacked']];
        $this->post('/recipes/edit/1', $evil + ['name' => 'Soup 2', 'private' => '0']);
        $this->assertSame('Soup 2', $this->row('Recipes')->name);
        $this->post('/tags/edit', $evil + ['name' => 'new tag']);
        $this->assertTrue($this->fetchTable('Tags')->exists(['name' => 'new tag', 'user_id' => self::OWNER]));
        $this->assertSame(30, $this->row('Users', self::OWNER)->access_level);
        $this->assertSame(4, $this->fetchTable('Users')->find()->count());
    }

    public function testEditorSaveKeepsOwner(): void
    {
        $this->loginAs(self::EDITOR);
        $this->post('/recipes/edit/1', ['name' => 'Fixed', 'private' => '0', 'user_id' => self::EDITOR, 'tags_list' => 'quick']);
        $this->assertSame('Fixed', $this->row('Recipes')->name);
        $this->assertSame(self::OWNER, $this->row('Recipes')->user_id);
    }

    public function testRecipeSaveKeepsOwnRowsAndCreatesNew(): void
    {
        $this->loginAs(self::OWNER);
        $this->post('/recipes/edit/1', ['name' => 'Soup', 'private' => '0', 'tags_list' => 'quick, fresh',
            'ingredient_mappings' => [
                ['id' => '1', 'ingredient_id' => 1, 'quantity' => 5, 'unit_id' => 1, 'sort_order' => 0, 'optional' => 0],
                ['id' => '', 'ingredient_id' => 1, 'quantity' => 7, 'unit_id' => 1, 'sort_order' => 1, 'optional' => 0],
            ]]);
        $this->assertResponseOk();
        $this->assertEquals(5, $this->row('IngredientMappings')->quantity);
        $this->assertSame(2, $this->fetchTable('IngredientMappings')->find()->where(['recipe_id' => 1])->count());
        $this->assertTrue($this->fetchTable('Tags')->exists(['name' => 'fresh', 'user_id' => self::OWNER]));
    }

    public function testCannotTakeRowsFromAnotherRecipe(): void
    {
        $this->loginAs(self::OTHER);
        $this->post('/recipes/edit/2', ['name' => 'Stew', 'private' => '1', 'ingredient_mappings' => [
            ['id' => '1', 'ingredient_id' => 1, 'quantity' => 9, 'unit_id' => 1, 'sort_order' => 0, 'optional' => 0],
        ]]);
        $this->assertSame(1, $this->row('IngredientMappings')->recipe_id);
        $this->assertEquals(1, $this->row('IngredientMappings')->quantity);

        $this->get('/recipes/remove-ingredient-mapping/2/1');
        $this->assertResponseCode(404);
        $this->assertTrue($this->fetchTable('IngredientMappings')->exists(['id' => 1]));
    }

    public function testShoppingListFormCannotTouchAnotherUsersList(): void
    {
        $this->loginAs(self::OTHER);
        $this->post('/shopping-lists', ['id' => 1, 'name' => 'Stolen']);
        $this->assertResponseCode(403);
        $this->assertSame(self::OWNER, $this->row('ShoppingLists')->user_id);

        $this->post('/shopping-lists', ['id' => 2, 'name' => 'DEFAULT', 'shopping_list_ingredients' => [
            ['id' => 1, 'ingredient_id' => 1, 'unit_id' => 1, 'quantity' => 9],
        ]]);
        $this->assertSame(1, $this->row('ShoppingListIngredients')->shopping_list_id);
        $this->assertEquals(1, $this->row('ShoppingListIngredients')->quantity);
    }

    public function testOwnShoppingListAndMealPlanStillWork(): void
    {
        $this->loginAs(self::OWNER);
        $this->get('/shopping-lists/add-recipe/0/1/2');
        $this->assertRedirect();
        $this->assertTrue($this->fetchTable('ShoppingListRecipes')->exists(['recipe_id' => 1, 'user_id' => self::OWNER]));

        $this->post('/shopping-lists', ['id' => 1, 'name' => 'DEFAULT', 'shopping_list_ingredients' => [
            ['id' => 1, 'ingredient_id' => 1, 'unit_id' => 1, 'quantity' => 3],
        ]]);
        $this->assertRedirect();
        $this->assertEquals(3, $this->row('ShoppingListIngredients')->quantity);

        $this->post('/meal-plans/edit/undefined/2030-02-01', ['mealday' => '2030-02-01', 'meal_name_id' => 1,
            'recipe_id' => 1, 'servings' => 2, 'days' => 2]);
        $this->assertSame(3, $this->fetchTable('MealPlans')->find()->where(['user_id' => self::OWNER])->count());
    }

    private function login(string $username, string $password): void
    {
        $this->post('/users/login', ['username' => $username, 'password' => $password]);
        // Carry the login over to the next request, as a browser does
        $this->session(['Auth' => $_SESSION['Auth'] ?? null]);
    }

    private function currentUserId(): ?int
    {
        return $this->_session['Auth']?->get('id');
    }

    public function testNewAuthorLogsInAndCannotEditAnothersRecipe(): void
    {
        $this->loginAs(self::ADMIN);
        $this->post('/users/add', $this->profile(['username' => 'tester', 'email' => 'tester@example.com',
            'password1' => 'secret', 'password2' => 'secret']));
        $id = $this->fetchTable('Users')->findByUsername('tester')->firstOrFail()->id;

        // The admin never logged out
        $this->login('tester', 'secret');
        $this->assertRedirect();
        $this->assertSame($id, $this->currentUserId());

        $this->get('/recipes/edit/1');
        $this->assertResponseCode(403);
        $this->post('/recipes/edit/1', ['name' => 'Hijacked', 'private' => '0']);
        $this->assertResponseCode(403);
        $this->assertSame('Soup', $this->row('Recipes')->name);
    }

    public function testWrongPasswordIsRejectedWhileLoggedIn(): void
    {
        $this->loginAs(self::ADMIN);
        $this->post('/users/login', ['username' => 'user101', 'password' => 'wrong']);
        $this->assertResponseOk();
        $this->assertResponseContains('Invalid username or password');
    }

    public function testExpiredResetLinkIsRefused(): void
    {
        $this->fetchTable('Users')->updateAll(
            ['reset_token' => 'old', 'reset_time' => date('Y-m-d H:i:s', time() - 90000)],
            ['id' => self::OTHER],
        );
        $this->post('/users/reset-link/old', ['password1' => 'again', 'password2' => 'again']);
        $this->assertRedirectContains('/users/reset');
        $this->assertSame('x', $this->row('Users', self::OTHER)->password);
    }

    public function testChangedAndResetPasswordsWork(): void
    {
        $this->loginAs(self::OWNER);
        $this->post('/users/edit/101', $this->profile(['password1' => 'fresh', 'password2' => 'fresh']));
        $this->session(['Auth' => null]);
        $this->login('changed', 'fresh');
        $this->assertSame(self::OWNER, $this->currentUserId());

        $this->fetchTable('Users')->updateAll(
            ['reset_token' => 'abc', 'reset_time' => date('Y-m-d H:i:s')],
            ['id' => self::OTHER],
        );
        $this->session(['Auth' => null]);
        $this->post('/users/reset-link/abc', ['password1' => 'again', 'password2' => 'again']);
        $this->login('user102', 'again');
        $this->assertSame(self::OTHER, $this->currentUserId());
    }
}
