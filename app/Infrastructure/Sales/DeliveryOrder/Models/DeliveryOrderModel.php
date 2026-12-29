<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\DeliveryOrder\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel delivery_orders. Tambahkan cast dan relasi di sini. */
class DeliveryOrderModel extends Model
{
    use SoftDeletes;

    protected $table = 'delivery_orders';

    /** @var list<string> */
    protected $fillable = ['name'];
}
