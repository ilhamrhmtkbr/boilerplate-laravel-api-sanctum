<?php

declare(strict_types=1);

namespace App\Application\Finance\JournalEntry\Actions;

use App\Application\Finance\JournalEntry\DTOs\JournalEntryData;
use App\Domain\Finance\JournalEntry\Entities\JournalEntry;
use App\Domain\Finance\JournalEntry\Repositories\JournalEntryRepositoryInterface;
use App\Domain\Finance\JournalEntry\Services\JournalEntryDomainService;

class UpdateJournalEntryAction
{
    public function __construct(
        private readonly JournalEntryRepositoryInterface $repository,
        private readonly JournalEntryDomainService $service,
    ) {}

    public function handle(int $id, JournalEntryData $data): JournalEntry
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
