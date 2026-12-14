<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SkmResponse extends Model
{
    protected $fillable = ['user_id', 'answers', 'comment', 'year', 'quarter'];

    protected $casts = [
        'answers' => 'array',
        'year' => 'integer',
        'quarter' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForPeriod(Builder $query, ?int $year, ?int $quarter): Builder
    {
        return $query
            ->when($year, fn (Builder $q) => $q->where('year', $year))
            ->when($quarter, fn (Builder $q) => $q->where('quarter', $quarter));
    }
}
