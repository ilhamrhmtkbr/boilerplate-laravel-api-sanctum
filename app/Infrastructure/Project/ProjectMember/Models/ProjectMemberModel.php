<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\ProjectMember\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel project_members. Tambahkan cast dan relasi di sini. */
class ProjectMemberModel extends Model
{
    use SoftDeletes;

    protected $table = 'project_members';

    /** @var list<string> */
    protected $fillable = ['name'];
}
