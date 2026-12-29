<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\Quotation\Persistence;

use App\Domain\Sales\Quotation\Entities\Quotation;
use App\Domain\Sales\Quotation\Exceptions\QuotationNotFoundException;
use App\Domain\Sales\Quotation\Repositories\QuotationRepositoryInterface;
use App\Infrastructure\Sales\Quotation\Models\QuotationModel;

class EloquentQuotationRepository implements QuotationRepositoryInterface
{
    public function findById(int $id): ?Quotation
    {
        $record = QuotationModel::query()->find($id);

        return $record === null ? null : QuotationMapper::toEntity($record);
    }

    public function findOrFail(int $id): Quotation
    {
        return $this->findById($id) ?? throw QuotationNotFoundException::withId($id);
    }

    public function save(Quotation $entity): Quotation
    {
        $record = $entity->id() === null
            ? new QuotationModel
            : QuotationModel::query()->find($entity->id())
                ?? throw QuotationNotFoundException::withId($entity->id());

        $record->fill(QuotationMapper::toAttributes($entity))->save();

        return QuotationMapper::toEntity($record->refresh());
    }

    public function delete(Quotation $entity): void
    {
        if ($entity->id() !== null) {
            QuotationModel::query()->find($entity->id())?->delete();
        }
    }
}
