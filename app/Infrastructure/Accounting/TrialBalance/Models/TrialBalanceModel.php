<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\TrialBalance\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel trial_balances. Tambahkan cast dan relasi di sini. */
class TrialBalanceModel extends Model
{
    use SoftDeletes;

    protected $table = 'trial_balances';

    /** @var list<string> */
    protected $fillable = ['name'];
}
