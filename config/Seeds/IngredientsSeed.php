<?php
use App\Seed\StarterDataSeed;

/**
 * Ingredients seed.
 */
class IngredientsSeed extends StarterDataSeed
{
    protected function tableName(): string
    {
        return 'ingredients';
    }

    public function run() : void
    {
        $data = [
            [
                
                'name' => 'flour, wheat',
                'description' => '',
                'location_id' => '3',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'flank steak',
                'description' => '',
                'location_id' => '29',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'emory boards',
                'description' => '',
                'location_id' => '22',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'bok choy',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'water',
                'description' => '',
                'location_id' => '20',
                'unit_id' => '11',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'egg',
                'description' => '',
                'location_id' => '15',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'mussels',
                'description' => '',
                'location_id' => '39',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'lime',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'fennel seed',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'vinegar, balsamic',
                'description' => '',
                'location_id' => '31',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'spanish rice',
                'description' => 'packet special',
                'location_id' => '37',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'mozzarella grated cheese',
                'description' => '',
                'location_id' => '15',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'bologna',
                'description' => '',
                'location_id' => '29',
                'unit_id' => '2',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'dill',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cream cheese',
                'description' => 'Philadelphia',
                'location_id' => '15',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'garlic',
                'description' => 'fresh',
                'location_id' => '36',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cumin',
                'description' => 'ground',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'oatmeal',
                'description' => 'Quaker instant',
                'location_id' => '24',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'semi-sweet chocolate chips',
                'description' => 'Nestle',
                'location_id' => '3',
                'unit_id' => '5',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'banana',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'green beans, frozen',
                'description' => '',
                'location_id' => '21',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'lemon juice',
                'description' => '',
                'location_id' => '26',
                'unit_id' => '17',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'basil leaves, dried',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cereal',
                'description' => '',
                'location_id' => '24',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'artichoke, canned',
                'description' => '',
                'location_id' => '10',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'allspice',
                'description' => 'ground',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'milk',
                'description' => '2 %',
                'location_id' => '15',
                'unit_id' => '17',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'coffee beans',
                'description' => '',
                'location_id' => '11',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'hazelnut liquor',
                'description' => '',
                'location_id' => '1',
                'unit_id' => '11',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'hand soap',
                'description' => '',
                'location_id' => '23',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'sesame oil',
                'description' => '',
                'location_id' => '31',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'parsley flakes',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'egg noodles',
                'description' => '',
                'location_id' => '34',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'crescent rolls',
                'description' => 'Pillsbury',
                'location_id' => '15',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'honey',
                'description' => 'in the bear!',
                'location_id' => '35',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'ketchup',
                'description' => 'Hunts',
                'location_id' => '12',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'olive oil',
                'description' => 'extra virgin',
                'location_id' => '31',
                'unit_id' => '17',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'parmesan cheese',
                'description' => 'grated',
                'location_id' => '16',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'buttermilk',
                'description' => '',
                'location_id' => '15',
                'unit_id' => '17',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'parsley, fresh',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'italian bread',
                'description' => '',
                'location_id' => '2',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'lemon peel',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'bouillon, beef',
                'description' => '',
                'location_id' => '41',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'chicken breast',
                'description' => '',
                'location_id' => '29',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'coffee filters',
                'description' => '',
                'location_id' => '11',
                'unit_id' => '5',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'dish soap',
                'description' => '',
                'location_id' => '25',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'mozzarella slices',
                'description' => '',
                'location_id' => '15',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'mexican grated cheese',
                'description' => '',
                'location_id' => '15',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'clearasil',
                'description' => '',
                'location_id' => '22',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'brown sugar',
                'description' => 'light brown',
                'location_id' => '3',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cream of mushroom soup',
                'description' => 'Campbells Great for Cooking (blue label)',
                'location_id' => '41',
                'unit_id' => '6',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cream of chicken soup',
                'description' => 'Cambells Great for Cooking (blue label)',
                'location_id' => '41',
                'unit_id' => '6',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'green onion',
                'description' => 'scallion',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'ginger',
                'description' => 'ground',
                'location_id' => '42',
                'unit_id' => '13',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cranberry sauce, jellied',
                'description' => 'Ocean Spray',
                'location_id' => '8',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'mouthwash',
                'description' => 'Listerine',
                'location_id' => '22',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'oregano',
                'description' => 'leaves',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'orange juice',
                'description' => 'no pulp, preferably with calcium',
                'location_id' => '15',
                'unit_id' => '17',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'grape jelly',
                'description' => 'Welchs in the jar',
                'location_id' => '35',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'bell pepper, green',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'dry sherry',
                'description' => '',
                'location_id' => '1',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'butter',
                'description' => 'salted',
                'location_id' => '15',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'granola bar',
                'description' => 'Quaker chocolate chip',
                'location_id' => '6',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'pumpkin pie mix',
                'description' => 'Libbys',
                'location_id' => '3',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cilantro, fresh',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '8',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'gladware',
                'description' => '',
                'location_id' => '19',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'sugar',
                'description' => '',
                'location_id' => '3',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'tortilla chips',
                'description' => '',
                'location_id' => '38',
                'unit_id' => '5',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'tortilla',
                'description' => '',
                'location_id' => '15',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'vanilla extract',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'paper towels',
                'description' => '',
                'location_id' => '48',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'evaporated milk',
                'description' => '',
                'location_id' => '3',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'garlic powder',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'graham cracker pie crust',
                'description' => '',
                'location_id' => '3',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'italian seasonings',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cheese crackers',
                'description' => 'pre-packaged snack',
                'location_id' => '13',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'monterey jack cheese',
                'description' => '',
                'location_id' => '15',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'napkins',
                'description' => '',
                'location_id' => '33',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'paprika',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'aluminum foil',
                'description' => '',
                'location_id' => '19',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'baking powder',
                'description' => '',
                'location_id' => '3',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'baking soda',
                'description' => '',
                'location_id' => '3',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cayenne pepper',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cheese, cheddar',
                'description' => '',
                'location_id' => '15',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'chili powder',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'chinese five spice',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cocoa powder',
                'description' => '',
                'location_id' => '3',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'corn starch',
                'description' => '',
                'location_id' => '3',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cream of tartar',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'red wine vinegar',
                'description' => '',
                'location_id' => '31',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'horseradish',
                'description' => '',
                'location_id' => '15',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'salt',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'semi-sweet baking chocolate',
                'description' => '',
                'location_id' => '3',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'rosemary',
                'description' => 'leaves',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'white chocolate chips',
                'description' => 'Nestle',
                'location_id' => '3',
                'unit_id' => '5',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'tea bags',
                'description' => 'herbal',
                'location_id' => '11',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'teriyaki sauce',
                'description' => 'Kikkoman marinade',
                'location_id' => '27',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'vegetable oil',
                'description' => '',
                'location_id' => '31',
                'unit_id' => '17',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'pork chop',
                'description' => '',
                'location_id' => '29',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'apple',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'chickpeas',
                'description' => 'in the can',
                'location_id' => '51',
                'unit_id' => '6',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'carrot',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'beef rump roast',
                'description' => '',
                'location_id' => '29',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'turkey, deli',
                'description' => '',
                'location_id' => '16',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'dryer sheets',
                'description' => '',
                'location_id' => '28',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'mushroom, portobello',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'plastic spoons',
                'description' => '',
                'location_id' => '33',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'plastic wrap',
                'description' => '',
                'location_id' => '57',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'raspberry preserves',
                'description' => '',
                'location_id' => '35',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'ricotta cheese',
                'description' => '',
                'location_id' => '15',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'sandwich bags',
                'description' => '',
                'location_id' => '57',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'windex',
                'description' => '',
                'location_id' => '25',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'sponge',
                'description' => '',
                'location_id' => '25',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'summer squash',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'potato, sweet',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'trash bags',
                'description' => '',
                'location_id' => '57',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'kitchen boutique',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'lemon',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'oreo cookies',
                'description' => '',
                'location_id' => '13',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'bouillon, vegetable',
                'description' => '',
                'location_id' => '41',
                'unit_id' => '11',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'curry',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'couscous',
                'description' => '',
                'location_id' => '37',
                'unit_id' => '11',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'bell pepper, red',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'bar soap',
                'description' => '',
                'location_id' => '23',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'chapstick',
                'description' => '',
                'location_id' => '22',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cotton balls',
                'description' => '',
                'location_id' => '22',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'tortellini',
                'description' => '',
                'location_id' => '16',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'tarragon',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '8',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'fajita seasoning mix',
                'description' => '',
                'location_id' => '27',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'alfalfa sprouts',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'swiss cheese',
                'description' => '',
                'location_id' => '15',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'bacon',
                'description' => 'precooked',
                'location_id' => '29',
                'unit_id' => '2',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'tomato sauce',
                'description' => 'Hunts',
                'location_id' => '34',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'vinegar, champagne',
                'description' => '',
                'location_id' => '31',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'unsweetened baking chocolate',
                'description' => '',
                'location_id' => '3',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'bread',
                'description' => 'wheat sandwich',
                'location_id' => '5',
                'unit_id' => '2',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'sour cream',
                'description' => '',
                'location_id' => '15',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'chives',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'hot sauce',
                'description' => '',
                'location_id' => '51',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'chicken, deli',
                'description' => '',
                'location_id' => '29',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'peas',
                'description' => 'frozen',
                'location_id' => '21',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'lamb',
                'description' => '',
                'location_id' => '29',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'kleenex',
                'description' => '',
                'location_id' => '18',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'active dry yeast',
                'description' => '',
                'location_id' => '3',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cornmeal',
                'description' => '',
                'location_id' => '3',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'marachino cherries',
                'description' => '',
                'location_id' => '21',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'mustard, deli',
                'description' => '',
                'location_id' => '12',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'worcestershire sauce',
                'description' => '',
                'location_id' => '12',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'dry mustard',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'applesauce',
                'description' => 'individual packets; natural',
                'location_id' => '8',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'avocado',
                'description' => 'ripe when soft if squeezed; place in sun to ripen',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'bacon bits',
                'description' => 'made from REAL bacon only!',
                'location_id' => '31',
                'unit_id' => '12',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'bagel',
                'description' => 'Thomas Toaster Bagels',
                'location_id' => '5',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'pumpkin pie spice',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'beefy onion soup mix',
                'description' => 'Liptons',
                'location_id' => '41',
                'unit_id' => '5',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'yam',
                'description' => 'red',
                'location_id' => '36',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'pepper, black',
                'description' => 'ground',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'trout, fillet',
                'description' => '',
                'location_id' => '39',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'bourbon whiskey',
                'description' => '',
                'location_id' => '1',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'broccoli',
                'description' => 'florets',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'pistachios',
                'description' => 'shelled',
                'location_id' => '36',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'chocolate syrup',
                'description' => 'hersheys',
                'location_id' => '11',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'walnuts',
                'description' => 'chopped',
                'location_id' => '3',
                'unit_id' => '11',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cucumber ranch dressing',
                'description' => 'Kraft',
                'location_id' => '31',
                'unit_id' => '17',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'floss',
                'description' => 'mint waxed',
                'location_id' => '22',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'ginger root',
                'description' => 'throw away the first piece you cut off every time you use it',
                'location_id' => '36',
                'unit_id' => '2',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cinnamon',
                'description' => 'ground',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cloves',
                'description' => 'ground',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'rice, arborio',
                'description' => '',
                'location_id' => '37',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'macaroni & cheese',
                'description' => 'Kraft classic',
                'location_id' => '46',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'mayonnaise',
                'description' => 'Helmanns',
                'location_id' => '31',
                'unit_id' => '17',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'pierogies',
                'description' => 'West Side Market',
                'location_id' => '29',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'peanut butter',
                'description' => 'Jiffy',
                'location_id' => '35',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'powdered sugar',
                'description' => 'confectioners sugar',
                'location_id' => '3',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'rice vinegar',
                'description' => 'NOT a dressing',
                'location_id' => '27',
                'unit_id' => '11',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'zucchini',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'yogurt',
                'description' => 'Yoplait',
                'location_id' => '15',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'whipped cream',
                'description' => 'sshhhhhh',
                'location_id' => '15',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'bouillon, chicken',
                'description' => '',
                'location_id' => '41',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'parchment paper',
                'description' => '',
                'location_id' => '57',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'turmeric',
                'description' => 'Indian Saffron',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'tomato',
                'description' => 'garden vine, hothouse, or salad',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'potato, fingerling',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'shortening',
                'description' => 'Crisco',
                'location_id' => '31',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'smoked salmon',
                'description' => 'lox',
                'location_id' => '15',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'orange',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'stuffing mix',
                'description' => 'Stovetop',
                'location_id' => '45',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'kirsch',
                'description' => 'cherry liquor',
                'location_id' => '1',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'mushroom, shitake',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'creole mustard',
                'description' => '',
                'location_id' => '12',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'beef chuck roast',
                'description' => '',
                'location_id' => '29',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'bay leaves',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'water chestnuts',
                'description' => 'canned & sliced',
                'location_id' => '27',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'wasabi',
                'description' => 'Japanese horseradish',
                'location_id' => '27',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'pickled ginger',
                'description' => '',
                'location_id' => '51',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'soy sauce',
                'description' => 'San-J',
                'location_id' => '27',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'croissants',
                'description' => '',
                'location_id' => '2',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'tomato paste',
                'description' => 'Hunts',
                'location_id' => '34',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'corn, frozen',
                'description' => '',
                'location_id' => '21',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cucumber',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'flour, white',
                'description' => 'white sifted all-purpose',
                'location_id' => '3',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cabbage',
                'description' => 'head of cabbage',
                'location_id' => '36',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'shallot',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'soba noodle',
                'description' => 'wheat based japanese noodle',
                'location_id' => '27',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'ravioli, mushroom',
                'description' => '',
                'location_id' => '16',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'coriander',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'pita bread',
                'description' => '',
                'location_id' => '16',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'tomato, grape',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'french bread',
                'description' => '',
                'location_id' => '2',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'thyme',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'spaetzle',
                'description' => '',
                'location_id' => '34',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'lettuce',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'potato, baking',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'pesto sauce with basil',
                'description' => 'In the jar',
                'location_id' => '34',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'oyster sauce',
                'description' => '',
                'location_id' => '51',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'mushroom, button',
                'description' => 'Creekside Moonlight mushrooms',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'green beans, canned',
                'description' => 'no salt',
                'location_id' => '10',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'tomatos, stewed and canned',
                'description' => '',
                'location_id' => '10',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'half and half',
                'description' => '',
                'location_id' => '15',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'clams, canned',
                'description' => 'minced or chopped',
                'location_id' => '9',
                'unit_id' => '6',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'potato, red',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'chicken, roasting',
                'description' => '',
                'location_id' => '29',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'onion, yellow',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'onion, white',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'croutons, seasoned',
                'description' => '',
                'location_id' => '31',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'rice, sushi',
                'description' => '',
                'location_id' => '37',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'seaweed, sushi',
                'description' => 'sheet of seaweed',
                'location_id' => '27',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'syrup, pancake',
                'description' => 'for pancakes, waffles, & french toast',
                'location_id' => '32',
                'unit_id' => '17',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'rice, wild',
                'description' => '',
                'location_id' => '37',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'rice, white',
                'description' => '',
                'location_id' => '37',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'almond butter',
                'description' => '',
                'location_id' => '35',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'bread crumbs',
                'description' => '',
                'location_id' => '45',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'bamboo shoots',
                'description' => 'canned and sliced',
                'location_id' => '27',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'tomato, roma',
                'description' => 'plum tomatoes',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'vinegar, white',
                'description' => '',
                'location_id' => '31',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'ice cream',
                'description' => '',
                'location_id' => '21',
                'unit_id' => '17',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'tuna',
                'description' => 'canned',
                'location_id' => '9',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'heavy whipping cream',
                'description' => 'a.k.a whipping cream',
                'location_id' => '15',
                'unit_id' => '17',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'wax paper',
                'description' => '',
                'location_id' => '57',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'turkey, roasting',
                'description' => 'Fresh Free Range',
                'location_id' => '29',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'lambrusco wine',
                'description' => 'Riunite',
                'location_id' => '1',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'pinot grigio',
                'description' => '',
                'location_id' => '1',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'basil leaves, fresh',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'chardonnay wine',
                'description' => 'Haywood (2001); Vinters Select',
                'location_id' => '1',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'fruit cup',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'tilapia',
                'description' => 'fish',
                'location_id' => '39',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'peppercorn',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'marsala wine',
                'description' => 'Taylor',
                'location_id' => '1',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'juice boxes',
                'description' => '',
                'location_id' => '26',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'onion, red',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'ham, baked',
                'description' => '',
                'location_id' => '29',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'madeira wine',
                'description' => '',
                'location_id' => '1',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cilantro, dried',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'asparagus',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'shrimp, frozen',
                'description' => '',
                'location_id' => '21',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'anchovies',
                'description' => '',
                'location_id' => '9',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'olives',
                'description' => 'black',
                'location_id' => '12',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'capers',
                'description' => '',
                'location_id' => '12',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'munster cheese',
                'description' => '',
                'location_id' => '15',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'dijon mustard',
                'description' => '',
                'location_id' => '12',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cheese, asiago',
                'description' => '',
                'location_id' => '16',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'tequila',
                'description' => 'gold',
                'location_id' => '1',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'bell pepper, yellow',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'jalapeno',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'fettucine, spinach',
                'description' => '',
                'location_id' => '16',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'penne, whole wheat',
                'description' => '',
                'location_id' => '34',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'bisquick',
                'description' => '',
                'location_id' => '3',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'nutmeg',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'poppyseed',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '13',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'ground beef',
                'description' => '',
                'location_id' => '29',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'orzo',
                'description' => '',
                'location_id' => '34',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'vinegar, white wine',
                'description' => '',
                'location_id' => '12',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'gatorade',
                'description' => '',
                'location_id' => '26',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'ice cream sandwiches',
                'description' => '',
                'location_id' => '21',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'angel hair pasta',
                'description' => '',
                'location_id' => '34',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'linguine',
                'description' => '',
                'location_id' => '34',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'spaghetti',
                'description' => '',
                'location_id' => '34',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'tabouli',
                'description' => '',
                'location_id' => '16',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'dishwasher soap',
                'description' => '',
                'location_id' => '25',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'vitamins',
                'description' => '',
                'location_id' => '22',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'chocolate bar',
                'description' => '',
                'location_id' => '7',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'salmon, canned',
                'description' => 'red sockeye or pink sockeye',
                'location_id' => '9',
                'unit_id' => '6',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'seasoned bread crumbs',
                'description' => '',
                'location_id' => '45',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'ranch dressing',
                'description' => 'HIdden Valley bacon ranch',
                'location_id' => '31',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'marjoram',
                'description' => '',
                'location_id' => '42',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'garam masala',
                'description' => 'spice',
                'location_id' => '51',
                'unit_id' => '13',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cauliflower',
                'description' => 'frozen',
                'location_id' => '21',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'Italian dressing mix',
                'description' => 'good seasons',
                'location_id' => '31',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'ziti',
                'description' => '',
                'location_id' => '34',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'milk, whole',
                'description' => '',
                'location_id' => '15',
                'unit_id' => '18',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'oyster crackers',
                'description' => '',
                'location_id' => '52',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'pudding',
                'description' => 'chocolate!',
                'location_id' => '15',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'bean, black',
                'description' => '',
                'location_id' => '10',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'beer, stout',
                'description' => '',
                'location_id' => '1',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'butter, unsalted',
                'description' => '',
                'location_id' => '15',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'barbecue sauce',
                'description' => '',
                'location_id' => '12',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'potato, yukon gold',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'tahini',
                'description' => '',
                'location_id' => '16',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'lamb, ground',
                'description' => '',
                'location_id' => '29',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'mint, fresh',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'flatbread',
                'description' => '',
                'location_id' => '16',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'pomegranate molasses',
                'description' => '',
                'location_id' => '51',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'mushroom, cremini',
                'description' => 'baby portabella',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'fettuccine',
                'description' => '',
                'location_id' => '34',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cheese, romano',
                'description' => '',
                'location_id' => '16',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'taco, seasoning mix',
                'description' => '',
                'location_id' => '51',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'refried beans, black',
                'description' => '',
                'location_id' => '51',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'jalapeno, jared',
                'description' => '',
                'location_id' => '51',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'oats, rolled',
                'description' => '',
                'location_id' => '3',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cranberry, dried',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'fennel, bulb',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'italian sausage',
                'description' => '',
                'location_id' => '29',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'spinach',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'wine, red',
                'description' => '',
                'location_id' => '1',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'apricot, dried',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'pork tenderloin',
                'description' => '',
                'location_id' => '29',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'apple cider',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'hamburger buns',
                'description' => '',
                'location_id' => '5',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'blueberries',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'eggplant',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'lasagna noodles',
                'description' => '',
                'location_id' => '34',
                'unit_id' => '1',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'pepperoni',
                'description' => '',
                'location_id' => '29',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'strawberry',
                'description' => 'fresh',
                'location_id' => '36',
                'unit_id' => '16',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'mustard, yellow',
                'description' => '',
                'location_id' => '12',
                'unit_id' => '15',
                'solid' => '0',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'gouda, smoked',
                'description' => '',
                'location_id' => '16',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'cherries, dried',
                'description' => '',
                'location_id' => '36',
                'unit_id' => '15',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
            [
                
                'name' => 'halibut',
                'description' => '',
                'location_id' => '39',
                'unit_id' => '14',
                'solid' => '1',
                'system_type' => 'usa',
                'user_id' => '1',
            ],
        ];

        $table = $this->table('ingredients');
        $table->insert($data)->save();
    }
}
