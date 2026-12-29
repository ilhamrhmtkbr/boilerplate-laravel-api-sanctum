<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Account\Persistence;

use App\Domain\Finance\Account\Entities\Account;
use App\Domain\Finance\Account\Exceptions\AccountNotFoundException;
use App\Domain\Finance\Account\Repositories\AccountRepositoryInterface;
use App\Infrastructure\Finance\Account\Models\AccountModel;

class EloquentAccountRepository implements AccountRepositoryInterface
{
    public function findById(int $id): ?Account
    {
        $record = AccountModel::query()->find($id);

        return $record === null ? null : AccountMapper::toEntity($record);
    }

    public function findOrFail(int $id): Account
    {
        return $this->findById($id) ?? throw AccountNotFoundException::withId($id);
    }

    public function save(Account $entity): Account
    {
        $record = $entity->id() === null
            ? new AccountModel
            : AccountModel::query()->find($entity->id())
                ?? throw AccountNotFoundException::withId($entity->id());

        $record->fill(AccountMapper::toAttributes($entity))->save();

        return AccountMapper::toEntity($record->refresh());
    }

    public function delete(Account $entity): void
    {
        if ($entity->id() !== null) {
            AccountModel::query()->find($entity->id())?->delete();
        }
    }
}
