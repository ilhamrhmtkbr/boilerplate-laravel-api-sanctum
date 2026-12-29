<?php

declare(strict_types=1);

namespace App\Domain\Procurement\VendorEvaluation\Repositories;

use App\Domain\Procurement\VendorEvaluation\Entities\VendorEvaluation;
use App\Domain\Procurement\VendorEvaluation\Exceptions\VendorEvaluationNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface VendorEvaluationRepositoryInterface
{
    public function findById(int $id): ?VendorEvaluation;

    /** @throws VendorEvaluationNotFoundException */
    public function findOrFail(int $id): VendorEvaluation;

    public function save(VendorEvaluation $entity): VendorEvaluation;

    public function delete(VendorEvaluation $entity): void;
}
