<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectTask\Actions;

use App\Domain\Project\ProjectTask\Entities\ProjectTask;
use App\Domain\Project\ProjectTask\Repositories\ProjectTaskRepositoryInterface;

class GetProjectTaskAction
{
    public function __construct(
        private readonly ProjectTaskRepositoryInterface $repository,
    ) {}

    public function handle(int $id): ProjectTask
    {
        return $this->repository->findOrFail($id);
    }
}
