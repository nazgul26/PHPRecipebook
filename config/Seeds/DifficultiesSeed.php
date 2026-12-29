<?php
use App\Seed\StarterDataSeed;

class DifficultiesSeed extends StarterDataSeed
{
    protected function tableName(): string
    {
        return 'difficulties';
    }

    public function run() : void
    {               
        $data = [
            ['name' => __('Easy')],
            ['name' => __('Intermediate')],
            ['name' => __('Difficult')],
            ['name' => __('Expert')],
        ];
        $table = $this->table('difficulties');
        $table->insert($data)->save();
    }
}
