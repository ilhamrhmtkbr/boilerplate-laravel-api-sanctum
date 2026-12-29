<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Position\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel positions. Tambahkan cast dan relasi di sini. */
class PositionModel extends Model
{
    use SoftDeletes;

    protected $table = 'positions';

    /** @var list<string> */
    protected $fillable = ['name'];
}
