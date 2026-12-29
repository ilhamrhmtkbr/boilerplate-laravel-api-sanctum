<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Invoice\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel invoices. Tambahkan cast dan relasi di sini. */
class InvoiceModel extends Model
{
    use SoftDeletes;

    protected $table = 'invoices';

    /** @var list<string> */
    protected $fillable = ['name'];
}
