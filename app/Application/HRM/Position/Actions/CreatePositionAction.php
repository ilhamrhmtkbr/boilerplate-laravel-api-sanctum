<?php

declare(strict_types=1);

namespace App\Application\HRM\Position\Actions;

use App\Application\HRM\Position\DTOs\PositionData;
use App\Domain\HRM\Position\Entities\Position;
use App\Domain\HRM\Position\Repositories\PositionRepositoryInterface;
use App\Domain\HRM\Position\Services\PositionDomainService;

class CreatePositionAction
{
    public function __construct(
        private readonly PositionRepositoryInterface $repository,
        private readonly PositionDomainService $service,
    ) {}

    public function handle(PositionData $data): Position
    {
        // CRUD satu tabel tidak butuh transaksi. Kalau nanti Action ini menulis ke
        // beberapa tabel, bungkus supaya semuanya tersimpan atau batal bersama:
        //
        //   return DB::transaction(function () use ($data) {
        //       $header = $this->repository->save(...);   // tabel 1
        //       $this->details->saveFor($header, ...);    // tabel 2
        //       return $header;
        //   });
        //
        // (tambahkan: use Illuminate\Support\Facades\DB;)
        $entity = Position::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
