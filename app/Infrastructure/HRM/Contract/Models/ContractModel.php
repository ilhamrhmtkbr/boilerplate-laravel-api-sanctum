<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Contract\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel contracts. Tambahkan cast dan relasi di sini. */
class ContractModel extends Model
{
    use SoftDeletes;

    protected $table = 'contracts';

    /** @var list<string> */
    protected $fillable = ['name'];
}
