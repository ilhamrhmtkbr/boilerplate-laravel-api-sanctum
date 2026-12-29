<?php

declare(strict_types=1);

namespace App\Application\Sales\Customer\Actions;

use App\Application\Sales\Customer\DTOs\CustomerData;
use App\Domain\Sales\Customer\Entities\Customer;
use App\Domain\Sales\Customer\Repositories\CustomerRepositoryInterface;
use App\Domain\Sales\Customer\Services\CustomerDomainService;

class UpdateCustomerAction
{
    public function __construct(
        private readonly CustomerRepositoryInterface $repository,
        private readonly CustomerDomainService $service,
    ) {}

    public function handle(int $id, CustomerData $data): Customer
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
