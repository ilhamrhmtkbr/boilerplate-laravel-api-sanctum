<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\Customer\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel customers. Tambahkan cast dan relasi di sini. */
class CustomerModel extends Model
{
    use SoftDeletes;

    protected $table = 'customers';

    /** @var list<string> */
    protected $fillable = ['name'];
}
