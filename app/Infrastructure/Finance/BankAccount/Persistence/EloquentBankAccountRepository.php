<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\BankAccount\Persistence;

use App\Domain\Finance\BankAccount\Entities\BankAccount;
use App\Domain\Finance\BankAccount\Exceptions\BankAccountNotFoundException;
use App\Domain\Finance\BankAccount\Repositories\BankAccountRepositoryInterface;
use App\Infrastructure\Finance\BankAccount\Models\BankAccountModel;

class EloquentBankAccountRepository implements BankAccountRepositoryInterface
{
    public function findById(int $id): ?BankAccount
    {
        $record = BankAccountModel::query()->find($id);

        return $record === null ? null : BankAccountMapper::toEntity($record);
    }

    public function findOrFail(int $id): BankAccount
    {
        return $this->findById($id) ?? throw BankAccountNotFoundException::withId($id);
    }

    public function save(BankAccount $entity): BankAccount
    {
        $record = $entity->id() === null
            ? new BankAccountModel
            : BankAccountModel::query()->find($entity->id())
                ?? throw BankAccountNotFoundException::withId($entity->id());

        $record->fill(BankAccountMapper::toAttributes($entity))->save();

        return BankAccountMapper::toEntity($record->refresh());
    }

    public function delete(BankAccount $entity): void
    {
        if ($entity->id() !== null) {
            BankAccountModel::query()->find($entity->id())?->delete();
        }
    }
}
