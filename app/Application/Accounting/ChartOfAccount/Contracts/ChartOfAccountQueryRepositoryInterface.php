<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Contracts;

use Illuminate\Pagination\LengthAwarePaginator;

interface ChartOfAccountQueryRepositoryInterface
{
    /**
     * @return LengthAwarePaginator<int, array<string, mixed>>
     */
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    /**
     * @return array<string, mixed>
     */
    public function findOrFail(int $id): array;
}
