<?php

declare(strict_types=1);

namespace App\Domain\Sales\Customer\Repositories;

use App\Domain\Sales\Customer\Entities\Customer;
use App\Domain\Sales\Customer\Exceptions\CustomerNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface CustomerRepositoryInterface
{
    public function findById(int $id): ?Customer;

    /** @throws CustomerNotFoundException */
    public function findOrFail(int $id): Customer;

    public function save(Customer $entity): Customer;

    public function delete(Customer $entity): void;
}
