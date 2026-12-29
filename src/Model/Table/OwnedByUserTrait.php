<?php
declare(strict_types=1);

namespace App\Model\Table;

/**
 * For tables whose rows belong to a user through a `user_id` column.
 */
trait OwnedByUserTrait
{
    /**
     * @param int $id Primary key of the record.
     * @param int $userId User to check.
     * @return bool True when the record exists and belongs to the user.
     */
    public function isOwnedBy(int $id, int $userId): bool
    {
        return $this->exists(['id' => $id, 'user_id' => $userId]);
    }
}
