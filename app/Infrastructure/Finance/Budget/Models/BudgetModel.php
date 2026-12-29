<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Budget\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel budgets. Tambahkan cast dan relasi di sini. */
class BudgetModel extends Model
{
    use SoftDeletes;

    protected $table = 'budgets';

    /** @var list<string> */
    protected $fillable = ['name'];
}
