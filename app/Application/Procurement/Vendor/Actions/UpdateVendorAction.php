<?php

declare(strict_types=1);

namespace App\Application\Procurement\Vendor\Actions;

use App\Application\Procurement\Vendor\DTOs\VendorData;
use App\Domain\Procurement\Vendor\Entities\Vendor;
use App\Domain\Procurement\Vendor\Repositories\VendorRepositoryInterface;
use App\Domain\Procurement\Vendor\Services\VendorDomainService;

class UpdateVendorAction
{
    public function __construct(
        private readonly VendorRepositoryInterface $repository,
        private readonly VendorDomainService $service,
    ) {}

    public function handle(int $id, VendorData $data): Vendor
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
