<?php

declare(strict_types=1);

namespace App\Application\Accounting\ClosingEntry\Actions;

use App\Domain\Accounting\ClosingEntry\Entities\ClosingEntry;
use App\Domain\Accounting\ClosingEntry\Repositories\ClosingEntryRepositoryInterface;

class GetClosingEntryAction
{
    public function __construct(
        private readonly ClosingEntryRepositoryInterface $repository,
    ) {}

    public function handle(int $id): ClosingEntry
    {
        return $this->repository->findOrFail($id);
    }
}
