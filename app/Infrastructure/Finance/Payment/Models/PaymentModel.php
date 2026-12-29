<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Payment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel payments. Tambahkan cast dan relasi di sini. */
class PaymentModel extends Model
{
    use SoftDeletes;

    protected $table = 'payments';

    /** @var list<string> */
    protected $fillable = ['name'];
}
