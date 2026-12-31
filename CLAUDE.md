# PHPRecipebook

Multi-user cookbook and meal planning web app: recipes, meal planner, shopping lists, restaurants.
CakePHP 5.4, PHP 8.4.1+, MySQL (PostgreSQL also supported through Docker). Server-rendered PHP
templates with Bootstrap 5 and vanilla JS. No JS build step: front-end libraries load from CDNs.

## Commands
- `composer install`: install dependencies. Production uses `composer install --no-dev`
- `composer audit --locked`: check for known vulnerabilities. `composer.json` pins `config.platform.php`
  to the minimum PHP version, so updates made on a newer PHP still install on the server
- `bin/cake server`: dev server on http://localhost:8765 (Apache is the usual setup)
- `bin/cake migrations migrate` / `bin/cake migrations status`: database schema
- `bin/cake seeds run`: starter data. Seeds only fill empty tables (`src/Seed/StarterDataSeed.php`), so
  running it again is safe, but `--force` does not override that
- `bin/deploy.sh`: migrations plus starter data, for installs and upgrades. The Docker files also support
  `migrations seed`, the only seeding command in release 7.0
- `bin/cake bake migration <Name>`: new migration
- `bin/cake send_dinner_reminders --dry-run`: preview the nightly emails (without the flag it sends them)
- `bin/cake cache clear_all`: after schema or config changes
- `vendor/bin/phpcs --standard=CakePHP <files>`: lint the files you changed
- Docker: see `docker/README.md`

Known tooling problems:
- `composer cs-check` reports about 2,000 existing violations. Lint only the files you changed; do not
  mass-fix.
- `composer stan` needs phpstan, which is not installed.
- `AuthorizationTest` covers permissions and login, `MealPlansControllerTest` saving a meal,
  `ShoppingListsControllerTest` creating the default shopping list. There is little coverage of other app features.
- **Tests delete data.** `tests/bootstrap.php` refuses to run unless the app's connection is aliased to
  `test`; never remove that check. Run them on SQLite, with a database file outside the project:
  `DATABASE_TEST_URL=sqlite:////tmp/recipebook_test.sqlite vendor/bin/phpunit`
  GitHub also uses `DEBUG=true` (error pages then print request data) and MySQL (which enforces column lengths).
- GitHub runs the tests on every pull request and on `master` (`.github/workflows/ci.yml`): PHP 8.4 and 8.5
  on SQLite, PHP 8.4 on MySQL, plus a `--no-dev` install. It does not check code style.
- Publishing a GitHub release runs `.github/workflows/release.yml`: it builds the `.tgz` (committed files plus
  `vendor`, without development packages), attaches it, then publishes the Docker image to ghcr.io. Never
  package a release from a working folder: `tmp/` and `config/` hold secrets.
- For a new release, update the version in `docker/Dockerfile`, `docker/compose.yml`,
  `docker/recipebook.env.example` and `docker/README.md` first.

## Configuration
- `config/.env` (git-ignored, template `config/.env.example`) is loaded by `config/bootstrap.php`
  when `APP_NAME` is not already set. `config/app_local.php` (git-ignored) overrides `config/app.php`.
  Both hold secrets: do not print or commit them.
- App flags: `ALLOW_PUBLIC_ACCOUNT_CREATION`, `PRIVATE_COLLECTION` (login needed to browse recipes).
- `config/bootstrap.php` also defines `AuthRoles` (author 30, editor 60, admin 90), `Languages` and
  `MeasurementSystems`.
- The root `.htaccess` redirects to HTTPS, except on `localhost`, `127.0.0.1` and `[::1]`.
- `tmp/`, `logs/` and `webroot/files/` (recipe images) must be writable by the web server.

## Architecture
Standard CakePHP layout: `src/Controller`, `src/Model/{Table,Entity}`, `templates/<Controller>`.
Routes are the `/{controller}/{action}/*` fallbacks; `/` is `Recipes::index`.

- `src/Application.php`: middleware and session/form login (Authentication plugin)
- `src/Controller/AppController.php`: sets `isAdmin`, `isEditor`, `loggedIn`, `loggedInuserId` for
  controllers and views; switches to the `ajax` layout for AJAX requests
- `src/View/AppView.php`: Bootstrap form and paginator templates; `Fraction` and `Markdown` helpers
- `src/Mailer/`: `UserMailer` (password reset, dinner reminder) over a PHPMailer transport
- `src/Command/SendDinnerRemindersCommand.php`: cron job for next-day dinner emails
- `config/Migrations`, `config/Seeds`: schema source of truth (`config/schema/*.sql` is legacy)

### Domain model
- **Recipe**: belongs to User, Source and the lookups Ethnicity, BaseType, Course, PreparationTime,
  PreparationMethod, Difficulty. Has many IngredientMappings, RelatedRecipes (via `parent_id`),
  Attachments, Reviews. Many-to-many Tags via `recipe_tags`.
- **IngredientMapping**: recipe + ingredient + unit + quantity, qualifier, optional, sort order.
- **Ingredient**: per user; its Location is the store section.
- **MealPlan**: user + date (`mealday`) + MealName + recipe + servings.
- **ShoppingList**: has ShoppingListRecipes and ShoppingListIngredients. The default list is named
  `__('DEFAULT')`.
- **Store**: `layout` is a comma-separated list of location ids giving the walking order.
- **Tags** are per user. **Restaurants** stand alone.

### Key flows
- **Recipe save**: `RecipesController::edit` handles both create and update, including nested
  ingredients, related recipes, attachments and `tags_list`. UI in `templates/Recipes/edit.php`.
- **Meal plan to shopping list**: `MealPlansController::addToShoppingList` adds the week's recipes to
  the default list, summing servings.
- **Shopping**: `index` -> `select` -> `instore`. `ShoppingListsTable::combineIngredients` scales by
  servings and merges; `LocationsTable` orders by section or store.
- **Images**: Upload plugin in `AttachmentsTable`, with a 40x40 `thumbnail-` copy.

### Front end (`webroot/js/app.js`, `webroot/css/theme.css`)
Pages load as HTML fragments into `#content`:
- Links with class `ajaxLink` load by AJAX. A `targetId` attribute naming a modal opens that modal.
- Forms in loaded content submit by AJAX unless they have `data-no-ajax`.
- Modals are declared in the `$modals` array in `templates/layout/default.php`; content goes in
  `<modalId>Content`.
- After a modal save, the controller passes `['params' => ['event' => 'saved.course']]` to Flash
  success. The flash element fires that DOM event; the index page listens, closes the modal and reloads.
- Wrap inline template scripts in `onAppReady(function() { ... })`.
- Existing helpers: `ajaxGet`, `ajaxPost` (sends the CSRF token), `showToast`, `initVanillaAutocomplete`,
  `createStarRating`, `fractionConvert`.

### Permissions
`AppController::startupProcess` calls `isAuthorized($user)` for every logged-in request and returns a 403
if it is false. The base method limits lookup tables to admins; controllers override it for ownership
rules (`ownsOrEdits`, `OwnedByUserTrait`). New actions that take a record id must be added there.
- An id that arrives in form data is not covered by `isAuthorized`; check it in the action.
- `user`, `user_id` and `access_level` are not mass assignable. Set them in the controller.
- Private recipes are visible to their owner, editors and admins only. Query recipes with
  `find('visibleTo', ...$this->viewer())`; for a loaded recipe use `denyIfHidden` or `Recipe::isVisibleTo`.
  Check posted recipe ids with `denyHiddenRecipes`.
- A planned, listed or related recipe that later became private loads as `null` (`visibleRecipes()`). Show
  `__('(private recipe)')` and leave it out of totals and emails.
- Actions that change data must call `allowMethod(['post', 'delete'])`. Link to them with `Form->postLink`
  (inside another form add `'block' => true` and `fetch('postLink')` after it), or call `ajaxPost` in scripts.
- The session holds only the user id (`AuthUserId`). The user is reloaded on every request, so role changes
  and deleted accounts take effect at once.
- Passwords are hashed by `User::_setPassword`; assign the plain value and never hash it first.
- Pass `associated` to `patchEntity`, and use `dropForeignIds` for posted child rows.

## Conventions
- `edit($id = null)` usually handles both add and edit.
- Wrap user-visible text in `__()`; escape output with `h()`.
- Render markdown only through `MarkdownHelper`, which escapes HTML.
- Set `user_id` from the logged-in identity, not from form data.
- JSON autocomplete actions follow `RecipesController::autoCompleteSearch`.
- Call finders with named arguments: `find('list', limit: 200)`, `get($id, contain: [...])`.
- Import exceptions (`use Cake\Http\Exception\NotFoundException;`).

## Common tasks
**Add a recipe field**: migration -> `Recipe::$_accessible` -> `RecipesTable` validation ->
`templates/Recipes/edit.php` and `view.php`. `AddUseMarkdownToRecipes` is an example migration.

**Add a lookup type**: copy Courses (controller, table, entity, templates, seed), then add its modal to
`default.php`. Seeds extend `StarterDataSeed`.

**Add a schema change**: always a new migration; never edit one that has shipped.

## Current work and known issues
Remove items when fixed. Found by reading the code unless marked verified.
- [ ] `combineIngredients` divides by `serving_size`, which can be empty.
- [ ] `ShoppingListsController::instore` fails when there are no stores (`$storesTable->get(null)`).
- [ ] Recipe import and export are not built. Their links led to missing pages and were removed.
      `MealMasterComponent` (parser for MealMaster files) is unused and could be a start for import.
- [ ] Low priority: `locked` is only checked at login, so a locked user stays logged in until their session
      ends.
- [ ] Recipe images in `webroot/files/` are served directly, so anyone with the URL can open one, even for a
      private recipe.
- [ ] `templates/Recipes/edit.php`: editing the text of a chosen ingredient or related recipe keeps the old id,
      so the wrong one is saved. `templates/MealPlans/edit.php` shows the fix (clear the id on `input`).
- [ ] Meal dialog: `scaleServingsByDays` never runs, because `MealPlanDays` and `MealPlanServings` are not the
      real field ids (verified). Decide whether servings should be split over the days before enabling it.
- [ ] An invalid date in the URL, such as `/meal-plans/index/abc`, gives a 500. `MealPlansController::index` has
      already stored it in the session by then, so the meal planner keeps failing without a date in the URL.
- [ ] Repeated meal days are saved one by one, so a conflict on a later day keeps the earlier ones.
- [ ] Low priority: a URL with an oddly capitalized controller, such as `/COURSES/edit/1`, does not find its
      table (`CoursesController.php:21`, verified) and fails instead of giving a 404.
- [ ] Low priority: `MealPlansTable.php:94` (`$realDate`) and `ShoppingListsController.php:77` (`$recursive`)
      create dynamic properties, which PHP has deprecated (verified in the test output).
- [ ] Fix translations (`resources/locales`):
      - The language in the user profile is saved but never applied: nothing calls `I18n::setLocale`, so only
        `APP_DEFAULT_LOCALE` counts. Map the codes in `Languages` (`config/bootstrap.php`) to the locale folders.
      - Rename `sp` to `es` and `jp` to `ja`; CakePHP does not find them for locales such as `es_ES`.
      - `et` (Estonian) holds Spanish text, apart from "No store section". Translate it or remove it.
      - `de` also has `.mo` files, which load before the `.po` files: update both, or delete the `.mo` files.
- [ ] Add tests for recipes, meal plans and shopping lists; set up phpstan.
