<?php

declare(strict_types=1);

namespace App\Application\Sales\Customer\Actions;

use App\Domain\Sales\Customer\Repositories\CustomerRepositoryInterface;
use App\Domain\Sales\Customer\Services\CustomerDomainService;

class DeleteCustomerAction
{
    public function __construct(
        private readonly CustomerRepositoryInterface $repository,
        private readonly CustomerDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
