<?php

declare(strict_types=1);

namespace App\Application\CRM\FollowUp\Actions;

use App\Application\CRM\FollowUp\DTOs\FollowUpData;
use App\Domain\CRM\FollowUp\Entities\FollowUp;
use App\Domain\CRM\FollowUp\Repositories\FollowUpRepositoryInterface;
use App\Domain\CRM\FollowUp\Services\FollowUpDomainService;

class UpdateFollowUpAction
{
    public function __construct(
        private readonly FollowUpRepositoryInterface $repository,
        private readonly FollowUpDomainService $service,
    ) {}

    public function handle(int $id, FollowUpData $data): FollowUp
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
