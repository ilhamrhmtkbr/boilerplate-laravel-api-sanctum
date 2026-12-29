<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\PurchaseRequest\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel purchase_requests. Tambahkan cast dan relasi di sini. */
class PurchaseRequestModel extends Model
{
    use SoftDeletes;

    protected $table = 'purchase_requests';

    /** @var list<string> */
    protected $fillable = ['name'];
}
