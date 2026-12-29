<?php

declare(strict_types=1);

namespace App\Application\Finance\Currency\Actions;

use App\Application\Finance\Currency\DTOs\CurrencyData;
use App\Domain\Finance\Currency\Entities\Currency;
use App\Domain\Finance\Currency\Repositories\CurrencyRepositoryInterface;
use App\Domain\Finance\Currency\Services\CurrencyDomainService;

class UpdateCurrencyAction
{
    public function __construct(
        private readonly CurrencyRepositoryInterface $repository,
        private readonly CurrencyDomainService $service,
    ) {}

    public function handle(int $id, CurrencyData $data): Currency
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
