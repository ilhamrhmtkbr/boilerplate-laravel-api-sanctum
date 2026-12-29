<?php

declare(strict_types=1);

namespace App\Application\CRM\Activity\Actions;

use App\Application\CRM\Activity\DTOs\ActivityData;
use App\Domain\CRM\Activity\Entities\Activity;
use App\Domain\CRM\Activity\Repositories\ActivityRepositoryInterface;
use App\Domain\CRM\Activity\Services\ActivityDomainService;

class UpdateActivityAction
{
    public function __construct(
        private readonly ActivityRepositoryInterface $repository,
        private readonly ActivityDomainService $service,
    ) {}

    public function handle(int $id, ActivityData $data): Activity
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
