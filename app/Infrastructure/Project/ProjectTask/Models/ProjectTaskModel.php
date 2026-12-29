<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\ProjectTask\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel project_tasks. Tambahkan cast dan relasi di sini. */
class ProjectTaskModel extends Model
{
    use SoftDeletes;

    protected $table = 'project_tasks';

    /** @var list<string> */
    protected $fillable = ['name'];
}
