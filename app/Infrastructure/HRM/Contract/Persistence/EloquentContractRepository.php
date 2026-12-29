<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Contract\Persistence;

use App\Domain\HRM\Contract\Entities\Contract;
use App\Domain\HRM\Contract\Exceptions\ContractNotFoundException;
use App\Domain\HRM\Contract\Repositories\ContractRepositoryInterface;
use App\Infrastructure\HRM\Contract\Models\ContractModel;

class EloquentContractRepository implements ContractRepositoryInterface
{
    public function findById(int $id): ?Contract
    {
        $record = ContractModel::query()->find($id);

        return $record === null ? null : ContractMapper::toEntity($record);
    }

    public function findOrFail(int $id): Contract
    {
        return $this->findById($id) ?? throw ContractNotFoundException::withId($id);
    }

    public function save(Contract $entity): Contract
    {
        $record = $entity->id() === null
            ? new ContractModel
            : ContractModel::query()->find($entity->id())
                ?? throw ContractNotFoundException::withId($entity->id());

        $record->fill(ContractMapper::toAttributes($entity))->save();

        return ContractMapper::toEntity($record->refresh());
    }

    public function delete(Contract $entity): void
    {
        if ($entity->id() !== null) {
            ContractModel::query()->find($entity->id())?->delete();
        }
    }
}
