<?php
use App\Seed\StarterDataSeed;

class PreparationMethodsSeed extends StarterDataSeed
{
    protected function tableName(): string
    {
        return 'preparation_methods';
    }

    public function run() : void
    {               
        $data = [
            ['name' => __('Slow cooker')],
            ['name' => __('Microwave')],
            ['name' => __('BBQ')],
            ['name' => __('Canning')],
        ];
        $table = $this->table('preparation_methods');
        $table->insert($data)->save();
    }
}
