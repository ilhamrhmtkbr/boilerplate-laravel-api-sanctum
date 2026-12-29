<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\BankAccount\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel bank_accounts. Tambahkan cast dan relasi di sini. */
class BankAccountModel extends Model
{
    use SoftDeletes;

    protected $table = 'bank_accounts';

    /** @var list<string> */
    protected $fillable = ['name'];
}
