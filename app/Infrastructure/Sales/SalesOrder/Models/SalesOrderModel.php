<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\SalesOrder\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel sales_orders. Tambahkan cast dan relasi di sini. */
class SalesOrderModel extends Model
{
    use SoftDeletes;

    protected $table = 'sales_orders';

    /** @var list<string> */
    protected $fillable = ['name'];
}
