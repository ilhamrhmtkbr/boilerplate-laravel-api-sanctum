<?php

declare(strict_types=1);

namespace App\Application\Finance\JournalEntry\Actions;

use App\Domain\Finance\JournalEntry\Entities\JournalEntry;
use App\Domain\Finance\JournalEntry\Repositories\JournalEntryRepositoryInterface;

class GetJournalEntryAction
{
    public function __construct(
        private readonly JournalEntryRepositoryInterface $repository,
    ) {}

    public function handle(int $id): JournalEntry
    {
        return $this->repository->findOrFail($id);
    }
}
