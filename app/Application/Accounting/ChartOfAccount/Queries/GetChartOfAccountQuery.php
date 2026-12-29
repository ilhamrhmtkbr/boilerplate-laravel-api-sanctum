<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Queries;

final class GetChartOfAccountQuery
{
    public function __construct(
        public readonly int $id,
    ) {}
}
