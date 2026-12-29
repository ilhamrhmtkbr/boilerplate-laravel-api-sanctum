<?php

declare(strict_types=1);

namespace App\Application\Accounting\ClosingEntry\Actions;

use App\Domain\Accounting\ClosingEntry\Repositories\ClosingEntryRepositoryInterface;
use App\Domain\Accounting\ClosingEntry\Services\ClosingEntryDomainService;

class DeleteClosingEntryAction
{
    public function __construct(
        private readonly ClosingEntryRepositoryInterface $repository,
        private readonly ClosingEntryDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
