<?php
declare(strict_types=1);

namespace App\Seed;

use Migrations\BaseSeed;

/**
 * Base class for the seeds in config/Seeds.
 *
 * A seed only runs while its table is empty. The migrations plugin records which seeds have run, but databases
 * seeded by plugin versions before 5.0 have no such record and would otherwise get everything twice.
 */
abstract class StarterDataSeed extends BaseSeed
{
    /**
     * The table this seed fills.
     *
     * @return string
     */
    abstract protected function tableName(): string;

    /**
     * @inheritDoc
     */
    public function shouldExecute(): bool
    {
        return $this->fetchRow('SELECT 1 FROM ' . $this->tableName() . ' LIMIT 1') === false;
    }

    /**
     * Call this after inserting rows with fixed ids. PostgreSQL does not advance its id counter for those, so the
     * next record added in the app would fail with a duplicate id.
     *
     * @return void
     */
    protected function advanceIdCounter(): void
    {
        if ($this->getAdapter()->getAdapterType() !== 'pgsql') {
            return;
        }

        $table = $this->tableName();
        $this->execute("SELECT setval(pg_get_serial_sequence('{$table}', 'id'), (SELECT MAX(id) FROM {$table}))");
    }
}
