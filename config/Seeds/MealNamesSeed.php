<?php
use App\Seed\StarterDataSeed;

class MealNamesSeed extends StarterDataSeed
{
    protected function tableName(): string
    {
        return 'meal_names';
    }

    public function run() : void
    {               
        $data = [
            ['name' => __('Breakfast')],
            ['name' => __('Lunch')],
            ['name' => __('Dinner')],
            ['name' => __('Dessert')],
        ];
        $table = $this->table('meal_names');
        $table->insert($data)->save();
    }
}