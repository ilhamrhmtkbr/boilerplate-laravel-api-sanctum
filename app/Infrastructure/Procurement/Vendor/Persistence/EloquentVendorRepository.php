<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\Vendor\Persistence;

use App\Domain\Procurement\Vendor\Entities\Vendor;
use App\Domain\Procurement\Vendor\Exceptions\VendorNotFoundException;
use App\Domain\Procurement\Vendor\Repositories\VendorRepositoryInterface;
use App\Infrastructure\Procurement\Vendor\Models\VendorModel;

class EloquentVendorRepository implements VendorRepositoryInterface
{
    public function findById(int $id): ?Vendor
    {
        $record = VendorModel::query()->find($id);

        return $record === null ? null : VendorMapper::toEntity($record);
    }

    public function findOrFail(int $id): Vendor
    {
        return $this->findById($id) ?? throw VendorNotFoundException::withId($id);
    }

    public function save(Vendor $entity): Vendor
    {
        $record = $entity->id() === null
            ? new VendorModel
            : VendorModel::query()->find($entity->id())
                ?? throw VendorNotFoundException::withId($entity->id());

        $record->fill(VendorMapper::toAttributes($entity))->save();

        return VendorMapper::toEntity($record->refresh());
    }

    public function delete(Vendor $entity): void
    {
        if ($entity->id() !== null) {
            VendorModel::query()->find($entity->id())?->delete();
        }
    }
}
