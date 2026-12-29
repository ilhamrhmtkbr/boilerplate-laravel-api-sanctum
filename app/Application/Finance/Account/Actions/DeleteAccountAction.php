<?php

declare(strict_types=1);

namespace App\Application\Finance\Account\Actions;

use App\Domain\Finance\Account\Repositories\AccountRepositoryInterface;
use App\Domain\Finance\Account\Services\AccountDomainService;

class DeleteAccountAction
{
    public function __construct(
        private readonly AccountRepositoryInterface $repository,
        private readonly AccountDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
