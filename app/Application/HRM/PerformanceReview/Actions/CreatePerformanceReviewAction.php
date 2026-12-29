<?php

declare(strict_types=1);

namespace App\Application\HRM\PerformanceReview\Actions;

use App\Application\HRM\PerformanceReview\DTOs\PerformanceReviewData;
use App\Domain\HRM\PerformanceReview\Entities\PerformanceReview;
use App\Domain\HRM\PerformanceReview\Repositories\PerformanceReviewRepositoryInterface;
use App\Domain\HRM\PerformanceReview\Services\PerformanceReviewDomainService;

class CreatePerformanceReviewAction
{
    public function __construct(
        private readonly PerformanceReviewRepositoryInterface $repository,
        private readonly PerformanceReviewDomainService $service,
    ) {}

    public function handle(PerformanceReviewData $data): PerformanceReview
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
        $entity = PerformanceReview::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
