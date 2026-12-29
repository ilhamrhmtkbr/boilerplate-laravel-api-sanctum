<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseReturn\Actions;

use App\Application\Procurement\PurchaseReturn\DTOs\PurchaseReturnData;
use App\Domain\Procurement\PurchaseReturn\Entities\PurchaseReturn;
use App\Domain\Procurement\PurchaseReturn\Repositories\PurchaseReturnRepositoryInterface;
use App\Domain\Procurement\PurchaseReturn\Services\PurchaseReturnDomainService;

class UpdatePurchaseReturnAction
{
    public function __construct(
        private readonly PurchaseReturnRepositoryInterface $repository,
        private readonly PurchaseReturnDomainService $service,
    ) {}

    public function handle(int $id, PurchaseReturnData $data): PurchaseReturn
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
