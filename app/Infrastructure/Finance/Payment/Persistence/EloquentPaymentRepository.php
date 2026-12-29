<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Payment\Persistence;

use App\Domain\Finance\Payment\Entities\Payment;
use App\Domain\Finance\Payment\Exceptions\PaymentNotFoundException;
use App\Domain\Finance\Payment\Repositories\PaymentRepositoryInterface;
use App\Infrastructure\Finance\Payment\Models\PaymentModel;

class EloquentPaymentRepository implements PaymentRepositoryInterface
{
    public function findById(int $id): ?Payment
    {
        $record = PaymentModel::query()->find($id);

        return $record === null ? null : PaymentMapper::toEntity($record);
    }

    public function findOrFail(int $id): Payment
    {
        return $this->findById($id) ?? throw PaymentNotFoundException::withId($id);
    }

    public function save(Payment $entity): Payment
    {
        $record = $entity->id() === null
            ? new PaymentModel
            : PaymentModel::query()->find($entity->id())
                ?? throw PaymentNotFoundException::withId($entity->id());

        $record->fill(PaymentMapper::toAttributes($entity))->save();

        return PaymentMapper::toEntity($record->refresh());
    }

    public function delete(Payment $entity): void
    {
        if ($entity->id() !== null) {
            PaymentModel::query()->find($entity->id())?->delete();
        }
    }
}
