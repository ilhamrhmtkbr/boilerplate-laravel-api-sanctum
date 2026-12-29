<?php

declare(strict_types=1);

namespace App\Application\HRM\Payslip\Actions;

use App\Application\HRM\Payslip\DTOs\PayslipData;
use App\Domain\HRM\Payslip\Entities\Payslip;
use App\Domain\HRM\Payslip\Repositories\PayslipRepositoryInterface;
use App\Domain\HRM\Payslip\Services\PayslipDomainService;

class UpdatePayslipAction
{
    public function __construct(
        private readonly PayslipRepositoryInterface $repository,
        private readonly PayslipDomainService $service,
    ) {}

    public function handle(int $id, PayslipData $data): Payslip
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
