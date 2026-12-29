# PHPRecipebook

Multi-user cookbook and meal planning web app: recipes, meal planner, shopping lists, restaurants.
CakePHP 5.3, PHP 8.2+, MySQL (PostgreSQL also supported through Docker). Server-rendered PHP
templates with Bootstrap 5 and vanilla JS. No JS build step: front-end libraries load from CDNs.

The README says CakePHP v4; that is out of date. Use CakePHP 5 APIs.

## Commands
- `composer install`: install dependencies
- `bin/cake server`: dev server on http://localhost:8765 (Apache is the usual setup)
- `bin/cake migrations migrate` / `bin/cake migrations status`: database schema
- `bin/deploy.sh`: migrate and seed. First install only; seeding again can duplicate data
- `bin/cake bake migration <Name>`: new migration
- `bin/cake send_dinner_reminders --dry-run`: preview the nightly emails (without the flag it sends them)
- `bin/cake cache clear_all`: after schema or config changes
- `vendor/bin/phpcs --standard=CakePHP <files>`: lint the files you changed
- Docker: see `docker/README.md`

Known tooling problems:
- `composer cs-check` fails with missing Slevomat sniffs, because `phpcs.xml` overrides
  `installed_paths`. Use the phpcs command above. The codebase has about 2,000 existing violations,
  so do not mass-fix.
- `composer stan` needs phpstan, which is not installed.
- Tests are leftover CakePHP skeleton tests; `PagesControllerTest` expects `templates/Pages`, which
  does not exist. There is no coverage of app features.
- Running phpunit migrates the `test` datasource and can drop its tables. Check that it points to
  a separate database first.
- `.github/workflows/ci.yml` targets PHP 7.4-8.1 and is out of date.

## Configuration
- `config/.env` (git-ignored, template `config/.env.example`) is loaded by `config/bootstrap.php`
  when `APP_NAME` is not already set. `config/app_local.php` (git-ignored) overrides `config/app.php`.
  Both hold secrets: do not print or commit them.
- App flags: `ALLOW_PUBLIC_ACCOUNT_CREATION`, `PRIVATE_COLLECTION` (login needed to browse recipes).
- `config/bootstrap.php` also defines `AuthRoles` (author 30, editor 60, admin 90), `Languages` and
  `MeasurementSystems`.
- The root `.htaccess` HTTPS redirect is commented out for local development. Do not commit that.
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
- Existing helpers: `showToast`, `initVanillaAutocomplete`, `createStarRating`, `fractionConvert`.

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
`default.php`.

**Add a schema change**: always a new migration; never edit one that has shipped.

## Current work and known issues
Remove items when fixed. Found by reading the code unless marked verified.
- [ ] Passwords are hashed twice (verified in isolation): `UsersController` add/edit/resetLink hash the
      value and `User::_setPassword` hashes it again, so the new password will not log in.
- [ ] Many controllers throw `NotFoundException` and similar without importing them (verified), so
      users get a 500 instead of a 404.
- [ ] `ShoppingListsTable::combineIngredient` drops a repeated ingredient when its unit differs.
- [ ] `ShoppingListsTable::getList` never creates a missing default list (`isset` on a query is always
      true), so users without one get errors.
- [ ] `combineIngredients` divides by `serving_size`, which can be empty.
- [ ] `RecipesController::edit` changes the owner to whoever saves, including editors.
- [ ] `MealMasterComponent` (recipe import) is not used anywhere.
- [ ] Replace the skeleton tests with real ones; repair phpcs, phpstan and CI.
