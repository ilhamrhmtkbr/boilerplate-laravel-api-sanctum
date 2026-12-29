<?php

declare(strict_types=1);

namespace App\Application\Procurement\Vendor\Actions;

use App\Domain\Procurement\Vendor\Entities\Vendor;
use App\Domain\Procurement\Vendor\Repositories\VendorRepositoryInterface;

class GetVendorAction
{
    public function __construct(
        private readonly VendorRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Vendor
    {
        return $this->repository->findOrFail($id);
    }
}
