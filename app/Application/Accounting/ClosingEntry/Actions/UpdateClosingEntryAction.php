<?php

declare(strict_types=1);

namespace App\Application\Accounting\ClosingEntry\Actions;

use App\Application\Accounting\ClosingEntry\DTOs\ClosingEntryData;
use App\Domain\Accounting\ClosingEntry\Entities\ClosingEntry;
use App\Domain\Accounting\ClosingEntry\Repositories\ClosingEntryRepositoryInterface;
use App\Domain\Accounting\ClosingEntry\Services\ClosingEntryDomainService;

class UpdateClosingEntryAction
{
    public function __construct(
        private readonly ClosingEntryRepositoryInterface $repository,
        private readonly ClosingEntryDomainService $service,
    ) {}

    public function handle(int $id, ClosingEntryData $data): ClosingEntry
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
