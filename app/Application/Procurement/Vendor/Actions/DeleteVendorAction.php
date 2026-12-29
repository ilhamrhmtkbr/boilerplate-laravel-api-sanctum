<?php

declare(strict_types=1);

namespace App\Application\Procurement\Vendor\Actions;

use App\Domain\Procurement\Vendor\Repositories\VendorRepositoryInterface;
use App\Domain\Procurement\Vendor\Services\VendorDomainService;

class DeleteVendorAction
{
    public function __construct(
        private readonly VendorRepositoryInterface $repository,
        private readonly VendorDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
