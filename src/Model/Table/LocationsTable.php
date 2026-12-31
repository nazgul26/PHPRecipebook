<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Locations Model
 *
 * @property \App\Model\Table\IngredientsTable&\Cake\ORM\Association\HasMany $Ingredients
 *
 * @method \App\Model\Entity\Location get($primaryKey, $options = [])
 * @method \App\Model\Entity\Location newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Location[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Location|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Location saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Location patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Location[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Location findOrCreate($search, callable $callback = null, $options = [])
 */
class LocationsTable extends Table
{
    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('locations');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->hasMany('Ingredients', [
            'foreignKey' => 'location_id',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator) : Validator
    {
        $validator
            ->integer('id')
            ->allowEmptyString('id', null, 'create');

        $validator
            ->scalar('name')
            ->maxLength('name', 64)
            ->requirePresence('name', 'create')
            ->notEmptyString('name')
            ->add('name', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules) : RulesChecker
    {
        $rules->add($rules->isUnique(['name']));

        return $rules;
    }

    /**
     * Orders the list by section name and sets the section name on every line. Ingredients
     * without a section, or whose section was deleted, come last.
     *
     * @param array $list Lines per ingredient, from ShoppingListsTable::combineIngredients()
     * @return array
     */
    public function orderShoppingListByLocation(array $list): array
    {
        $sortedList = [];
        $locations = $this->find()->orderBy(['name' => 'ASC']);
        foreach ($locations as $location) {
            foreach ($list as $key => $item) {
                if ($item[0]->locationId === $location->id) {
                    foreach ($item as $line) {
                        $line->locationName = $location->name;
                    }
                    $sortedList[] = $item;
                    unset($list[$key]);
                }
            }
        }
        foreach ($list as $item) {
            foreach ($item as $line) {
                $line->locationId = null;
                $line->locationName = __('No store section');
            }
            $sortedList[] = $item;
        }

        return $sortedList;
    }

    /**
     * Orders the list by the walking order of a store. Sections missing from the store's layout
     * follow in the order they already had.
     *
     * @param array $list Result of orderShoppingListByLocation(), which sets the section names
     * @param array $locationIds Location ids from the store's layout
     * @return array
     */
    public function orderShoppingListByStore(array $list, array $locationIds): array
    {
        $sortedList = [];
        foreach ($locationIds as $id) {
            foreach ($list as $key => $item) {
                if ($item[0]->locationId === (int)$id) {
                    $sortedList[] = $item;
                    unset($list[$key]);
                }
            }
        }

        return array_merge($sortedList, array_values($list));
    }
}
