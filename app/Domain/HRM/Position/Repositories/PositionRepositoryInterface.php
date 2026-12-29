<?php

declare(strict_types=1);

namespace App\Domain\HRM\Position\Repositories;

use App\Domain\HRM\Position\Entities\Position;
use App\Domain\HRM\Position\Exceptions\PositionNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface PositionRepositoryInterface
{
    public function findById(int $id): ?Position;

    /** @throws PositionNotFoundException */
    public function findOrFail(int $id): Position;

    public function save(Position $entity): Position;

    public function delete(Position $entity): void;
}
