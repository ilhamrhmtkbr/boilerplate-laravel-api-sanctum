<?php

declare(strict_types=1);

namespace App\Application\Sales\SalesReturn\Actions;

use App\Application\Sales\SalesReturn\DTOs\SalesReturnData;
use App\Domain\Sales\SalesReturn\Entities\SalesReturn;
use App\Domain\Sales\SalesReturn\Repositories\SalesReturnRepositoryInterface;
use App\Domain\Sales\SalesReturn\Services\SalesReturnDomainService;

class UpdateSalesReturnAction
{
    public function __construct(
        private readonly SalesReturnRepositoryInterface $repository,
        private readonly SalesReturnDomainService $service,
    ) {}

    public function handle(int $id, SalesReturnData $data): SalesReturn
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
