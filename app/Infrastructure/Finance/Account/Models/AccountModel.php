<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Account\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel accounts. Tambahkan cast dan relasi di sini. */
class AccountModel extends Model
{
    use SoftDeletes;

    protected $table = 'accounts';

    /** @var list<string> */
    protected $fillable = ['name'];
}
