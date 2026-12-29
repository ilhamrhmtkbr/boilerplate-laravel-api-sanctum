<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\Vendor\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel vendors. Tambahkan cast dan relasi di sini. */
class VendorModel extends Model
{
    use SoftDeletes;

    protected $table = 'vendors';

    /** @var list<string> */
    protected $fillable = ['name'];
}
