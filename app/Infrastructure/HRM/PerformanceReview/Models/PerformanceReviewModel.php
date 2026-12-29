<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\PerformanceReview\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel performance_reviews. Tambahkan cast dan relasi di sini. */
class PerformanceReviewModel extends Model
{
    use SoftDeletes;

    protected $table = 'performance_reviews';

    /** @var list<string> */
    protected $fillable = ['name'];
}
