<?php

declare(strict_types=1);

namespace App\Application\Project\Project\Actions;

use App\Domain\Project\Project\Entities\Project;
use App\Domain\Project\Project\Repositories\ProjectRepositoryInterface;

class GetProjectAction
{
    public function __construct(
        private readonly ProjectRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Project
    {
        return $this->repository->findOrFail($id);
    }
}
