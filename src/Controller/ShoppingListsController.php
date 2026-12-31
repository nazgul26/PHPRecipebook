<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;
use Cake\Event\EventInterface;
use Cake\Http\Exception\NotFoundException;

class ShoppingListsController extends AppController
{
    const SHOPPING_LIST = "ShoppingList"; // Session VAR
    //public $helpers = ['Fraction'];

    // Filter to hide recipes of other users
    public $filterConditions = [];

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        // Authentication required for all actions (default behavior)

        $this->filterConditions = ['ShoppingLists.user_id' => $this->Authentication->getIdentity()?->get('id')];
    }

    protected function isAuthorized($user): bool
    {
        // Every action takes the list id first. 0 means the user's own default list.
        $id = (int)($this->request->getParam('pass')[0] ?? 0);
        if ($id !== 0) {
            return $this->ownsOrEdits($id, $user);
        }

        return parent::isAuthorized($user);
    }

    public function index($id = null)
    {
        if ($id != null && !$this->ShoppingLists->exists(['id' => $id])) {
            throw new NotFoundException(__('Invalid shopping list'));
        }
        if ($this->request->is(array('post', 'put'))) {
            $data = $this->request->getData();
            $listId = $data["id"];
            $list = $this->ShoppingLists->get($listId, contain: [
                'ShoppingListRecipes',
                'ShoppingListIngredients'
            ]);
            // The list id comes from the form, so isAuthorized() has not checked it
            if ($list->user_id !== $this->Authentication->getIdentity()?->get('id')) {
                $this->denyAccess();
            }
            foreach (['shopping_list_recipes', 'shopping_list_ingredients'] as $field) {
                $data = $this->dropForeignIds($data, $field, $list->get($field));
            }
            $this->denyHiddenRecipes($data['shopping_list_recipes'] ?? [], $list->shopping_list_recipes);
            $list = $this->ShoppingLists->patchEntity($list, $data, [
                'associated' => ['ShoppingListRecipes', 'ShoppingListIngredients'],
            ]);
            if ($this->ShoppingLists->save($list)) {
                $this->Flash->success(__('The shopping has been saved.'));
                return $this->redirect(['action' => 'index']);
            } else {
                $this->Flash->error(__('The shopping list name could not be saved. Please, try again.'));
            }
        } else {
            $userId = $this->Authentication->getIdentity()?->get('id');
            $shoppingList = $this->ShoppingLists->getList($userId, $id, $this->isEditor);
            // Editors pass isAuthorized() for any list, but can only open their own
            if ($shoppingList === null) {
                throw new NotFoundException(__('Invalid shopping list'));
            }
        }
        $units = $this->fetchTable('Units')->find('list');
        $this->set(compact('units', 'shoppingList'));
    }

    public function deleteRecipe($listId, $recipeId)
    {
        $this->request->allowMethod(['post', 'delete']);
        $this->ShoppingLists->ShoppingListRecipes->recursive = 0;
        $item = $this->ShoppingLists->ShoppingListRecipes->getIdToDelete($listId, $recipeId, $this->Authentication->getIdentity()?->get('id'));
        if (isset($item)) {
            if ($this->ShoppingLists->ShoppingListRecipes->delete($item)) {
                $this->Flash->success(__('The item has been saved.'));
            } else {
                $this->Flash->error(__('The item could not be saved. Please, try again.'));
            }
        } else {
            throw new NotFoundException(__('Invalid recipe item'));
        }
        return $this->redirect(array('action' => 'index'));
    }

    public function deleteIngredient($listId, $itemId)
    {
        $this->request->allowMethod(['post', 'delete']);
        $this->ShoppingLists->ShoppingListIngredients->recursive = 0;
        $item = $this->ShoppingLists->ShoppingListIngredients->getIdToDelete($listId, $itemId, $this->Authentication->getIdentity()?->get('id'));
        if (isset($item)) {
            if ($this->ShoppingLists->ShoppingListIngredients->delete($item)) {
                $this->Flash->success(__('The item has been saved.'));
            } else {
                $this->Flash->error(__('The item could not be saved. Please, try again.'));
            }
        } else {
            throw new NotFoundException(__('Invalid ingredient item'));
        }
        return $this->redirect(array('action' => 'index', $listId));
    }

    public function addRecipe($listId = null, $recipeId = null, $servings = 1)
    {
        $this->request->allowMethod(['post', 'delete']);
        $recipesTable = $this->fetchTable('Recipes');
        if ($listId == null || $recipeId == null || !$recipesTable->exists(['id' => $recipeId])) {
            throw new NotFoundException(__('Invalid recipe'));
        }
        $this->denyHiddenRecipes([['recipe_id' => $recipeId]]);

        $userId = $this->Authentication->getIdentity()?->get('id');

        // Create the list if needed
        if ($listId == 0) {
            $listId = $this->ShoppingLists->getDefaultListId($userId);
        }
        //TODO:
        //  * Update Existing Recipe (update Quantity) if already in list
        //  * Add Linked recipes
        //$saveResult = $this->ShoppingLists->ShoppingListRecipes->addToShoppingList($listId, $recipeId, $servings, $userId);

        $item = $this->ShoppingLists->ShoppingListRecipes->newEmptyEntity();
        $item->shopping_list_id = $listId;
        $item->recipe_id = $recipeId;
        $item->servings = $servings;
        $item->user_id = $userId;

        //$item = $this->ShoppingListRecipes->patchEntity($item, $newData);
        $saveOk = $this->ShoppingLists->ShoppingListRecipes->save($item);

        if ($saveOk) {
            $this->Flash->success(__('Recipe added to list.'));
        } else {
            $this->Flash->error(__('Unable to add recipe to list.'));
        }

        return $this->redirect(array('action' => 'index', $listId));
    }

    public function addIngredient($listId = null, $ingredientId = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $ingredientsTable = $this->fetchTable('Ingredients');

        if ($ingredientId == null || $listId == null || !$ingredientsTable->exists(['id' => $ingredientId])) {
            throw new NotFoundException(__('Invalid ingredient'));
        }

        $item = $this->ShoppingLists->ShoppingListIngredients->newEmptyEntity();
        $item->shopping_list_id = $listId;
        $item->ingredient_id = $ingredientId;
        $item->quantity = 1;
        $item->unit_id = 1;
        $item->user_id = $this->Authentication->getIdentity()?->get('id');

        if ($this->ShoppingLists->ShoppingListIngredients->save($item)) {
            $this->Flash->success(__('Ingredient added to list.'));
        } else {
            $this->Flash->error(__('Unable to add ingredient to list.'));
        }

        return $this->redirect(array('action' => 'index', $listId));
    }

    public function select($listId = null)
    {
        if ($listId == null) {
            throw new NotFoundException(__('Invalid list'));
        }

        $ingredients = $this->loadShoppingList($listId);
        $this->set('list', $ingredients);
        $this->set('listId', $listId);
    }

    public function instore($listId = null)
    {
        if ($listId == null) {
            throw new NotFoundException(__('Invalid list'));
        }

        if ($this->request->is(array('post', 'put'))) {
            $storesTable = $this->fetchTable('Stores');

            $postData = $this->request->getData();

            // Check if we are done and if so clear list and redirect.
            if (isset($postData['done']) && $postData['done'] == "1") {
                $this->ShoppingLists->clearList($this->Authentication->getIdentity()?->get('id'));
                $this->Flash->success(__('Shopping done! List cleared.'));
                return $this->redirect(array('action' => 'index', $listId));
            }

            // Remove items picked during select step
            $removeIds = [];
            if (isset($postData['remove'])) {
                $removeIds = $postData['remove'];
                $this->set('removeIds', $removeIds);
            }

            // Figure out what store layout to use
            $stores = $storesTable->find('list');
            $selectedStoreId = null;
            if (isset($postData['ShoppingList']['store_id'])) {
                $selectedStoreId = $postData['ShoppingList']['store_id'];
            } else if (isset($stores) && $stores->count() > 0) {
                $selectedStoreId = array_key_first($stores->toArray());
            }
            $store = $storesTable->get($selectedStoreId);

            // Load and remove extra items
            $ingredients = $this->removeSelectedItems($listId, $removeIds);

            // Sort by the currently selected store
            $locationsTable = $this->fetchTable('Locations');
            $locationIds = explode(',', (string)$store->layout);
            $ingredients = $locationsTable->orderShoppingListByStore($ingredients, $locationIds);

            $this->set('list', $ingredients);
            $this->set('listId', $listId);
            $this->set('stores', $stores);
        } else {
            // Missing post data, really can't continue, send them back.
            return $this->redirect(array('action' => 'index', $listId));
        }
    }

    public function clear()
    {
        $this->request->allowMethod(['post', 'delete']);
        $this->ShoppingLists->clearList($this->Authentication->getIdentity()?->get('id'));
        $this->Flash->success(__('Shopping done! List cleared.'));
        return $this->redirect(array('action' => 'index'));
    }

    private function loadShoppingList($listId)
    {
        $locationsTable = $this->fetchTable('Locations');

        $ingredientQuery = $this->ShoppingLists->getAllIngredients(
            $listId,
            $this->Authentication->getIdentity()?->get('id'),
            $this->isEditor,
        );
        $ingredients = $this->ShoppingLists->combineIngredients($ingredientQuery);
        $ingredients = $locationsTable->orderShoppingListByLocation($ingredients);
        return $ingredients;
    }

    private function removeSelectedItems($listId, $removeIds)
    {
        $ingredients = $this->loadShoppingList($listId);
        if (isset($removeIds)) {
            $ingredients = $this->ShoppingLists->markIngredientsRemoved($ingredients, $removeIds);
        }
        return $ingredients;
    }
}
