<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Currency\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel currencies. Tambahkan cast dan relasi di sini. */
class CurrencyModel extends Model
{
    use SoftDeletes;

    protected $table = 'currencies';

    /** @var list<string> */
    protected $fillable = ['name'];
}
