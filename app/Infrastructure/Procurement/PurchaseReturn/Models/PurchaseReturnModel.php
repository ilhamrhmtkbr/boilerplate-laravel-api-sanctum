<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\PurchaseReturn\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel purchase_returns. Tambahkan cast dan relasi di sini. */
class PurchaseReturnModel extends Model
{
    use SoftDeletes;

    protected $table = 'purchase_returns';

    /** @var list<string> */
    protected $fillable = ['name'];
}
