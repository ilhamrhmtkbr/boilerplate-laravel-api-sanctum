<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\ProjectTimesheet\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel project_timesheets. Tambahkan cast dan relasi di sini. */
class ProjectTimesheetModel extends Model
{
    use SoftDeletes;

    protected $table = 'project_timesheets';

    /** @var list<string> */
    protected $fillable = ['name'];
}
