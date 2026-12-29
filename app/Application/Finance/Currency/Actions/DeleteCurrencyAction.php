<?php

declare(strict_types=1);

namespace App\Application\Finance\Currency\Actions;

use App\Domain\Finance\Currency\Repositories\CurrencyRepositoryInterface;
use App\Domain\Finance\Currency\Services\CurrencyDomainService;

class DeleteCurrencyAction
{
    public function __construct(
        private readonly CurrencyRepositoryInterface $repository,
        private readonly CurrencyDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
