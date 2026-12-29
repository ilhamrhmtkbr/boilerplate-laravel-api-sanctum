<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\ExpenseClaim\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel expense_claims. Tambahkan cast dan relasi di sini. */
class ExpenseClaimModel extends Model
{
    use SoftDeletes;

    protected $table = 'expense_claims';

    /** @var list<string> */
    protected $fillable = ['name'];
}
