<?php

declare(strict_types=1);

namespace App\Domain\HRM\Contract\Repositories;

use App\Domain\HRM\Contract\Entities\Contract;
use App\Domain\HRM\Contract\Exceptions\ContractNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface ContractRepositoryInterface
{
    public function findById(int $id): ?Contract;

    /** @throws ContractNotFoundException */
    public function findOrFail(int $id): Contract;

    public function save(Contract $entity): Contract;

    public function delete(Contract $entity): void;
}
