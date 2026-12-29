<?php

declare(strict_types=1);

namespace App\Application\CRM\Contact\Actions;

use App\Domain\CRM\Contact\Repositories\ContactRepositoryInterface;
use App\Domain\CRM\Contact\Services\ContactDomainService;

class DeleteContactAction
{
    public function __construct(
        private readonly ContactRepositoryInterface $repository,
        private readonly ContactDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
