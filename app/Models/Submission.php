<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Submission extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'email', 'subject', 'message', 'is_reviewed'];

    protected $attributes = ['is_reviewed' => false];

    protected function casts(): array
    {
        return ['is_reviewed' => 'boolean'];
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    #[Scope]
    protected function reviewed(Builder $query, bool $isReviewed = true): void
    {
        $query->where('is_reviewed', $isReviewed);
    }
}
