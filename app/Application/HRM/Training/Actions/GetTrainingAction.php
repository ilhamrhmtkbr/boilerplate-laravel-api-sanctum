<?php

declare(strict_types=1);

namespace App\Application\HRM\Training\Actions;

use App\Domain\HRM\Training\Entities\Training;
use App\Domain\HRM\Training\Repositories\TrainingRepositoryInterface;

class GetTrainingAction
{
    public function __construct(
        private readonly TrainingRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Training
    {
        return $this->repository->findOrFail($id);
    }
}
