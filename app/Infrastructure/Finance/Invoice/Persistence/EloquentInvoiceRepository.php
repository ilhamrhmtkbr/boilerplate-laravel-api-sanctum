<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Invoice\Persistence;

use App\Domain\Finance\Invoice\Entities\Invoice;
use App\Domain\Finance\Invoice\Exceptions\InvoiceNotFoundException;
use App\Domain\Finance\Invoice\Repositories\InvoiceRepositoryInterface;
use App\Infrastructure\Finance\Invoice\Models\InvoiceModel;

class EloquentInvoiceRepository implements InvoiceRepositoryInterface
{
    public function findById(int $id): ?Invoice
    {
        $record = InvoiceModel::query()->find($id);

        return $record === null ? null : InvoiceMapper::toEntity($record);
    }

    public function findOrFail(int $id): Invoice
    {
        return $this->findById($id) ?? throw InvoiceNotFoundException::withId($id);
    }

    public function save(Invoice $entity): Invoice
    {
        $record = $entity->id() === null
            ? new InvoiceModel
            : InvoiceModel::query()->find($entity->id())
                ?? throw InvoiceNotFoundException::withId($entity->id());

        $record->fill(InvoiceMapper::toAttributes($entity))->save();

        return InvoiceMapper::toEntity($record->refresh());
    }

    public function delete(Invoice $entity): void
    {
        if ($entity->id() !== null) {
            InvoiceModel::query()->find($entity->id())?->delete();
        }
    }
}
