<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\Eloquent;

use Database\Factories\Accounting\ChartOfAccountFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChartOfAccount extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'chart_of_accounts';

    protected $fillable = ['name'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Model does not live under App\Models, so Laravel's default
    // convention-based factory resolution can't find it — point at it
    // explicitly instead.
    protected static function newFactory(): Factory
    {
        return ChartOfAccountFactory::new();
    }

    protected function createdAtFormatted(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->created_at?->translatedFormat('l, d F Y H:i')
        );
    }

    protected function updatedAtFormatted(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->updated_at?->translatedFormat('l, d F Y H:i')
        );
    }
}
