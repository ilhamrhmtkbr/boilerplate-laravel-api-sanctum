<?php

declare(strict_types=1);

namespace App\Application\HRM\Training\Actions;

use App\Domain\HRM\Training\Repositories\TrainingRepositoryInterface;
use App\Domain\HRM\Training\Services\TrainingDomainService;

class DeleteTrainingAction
{
    public function __construct(
        private readonly TrainingRepositoryInterface $repository,
        private readonly TrainingDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
