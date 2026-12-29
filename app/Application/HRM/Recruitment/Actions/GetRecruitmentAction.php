<?php

declare(strict_types=1);

namespace App\Application\HRM\Recruitment\Actions;

use App\Domain\HRM\Recruitment\Entities\Recruitment;
use App\Domain\HRM\Recruitment\Repositories\RecruitmentRepositoryInterface;

class GetRecruitmentAction
{
    public function __construct(
        private readonly RecruitmentRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Recruitment
    {
        return $this->repository->findOrFail($id);
    }
}
