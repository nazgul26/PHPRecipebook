<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Controller;

use App\Model\Entity\Recipe;
use Cake\Controller\Controller;
use Cake\Event\EventInterface;
use Cake\Http\Exception\ForbiddenException;
use Psr\Http\Message\ResponseInterface;
use function Cake\Core\env;

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @link https://book.cakephp.org/5/en/controllers.html#the-app-controller
 */
class AppController extends Controller
{
    /**
     * @var bool
     */
    public $isAdmin = false;

    /**
     * @var bool
     */
    public $isEditor = false;

    /**
     * @var bool
     */
    public $isPrivateCollection = false;

    /**
     * Initialization hook method.
     *
     * Use this method to add common initialization code like loading components.
     *
     * e.g. `$this->loadComponent('FormProtection');`
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        //$this->loadComponent('RequestHandler', [
        //    'enableBeforeRedirect' => false,
        //]);
        $this->loadComponent('Flash');
        $this->loadComponent('Authentication.Authentication');

        /*
         * Enable the following component for recommended CakePHP form protection settings.
         * see https://book.cakephp.org/5/en/controllers/components/form-protection.html
         */
        //$this->loadComponent('FormProtection');
    }

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        // Delete the default auth message.  Just show them the login page
        //  people will get the idea pretty quickly.
        $session = $this->getRequest()->getSession();
        $session->delete('Message.auth');

        if ($this->request->is('ajax')) {
            $this->viewBuilder()->setLayout('ajax');
        }

        // Let everyone know about the user
        $identity = $this->Authentication->getIdentity();
        $user = $identity ? $identity->getOriginalData()->toArray() : null;

        $usersTable = $this->fetchTable('Users');
        $this->set('loggedIn', $user !== null);
        $this->isAdmin = $usersTable->isAdmin($user);
        $this->isEditor = $usersTable->isEditor($user);
        $this->isPrivateCollection = env('PRIVATE_COLLECTION', false) == "true";
        $this->set('loggedInuserId', $identity?->get('id'));
        $this->set('isAdmin', $this->isAdmin);
        $this->set('isEditor', $this->isEditor);
        $this->set('allowAccountCreation', env('ALLOW_PUBLIC_ACCOUNT_CREATION', false) == "true");
    }

    /**
     * Enforce isAuthorized() for logged in users, after the Authentication component has
     * checked the login. Visitors only get this far on actions a controller made public
     * with allowUnauthenticated().
     *
     * @return \Psr\Http\Message\ResponseInterface|null
     */
    public function startupProcess(): ?ResponseInterface
    {
        $response = parent::startupProcess();
        if ($response !== null) {
            return $response;
        }

        $identity = $this->request->getAttribute('identity');
        if ($identity !== null && !$this->isAuthorized($identity->getOriginalData()->toArray())) {
            $this->denyAccess();
        }

        return null;
    }

    /**
     * Whether the logged in user may run the current action. Override per controller for
     * ownership rules and fall back to the parent.
     *
     * @param array $user The logged in user.
     * @return bool
     */
    protected function isAuthorized($user): bool
    {
        $adminOnly = [
            'BaseTypes',
            'Courses',
            'Difficulties',
            'Ethnicities',
            'Locations',
            'PreparationMethods',
            'PreparationTimes',
            'PriceRanges',
            'Settings',
            'Stores',
            'Units',
            'Vendors',
        ];

        return $this->isAdmin || !in_array($this->name, $adminOnly, true);
    }

    /**
     * Whether the user owns the record or has editor rights.
     *
     * @param mixed $id Record id.
     * @param array $user The logged in user.
     * @return bool
     */
    protected function ownsOrEdits(mixed $id, array $user): bool
    {
        return $this->isEditor || $this->fetchTable()->isOwnedBy((int)$id, (int)$user['id']);
    }

    /**
     * The current user, as arguments for the `visibleTo` recipe finder and Recipe::isVisibleTo().
     *
     * @return array{userId: int|null, isEditor: bool}
     */
    protected function viewer(): array
    {
        return [
            'userId' => $this->Authentication->getIdentity()?->get('id'),
            'isEditor' => $this->isEditor,
        ];
    }

    /**
     * Contain options for a `Recipes` association that load a hidden recipe as null. The row that
     * points at it is kept, so the user can still remove it.
     *
     * @return array<string, mixed>
     */
    protected function visibleRecipes(): array
    {
        return ['finder' => ['visibleTo' => $this->viewer()], 'joinType' => 'LEFT'];
    }

    /**
     * @param \App\Model\Entity\Recipe $recipe The recipe about to be shown.
     * @return void
     * @throws \Cake\Http\Exception\ForbiddenException
     */
    protected function denyIfHidden(Recipe $recipe): void
    {
        if (!$recipe->isVisibleTo(...$this->viewer())) {
            $this->denyAccess(__('Recipe is private and you are not the owner.'));
        }
    }

    /**
     * Refuse recipe ids from a form when the user may not see the recipe. A row that keeps the
     * recipe it already had is accepted, since that recipe may have become private later.
     *
     * @param array $rows Posted rows with a `recipe_id`, after dropForeignIds().
     * @param iterable|null $existing Current entities for those rows.
     * @return void
     * @throws \Cake\Http\Exception\ForbiddenException
     */
    protected function denyHiddenRecipes(array $rows, ?iterable $existing = null): void
    {
        $current = [];
        foreach ($existing ?? [] as $entity) {
            $current[(string)$entity->id] = (string)$entity->recipe_id;
        }
        foreach ($rows as $row) {
            $recipeId = $row['recipe_id'] ?? null;
            if ($recipeId === null || $recipeId === '') {
                continue;
            }
            $id = $row['id'] ?? null;
            if (is_scalar($id) && is_scalar($recipeId) && ($current[(string)$id] ?? null) === (string)$recipeId) {
                continue;
            }
            $visible = is_scalar($recipeId) && !$this->fetchTable('Recipes')
                ->find('visibleTo', ...$this->viewer())
                ->where(['Recipes.id' => (int)$recipeId])
                ->all()
                ->isEmpty();
            if (!$visible) {
                $this->denyAccess(__('Recipe is private and you are not the owner.'));
            }
        }
    }

    /**
     * @param string|null $message Reason shown to the user.
     * @return never
     * @throws \Cake\Http\Exception\ForbiddenException
     */
    protected function denyAccess(?string $message = null): never
    {
        $exception = new ForbiddenException($message ?? __('Not Authorized.'));
        if ($this->request->getAttribute('identity') !== null) {
            // Lets app.js tell "not allowed" apart from "please log in"
            $exception->setHeader('X-Access-Denied', '1');
        }
        throw $exception;
    }

    /**
     * Remove ids from posted child rows that are not already children of the record being
     * edited. The ORM would otherwise load those rows and move them to this record.
     *
     * @param array $data Request data.
     * @param string $field Association property, for example 'ingredient_mappings'.
     * @param iterable|null $existing Current child entities.
     * @return array
     */
    protected function dropForeignIds(array $data, string $field, ?iterable $existing): array
    {
        if (!isset($data[$field]) || !is_array($data[$field])) {
            unset($data[$field]);

            return $data;
        }

        $ids = [];
        foreach ($existing ?? [] as $entity) {
            $ids[] = (string)$entity->id;
        }
        foreach ($data[$field] as $key => $row) {
            if (!is_array($row)) {
                unset($data[$field][$key]);
            } elseif (isset($row['id']) && !in_array((string)$row['id'], $ids, true)) {
                unset($data[$field][$key]['id']);
            }
        }

        return $data;
    }
}
