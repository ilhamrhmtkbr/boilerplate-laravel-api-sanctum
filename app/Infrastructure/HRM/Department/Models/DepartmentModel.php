<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Department\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel departments. Tambahkan cast dan relasi di sini. */
class DepartmentModel extends Model
{
    use SoftDeletes;

    protected $table = 'departments';

    /** @var list<string> */
    protected $fillable = ['name'];
}
