<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\Console\TestSuite\ConsoleIntegrationTestTrait;
use Cake\Core\Configure;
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
    use ConsoleIntegrationTestTrait;
    use IntegrationTestTrait;

    private const OWNER = 101;
    private const OTHER = 102;
    private const EDITOR = 103;
    private const ADMIN = 104;

    private const TABLES = [
        'Users', 'Recipes', 'Ingredients', 'IngredientMappings', 'Units', 'Courses', 'Sources', 'Tags',
        'Restaurants', 'Reviews', 'MealPlans', 'MealNames', 'ShoppingLists', 'ShoppingListIngredients', 'ShoppingListRecipes',
        'RelatedRecipes', 'Attachments', 'BaseTypes', 'PreparationMethods', 'Locations', 'Stores',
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
        $this->session(['AuthUserId' => $id]);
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

    public static function missingRecords(): array
    {
        return [
            ['/base-types/edit/999', 'Invalid base type'],
            ['/courses/edit/999', 'Invalid course'],
            ['/difficulties/edit/999', 'Invalid difficulty'],
            ['/ethnicities/edit/999', 'Invalid ethnicity'],
            ['/ingredients/edit/999', 'Invalid ingredient'],
            ['/locations/edit/999', 'Invalid location'],
            ['/preparation-methods/edit/999', 'Invalid preparation method'],
            ['/preparation-times/edit/999', 'Invalid preparation time'],
            ['/price-ranges/edit/999', 'Invalid price range'],
            ['/sources/edit/999', 'Invalid source'],
            ['/stores/edit/999', 'Invalid store'],
            ['/tags/edit/999', 'Invalid tag'],
            ['/units/edit/999', 'Invalid unit'],
        ];
    }

    #[DataProvider('missingRecords')]
    public function testMissingRecordIsNotFound(string $url, string $message): void
    {
        // Show the page that users get, not the developer error page
        Configure::write('debug', false);
        $this->loginAs(self::ADMIN);
        $this->get($url);
        $this->assertResponseCode(404);
        $this->assertResponseContains("<h2>$message</h2>");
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

        $this->post('/recipes/remove-ingredient-mapping/2/1');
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
        $this->post('/shopping-lists/add-recipe/0/1/2');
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

    private function login(string $username, string $password, string $url = '/users/login'): void
    {
        $this->post($url, ['username' => $username, 'password' => $password]);
        // Carry the login over to the next request, as a browser does
        $this->session(['AuthUserId' => $_SESSION['AuthUserId'] ?? null]);
    }

    private function currentUserId(): ?int
    {
        return $this->_session['AuthUserId'];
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

    public function testLoginWorksInSubfolderInstall(): void
    {
        $users = $this->fetchTable('Users');
        $user = $users->get(self::OWNER);
        $user->password = 'secret';
        $users->saveOrFail($user);

        // Request URLs below get this prefix from the test framework
        Configure::write('App.base', '/cookbook');
        $this->get('/meal-plans');
        $this->assertRedirectContains('/cookbook/users/login?redirect=');
        $this->assertStringNotContainsString('/cookbook/cookbook', $this->_response->getHeaderLine('Location'));

        $this->login('user' . self::OWNER, 'wrong');
        $this->assertNull($this->currentUserId());

        $this->login('user' . self::OWNER, 'secret', '/users/login?redirect=%2Fmeal-plans');
        $this->assertRedirectContains('/cookbook/meal-plans');
        $this->assertStringNotContainsString('/cookbook/cookbook', $this->_response->getHeaderLine('Location'));
        $this->assertSame(self::OWNER, $this->currentUserId());

        $this->get('/meal-plans');
        $this->assertResponseOk();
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
        $this->session(['AuthUserId' => null]);
        $this->login('changed', 'fresh');
        $this->assertSame(self::OWNER, $this->currentUserId());

        $this->fetchTable('Users')->updateAll(
            ['reset_token' => 'abc', 'reset_time' => date('Y-m-d H:i:s')],
            ['id' => self::OTHER],
        );
        $this->session(['AuthUserId' => null]);
        $this->post('/users/reset-link/abc', ['password1' => 'again', 'password2' => 'again']);
        $this->login('user102', 'again');
        $this->assertSame(self::OTHER, $this->currentUserId());
    }

    /**
     * Gives the private recipe (2, "Stew") everything needed to turn up on each page.
     */
    private function preparePrivateRecipe(): void
    {
        $this->insert('BaseTypes', ['id' => 1, 'name' => 'Beef']);
        $this->insert('PreparationMethods', ['id' => 1, 'name' => 'Slow cooker']);
        $this->fetchTable('Recipes')->updateAll(
            ['course_id' => 1, 'base_type_id' => 1, 'preparation_method_id' => 1, 'directions' => 'Secret steps'],
            ['id' => 2],
        );
        $this->insert('IngredientMappings', ['id' => 2, 'recipe_id' => 2, 'ingredient_id' => 1, 'quantity' => 40,
            'unit_id' => 1, 'optional' => false, 'sort_order' => 0, 'qualifier' => 'hidden', 'note' => '']);
        $this->insert('RelatedRecipes', ['id' => 1, 'parent_id' => 1, 'recipe_id' => 2, 'required' => true, 'sort_order' => 0]);
    }

    public static function recipeLists(): array
    {
        return array_map(fn($url) => [$url], [
            '/recipes', '/recipes/find-by-base/1', '/recipes/find-by-course/1', '/recipes/find-by-prep-method/1',
            '/recipes/search?term=ste', '/recipes/search', '/recipes/auto-complete-search?term=ste', '/recipes/view/1',
        ]);
    }

    #[DataProvider('recipeLists')]
    public function testPrivateRecipeOnlyListedForOwnerAndEditors(string $url): void
    {
        $this->preparePrivateRecipe();
        foreach ([null, self::OWNER] as $user) {
            $this->session(['AuthUserId' => $user]);
            $this->get($url);
            $this->assertResponseOk();
            $this->assertResponseNotContains('Stew');
            $this->assertResponseNotContains('Secret steps');
        }
        foreach ([self::OTHER, self::EDITOR, self::ADMIN] as $user) {
            $this->loginAs($user);
            $this->get($url);
            $this->assertResponseOk();
            $this->assertResponseContains('Stew');
        }
    }

    public function testFindByIngredientHidesPrivateRecipe(): void
    {
        $this->preparePrivateRecipe();
        $this->loginAs(self::OWNER);
        $this->post('/recipes/contains', ['data' => [1]]);
        $this->assertResponseContains('Soup');
        $this->assertResponseNotContains('Stew');
        $this->loginAs(self::OTHER);
        $this->post('/recipes/contains', ['data' => [1]]);
        $this->assertResponseContains('Stew');
    }

    public function testSidebarCountsHidePrivateRecipe(): void
    {
        $this->preparePrivateRecipe();
        $this->get('/recipe-link-box');
        $this->assertResponseOk();
        $this->assertResponseNotContains('(1)');
        $this->loginAs(self::OTHER);
        $this->get('/recipe-link-box');
        $this->assertResponseContains('(1)');
    }

    public function testReviewsOfPrivateRecipeAreHidden(): void
    {
        // The developer error page prints call arguments, the recipe included
        Configure::write('debug', false);
        $this->insert('Reviews', ['id' => 2, 'user_id' => self::OWNER, 'recipe_id' => 2, 'comments' => 'yum', 'rating' => 5]);
        $this->loginAs(self::OWNER);
        foreach (['/reviews/index/2', '/reviews/view/2', '/reviews/edit/2'] as $url) {
            $this->get($url);
            $this->assertResponseCode(403);
            $this->assertResponseNotContains('Stew');
        }
        $this->loginAs(self::OTHER);
        $this->get('/reviews/edit/2');
        $this->assertResponseOk();
    }

    public function testCannotAddPrivateRecipe(): void
    {
        $this->loginAs(self::OWNER);
        $this->post('/shopping-lists/add-recipe/0/2/2');
        $this->assertResponseCode(403);
        $this->post('/shopping-lists/add-recipe/0/999/2');
        $this->assertResponseCode(404);
        $this->post('/shopping-lists', ['id' => 1, 'name' => 'DEFAULT', 'shopping_list_recipes' => [
            ['recipe_id' => 2, 'servings' => 2],
        ]]);
        $this->assertResponseCode(403);
        $this->assertSame(0, $this->fetchTable('ShoppingListRecipes')->find()->count());

        $meal = ['mealday' => '2030-02-01', 'meal_name_id' => 1, 'recipe_id' => 2, 'servings' => 2, 'days' => 1];
        $this->post('/meal-plans/edit/undefined/2030-02-01', $meal);
        $this->assertResponseCode(403);
        $this->post('/meal-plans/edit/1/2030-01-01', $meal);
        $this->assertResponseCode(403);
        $this->assertFalse($this->fetchTable('MealPlans')->exists(['recipe_id' => 2]));

        $this->post('/recipes/edit/1', ['name' => 'Soup', 'private' => '0', 'related_recipes' => [
            ['recipe_id' => 2, 'required' => 1, 'sort_order' => 0],
        ]]);
        $this->assertResponseCode(403);
        $this->assertSame(0, $this->fetchTable('RelatedRecipes')->find()->count());
    }

    public function testRecipeThatBecamePrivateIsAPlaceholderInShoppingList(): void
    {
        $this->preparePrivateRecipe();
        $this->insert('ShoppingListRecipes', ['id' => 1, 'shopping_list_id' => 1, 'recipe_id' => 2, 'servings' => 2,
            'user_id' => self::OWNER]);
        $this->insert('ShoppingListRecipes', ['id' => 2, 'shopping_list_id' => 1, 'recipe_id' => 1, 'servings' => 2,
            'user_id' => self::OWNER]);
        $this->loginAs(self::OWNER);
        $this->get('/shopping-lists');
        $this->assertResponseOk();
        $this->assertResponseContains('(private recipe)');
        $this->assertResponseContains('Soup');
        $this->assertResponseNotContains('Stew');

        // 1 of its own + 1 from Soup, without the 40 from Stew
        $this->get('/shopping-lists/select/1');
        $this->assertResponseOk();
        $this->assertSame(2.0, (float)$this->viewVariable('list')[0][0]->quantity);

        $this->post('/shopping-lists', ['id' => 1, 'name' => 'DEFAULT', 'shopping_list_recipes' => [
            ['id' => 1, 'recipe_id' => 2, 'servings' => 3],
        ]]);
        $this->assertRedirect();
        $this->assertSame(3, $this->row('ShoppingListRecipes')->servings);

        $this->post('/shopping-lists/delete-recipe/1/2');
        $this->assertRedirect();
        $this->assertFalse($this->fetchTable('ShoppingListRecipes')->exists(['id' => 1]));
    }

    public function testShoppingListKeepsIngredientsInDifferentUnits(): void
    {
        $this->insert('Units', ['id' => 2, 'name' => 'tablespoon', 'abbreviation' => 'T', 'system_type' => 0, 'sort_order' => 2]);
        $this->insert('Locations', ['id' => 1, 'name' => 'Spices']);
        $this->insert('Stores', ['id' => 1, 'name' => 'Corner shop', 'layout' => '1']);
        $this->insert('Ingredients', ['id' => 2, 'user_id' => self::OWNER, 'name' => 'Pepper', 'unit_id' => 1,
            'solid' => true, 'system_type' => 'usa']);
        $this->fetchTable('Ingredients')->updateAll(['location_id' => 1], ['id IN' => [1, 2]]);
        $mapping = ['recipe_id' => 1, 'optional' => false, 'qualifier' => '', 'note' => ''];
        $this->insert('IngredientMappings', $mapping + ['id' => 2, 'ingredient_id' => 1, 'quantity' => 3, 'unit_id' => 2,
            'sort_order' => 1]);
        $this->insert('IngredientMappings', $mapping + ['id' => 3, 'ingredient_id' => 2, 'quantity' => 5, 'unit_id' => 1,
            'sort_order' => 2]);
        $this->insert('ShoppingListRecipes', ['id' => 1, 'shopping_list_id' => 1, 'recipe_id' => 1, 'servings' => 2,
            'user_id' => self::OWNER]);
        $this->loginAs(self::OWNER);

        // Salt: 1 cup on the list, 1 cup and 3 tablespoons in Soup
        $this->get('/shopping-lists/select/1');
        $this->assertResponseOk();
        $lines = $keys = [];
        foreach ($this->viewVariable('list') as $i => $items) {
            foreach ($items as $j => $item) {
                $lines["$item->name $item->unitName"] = (float)$item->quantity;
                $keys["$item->name $item->unitName"] = "$i-$j";
            }
        }
        $this->assertEquals(['Salt cup' => 2.0, 'Salt tablespoon' => 3.0, 'Pepper cup' => 5.0], $lines);
        $this->assertSame(1, substr_count((string)$this->_response->getBody(), 'class="storeLocation"'));

        $this->post('/shopping-lists/instore/1', ['remove' => [$keys['Salt tablespoon']]]);
        $this->assertResponseOk();
        $this->assertResponseContains('<td>cup</td>');
        $this->assertResponseContains('Salt');
        $this->assertResponseNotContains('tablespoon');
        $this->assertSame(1, substr_count((string)$this->_response->getBody(), 'class="storeLocation"'));

        $this->post('/shopping-lists/instore/1');
        $this->assertResponseContains('<td>tablespoon</td>');
        $this->assertSame(1, substr_count((string)$this->_response->getBody(), 'class="storeLocation"'));
    }

    public function testRecipeThatBecamePrivateIsAPlaceholderInMealPlan(): void
    {
        $this->fetchTable('MealPlans')->updateAll(['recipe_id' => 2], ['id' => 1]);
        $this->loginAs(self::OWNER);
        foreach (['/meal-plans/index/01-01-2030', '/meal-plans/edit/1/2030-01-01'] as $url) {
            $this->get($url);
            $this->assertResponseOk();
            $this->assertResponseContains('(private recipe)');
            $this->assertResponseNotContains('Stew');
        }
        $this->post('/meal-plans/add-to-shopping-list/01-01-2030');
        $this->assertRedirect();
        $this->assertSame(0, $this->fetchTable('ShoppingListRecipes')->find()->count());

        $meal = ['mealday' => '2030-01-02', 'meal_name_id' => 1, 'recipe_id' => 2, 'servings' => 2, 'days' => 1];
        $this->post('/meal-plans/edit/1/2030-01-01', $meal);
        $this->assertResponseOk();
        $this->assertSame('2030-01-02', $this->row('MealPlans')->mealday->format('Y-m-d'));
        $this->post('/meal-plans/edit/1/2030-01-02', ['days' => 3] + $meal);
        $this->assertResponseCode(403);
        $this->post('/meal-plans/delete/1');
        $this->assertFalse($this->fetchTable('MealPlans')->exists(['id' => 1]));
    }

    public function testRecipeThatBecamePrivateIsAPlaceholderInRelatedRecipes(): void
    {
        $this->preparePrivateRecipe();
        $this->loginAs(self::OWNER);
        $this->get('/recipes/edit/1');
        $this->assertResponseOk();
        $this->assertResponseContains('(private recipe)');
        $this->assertResponseNotContains('Stew');
        $this->assertResponseNotContains('Secret steps');

        $this->post('/recipes/edit/1', ['name' => 'Soup 2', 'private' => '0', 'related_recipes' => [
            ['id' => 1, 'recipe_id' => 2, 'required' => 1, 'sort_order' => 0],
        ]]);
        $this->assertResponseOk();
        $this->assertSame('Soup 2', $this->row('Recipes')->name);
        $this->post('/recipes/remove-recipe-mapping/1/1');
        $this->assertResponseOk();
        $this->assertFalse($this->fetchTable('RelatedRecipes')->exists(['id' => 1]));
    }

    public function testDinnerReminderLeavesOutPrivateRecipe(): void
    {
        $this->fetchTable('Users')->updateAll(['dinner_reminders_enabled' => true], ['id' => self::OWNER]);
        $tomorrow = date('Y-m-d', strtotime('tomorrow'));
        $this->fetchTable('MealPlans')->updateAll(['mealday' => $tomorrow], ['id' => 1]);
        $this->insert('MealPlans', ['id' => 2, 'user_id' => self::OWNER, 'mealday' => $tomorrow, 'meal_name_id' => 1,
            'recipe_id' => 2, 'servings' => 2]);
        $this->exec('send_dinner_reminders --dry-run');
        $this->assertExitSuccess();
        $this->assertOutputContains('Soup');
        $this->assertOutputNotContains('Stew');
    }

    public static function changes(): array
    {
        return array_map(fn($row) => [$row[0], $row[1], $row[2]], [
            ['/recipes/remove-ingredient-mapping/1/1', 'IngredientMappings', -1],
            ['/recipes/remove-recipe-mapping/1/1', 'RelatedRecipes', -1],
            ['/recipes/delete-attachment/1/1', 'Attachments', -1],
            ['/shopping-lists/add-recipe/1/1/2', 'ShoppingListRecipes', 1],
            ['/shopping-lists/add-ingredient/1/1', 'ShoppingListIngredients', 1],
            ['/shopping-lists/delete-recipe/1/1', 'ShoppingListRecipes', -1],
            ['/shopping-lists/delete-ingredient/1/1', 'ShoppingListIngredients', -1],
            ['/shopping-lists/clear', 'ShoppingListIngredients', -1],
            ['/meal-plans/add-to-shopping-list/01-01-2030', 'ShoppingListRecipes', 1],
        ]);
    }

    #[DataProvider('changes')]
    public function testChangesNeedPostAndToken(string $url, string $table, int $difference): void
    {
        $this->preparePrivateRecipe();
        $this->insert('Attachments', ['id' => 1, 'recipe_id' => 1, 'name' => 'Photo', 'attachment' => 'none.jpg']);
        $this->insert('ShoppingListRecipes', ['id' => 1, 'shopping_list_id' => 1, 'recipe_id' => 1, 'servings' => 2,
            'user_id' => self::OWNER]);
        $count = fn() => $this->fetchTable($table)->find()->count();
        $before = $count();
        $this->loginAs(self::OWNER);

        $this->get($url);
        $this->assertResponseCode(405);
        $this->assertSame($before, $count());

        $this->_csrfToken = false;
        $this->post($url);
        $this->assertResponseCode(403);
        $this->assertSame($before, $count());

        $this->enableCsrfToken();
        $this->post($url);
        $this->assertLessThan(400, $this->_response->getStatusCode());
        $this->assertSame($before + $difference, $count());
    }

    public function testRoleChangeAppliesToOpenSessions(): void
    {
        $users = $this->fetchTable('Users');
        $this->loginAs(self::ADMIN);
        $this->get('/users');
        $this->assertResponseOk();
        $users->updateAll(['access_level' => 30], ['id' => self::ADMIN]);
        $this->get('/users');
        $this->assertResponseCode(403);
        $this->get('/recipes/view/2');
        $this->assertResponseCode(403);

        $users->deleteAll(['id' => self::ADMIN]);
        $this->get('/meal-plans');
        $this->assertRedirectContains('/users/login');
    }

    public function testSessionFromOlderVersionMeansLoginNotError(): void
    {
        $this->session(['Auth' => $this->row('Users', self::ADMIN)]);
        $this->get('/users');
        $this->assertRedirectContains('/users/login');
    }

    public static function pagesWithUserText(): array
    {
        return [
            'recipe' => ['/recipes/view/1', ['source', 'description', 'ingredient', 'qualifier', 'note', 'unit',
                'caption']],
            'servings in the URL' => ['/recipes/view/1/2%22%3E%3Ci%3Eservings', ['servings']],
            'recipe form' => ['/recipes/edit/1', ['ingredient', 'qualifier', 'related', 'caption']],
            'recipes' => ['/recipes', ['user']],
            'reviews' => ['/reviews/index/1', ['user']],
            'review form' => ['/reviews/edit/3', ['related']],
            'restaurants' => ['/restaurants', ['restaurant', 'website', 'hours', 'comments', 'user']],
            'store form' => ['/stores/edit/1', ['store'], self::ADMIN],
        ];
    }

    /**
     * @param array<string> $names Values stored with `><i>` in front
     */
    #[DataProvider('pagesWithUserText')]
    public function testUserTextIsEscaped(string $url, array $names, int $user = self::OWNER): void
    {
        $evil = fn(string $name): string => "\"'><i>$name";
        $this->insert('Stores', ['id' => 1, 'name' => $evil('store'), 'layout' => '1']);
        $this->insert('Recipes', ['id' => 3, 'user_id' => self::OWNER, 'name' => $evil('related'), 'private' => false,
            'serving_size' => 2, 'system_type' => 'usa']);
        $this->insert('RelatedRecipes', ['id' => 1, 'parent_id' => 1, 'recipe_id' => 3, 'required' => true,
            'sort_order' => 0]);
        foreach ([1, 2] as $id) {
            $this->insert('Attachments', ['id' => $id, 'recipe_id' => 1, 'name' => $evil('caption'),
                'attachment' => "$id.jpg"]);
        }
        $changes = [
            'Users' => ['name' => $evil('user')],
            'Units' => ['abbreviation' => '><i>unit'], // the column holds 8 characters
            'Ingredients' => ['name' => $evil('ingredient')],
            'IngredientMappings' => ['qualifier' => $evil('qualifier'), 'note' => $evil('note')],
            'Sources' => ['name' => $evil('source'), 'description' => $evil('description')],
            'Restaurants' => ['name' => $evil('restaurant'), 'website' => $evil('website'),
                'hours' => $evil('hours'), 'comments' => $evil('comments')],
        ];
        foreach ($changes as $table => $values) {
            $this->fetchTable($table)->updateAll($values, ['id' => $table === 'Users' ? self::OWNER : 1]);
        }
        $this->fetchTable('Recipes')->updateAll(['source_id' => 1], ['id' => 1]);

        $this->loginAs($user);
        $this->get($url);
        $this->assertResponseOk();
        foreach ($names as $name) {
            $this->assertResponseContains("&gt;&lt;i&gt;$name");
            $this->assertResponseNotContains("<i>$name");
        }
    }

    public function testRestaurantWebsiteCannotRunScript(): void
    {
        $websites = ['javascript:alert(1)' => 'http://javascript:alert(1)', 'www.example.com' => 'http://www.example.com',
            'https://example.com' => 'https://example.com'];
        $this->loginAs(self::OWNER);
        foreach ($websites as $website => $href) {
            $this->fetchTable('Restaurants')->updateAll(['website' => $website], ['id' => 1]);
            $this->get('/restaurants');
            $this->assertResponseContains("<a href=\"$href\"");
        }
    }

    public function testMealPlanDatesAreEscaped(): void
    {
        $this->loginAs(self::OWNER);
        // The week view ignores what follows a fourth dash, but keeps it in the date it prints
        foreach (['/meal-plans/index/01-01-2030-%27%3Ci%3E', '/meal-plans/edit/1/2030-01-01%27%3Ci%3E'] as $url) {
            $this->get($url);
            $this->assertResponseOk();
            $this->assertResponseContains("'\\u003Ci\\u003E");
            $this->assertResponseNotContains("'<i>");
        }
    }
}
