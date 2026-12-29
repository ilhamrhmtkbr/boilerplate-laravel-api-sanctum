<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseRequest\Actions;

use App\Application\Procurement\PurchaseRequest\DTOs\PurchaseRequestData;
use App\Domain\Procurement\PurchaseRequest\Entities\PurchaseRequest;
use App\Domain\Procurement\PurchaseRequest\Repositories\PurchaseRequestRepositoryInterface;
use App\Domain\Procurement\PurchaseRequest\Services\PurchaseRequestDomainService;

class UpdatePurchaseRequestAction
{
    public function __construct(
        private readonly PurchaseRequestRepositoryInterface $repository,
        private readonly PurchaseRequestDomainService $service,
    ) {}

    public function handle(int $id, PurchaseRequestData $data): PurchaseRequest
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
