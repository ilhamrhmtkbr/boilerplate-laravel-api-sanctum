<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\CostCenter\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel cost_centers. Tambahkan cast dan relasi di sini. */
class CostCenterModel extends Model
{
    use SoftDeletes;

    protected $table = 'cost_centers';

    /** @var list<string> */
    protected $fillable = ['name'];
}
