<?php

declare(strict_types=1);

namespace App\Application\HRM\Recruitment\Actions;

use App\Application\HRM\Recruitment\DTOs\RecruitmentData;
use App\Domain\HRM\Recruitment\Entities\Recruitment;
use App\Domain\HRM\Recruitment\Repositories\RecruitmentRepositoryInterface;
use App\Domain\HRM\Recruitment\Services\RecruitmentDomainService;

class UpdateRecruitmentAction
{
    public function __construct(
        private readonly RecruitmentRepositoryInterface $repository,
        private readonly RecruitmentDomainService $service,
    ) {}

    public function handle(int $id, RecruitmentData $data): Recruitment
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
