<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\Customer\Persistence;

use App\Domain\Sales\Customer\Entities\Customer;
use App\Domain\Sales\Customer\Exceptions\CustomerNotFoundException;
use App\Domain\Sales\Customer\Repositories\CustomerRepositoryInterface;
use App\Infrastructure\Sales\Customer\Models\CustomerModel;

class EloquentCustomerRepository implements CustomerRepositoryInterface
{
    public function findById(int $id): ?Customer
    {
        $record = CustomerModel::query()->find($id);

        return $record === null ? null : CustomerMapper::toEntity($record);
    }

    public function findOrFail(int $id): Customer
    {
        return $this->findById($id) ?? throw CustomerNotFoundException::withId($id);
    }

    public function save(Customer $entity): Customer
    {
        $record = $entity->id() === null
            ? new CustomerModel
            : CustomerModel::query()->find($entity->id())
                ?? throw CustomerNotFoundException::withId($entity->id());

        $record->fill(CustomerMapper::toAttributes($entity))->save();

        return CustomerMapper::toEntity($record->refresh());
    }

    public function delete(Customer $entity): void
    {
        if ($entity->id() !== null) {
            CustomerModel::query()->find($entity->id())?->delete();
        }
    }
}
