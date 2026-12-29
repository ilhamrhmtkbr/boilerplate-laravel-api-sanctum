<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Employee\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel employees. Tambahkan cast dan relasi di sini. */
class EmployeeModel extends Model
{
    use SoftDeletes;

    protected $table = 'employees';

    /** @var list<string> */
    protected $fillable = ['name'];
}
