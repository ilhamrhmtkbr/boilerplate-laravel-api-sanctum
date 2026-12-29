<?php

declare(strict_types=1);

namespace App\Application\HRM\Training\Actions;

use App\Application\HRM\Training\DTOs\TrainingData;
use App\Domain\HRM\Training\Entities\Training;
use App\Domain\HRM\Training\Repositories\TrainingRepositoryInterface;
use App\Domain\HRM\Training\Services\TrainingDomainService;

class UpdateTrainingAction
{
    public function __construct(
        private readonly TrainingRepositoryInterface $repository,
        private readonly TrainingDomainService $service,
    ) {}

    public function handle(int $id, TrainingData $data): Training
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
