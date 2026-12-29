<?php

declare(strict_types=1);

namespace App\Application\Finance\BankAccount\Actions;

use App\Domain\Finance\BankAccount\Repositories\BankAccountRepositoryInterface;
use App\Domain\Finance\BankAccount\Services\BankAccountDomainService;

class DeleteBankAccountAction
{
    public function __construct(
        private readonly BankAccountRepositoryInterface $repository,
        private readonly BankAccountDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
