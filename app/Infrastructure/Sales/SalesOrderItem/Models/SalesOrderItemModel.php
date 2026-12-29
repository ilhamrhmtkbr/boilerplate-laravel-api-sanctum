<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\SalesOrderItem\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel sales_order_items. Tambahkan cast dan relasi di sini. */
class SalesOrderItemModel extends Model
{
    use SoftDeletes;

    protected $table = 'sales_order_items';

    /** @var list<string> */
    protected $fillable = ['name'];
}
