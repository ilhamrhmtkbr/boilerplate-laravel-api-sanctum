<?php

declare(strict_types=1);

namespace App\Application\Sales\Customer\Actions;

use App\Domain\Sales\Customer\Entities\Customer;
use App\Domain\Sales\Customer\Repositories\CustomerRepositoryInterface;

class GetCustomerAction
{
    public function __construct(
        private readonly CustomerRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Customer
    {
        return $this->repository->findOrFail($id);
    }
}
