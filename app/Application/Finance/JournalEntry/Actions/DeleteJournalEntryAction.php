<?php

declare(strict_types=1);

namespace App\Application\Finance\JournalEntry\Actions;

use App\Domain\Finance\JournalEntry\Repositories\JournalEntryRepositoryInterface;
use App\Domain\Finance\JournalEntry\Services\JournalEntryDomainService;

class DeleteJournalEntryAction
{
    public function __construct(
        private readonly JournalEntryRepositoryInterface $repository,
        private readonly JournalEntryDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
