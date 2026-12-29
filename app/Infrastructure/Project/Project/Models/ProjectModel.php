<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\Project\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel projects. Tambahkan cast dan relasi di sini. */
class ProjectModel extends Model
{
    use SoftDeletes;

    protected $table = 'projects';

    /** @var list<string> */
    protected $fillable = ['name'];
}
