<?php

declare(strict_types=1);

namespace App\Application\Sales\PriceList\Actions;

use App\Domain\Sales\PriceList\Repositories\PriceListRepositoryInterface;
use App\Domain\Sales\PriceList\Services\PriceListDomainService;

class DeletePriceListAction
{
    public function __construct(
        private readonly PriceListRepositoryInterface $repository,
        private readonly PriceListDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
