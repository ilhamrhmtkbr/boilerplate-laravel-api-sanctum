<?php

declare(strict_types=1);

namespace App\Domain\HRM\Training\Repositories;

use App\Domain\HRM\Training\Entities\Training;
use App\Domain\HRM\Training\Exceptions\TrainingNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface TrainingRepositoryInterface
{
    public function findById(int $id): ?Training;

    /** @throws TrainingNotFoundException */
    public function findOrFail(int $id): Training;

    public function save(Training $entity): Training;

    public function delete(Training $entity): void;
}
