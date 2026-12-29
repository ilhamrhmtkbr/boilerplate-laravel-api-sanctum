<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\ProjectMilestone\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel project_milestones. Tambahkan cast dan relasi di sini. */
class ProjectMilestoneModel extends Model
{
    use SoftDeletes;

    protected $table = 'project_milestones';

    /** @var list<string> */
    protected $fillable = ['name'];
}
