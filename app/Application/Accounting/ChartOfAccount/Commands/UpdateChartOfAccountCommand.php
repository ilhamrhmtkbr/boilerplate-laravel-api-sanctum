<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Commands;

use App\Application\Accounting\ChartOfAccount\DTOs\ChartOfAccountData;

final class UpdateChartOfAccountCommand
{
    public function __construct(
        public readonly int $id,
        public readonly ChartOfAccountData $data,
    ) {}
}
