<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\FiscalYear\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel fiscal_years. Tambahkan cast dan relasi di sini. */
class FiscalYearModel extends Model
{
    use SoftDeletes;

    protected $table = 'fiscal_years';

    /** @var list<string> */
    protected $fillable = ['name'];
}
