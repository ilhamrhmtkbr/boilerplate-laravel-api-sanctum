<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Training\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel trainings. Tambahkan cast dan relasi di sini. */
class TrainingModel extends Model
{
    use SoftDeletes;

    protected $table = 'trainings';

    /** @var list<string> */
    protected $fillable = ['name'];
}
