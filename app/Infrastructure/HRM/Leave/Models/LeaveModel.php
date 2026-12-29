<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Leave\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel leaves. Tambahkan cast dan relasi di sini. */
class LeaveModel extends Model
{
    use SoftDeletes;

    protected $table = 'leaves';

    /** @var list<string> */
    protected $fillable = ['name'];
}
