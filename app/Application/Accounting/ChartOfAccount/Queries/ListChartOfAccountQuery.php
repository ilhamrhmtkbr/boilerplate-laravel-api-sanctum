<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Queries;

use App\Application\Shared\DTOs\ListCriteria;

final class ListChartOfAccountQuery
{
    public function __construct(
        public readonly ListCriteria $criteria,
    ) {}
}
