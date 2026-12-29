<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\SalesReturn\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel sales_returns. Tambahkan cast dan relasi di sini. */
class SalesReturnModel extends Model
{
    use SoftDeletes;

    protected $table = 'sales_returns';

    /** @var list<string> */
    protected $fillable = ['name'];
}
