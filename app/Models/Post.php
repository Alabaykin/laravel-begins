<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class Post extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'content', 'is_published', 'category_id'];

    protected $attributes = ['is_published' => false];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'created_at' => 'datetime'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    #[Scope]
    protected function published(Builder $query, bool $isPublished = true): void
    {
        $query->where('is_published', $isPublished);
    }

    #[Scope]
    protected function recent(Builder $query, int $days = 7): void
    {
        $query->where('created_at', '>=', now()->subDays($days));
    }

    /** @param array{status?: string|null, recent?: bool|string|null, category?: int|string|null, trash?: bool|string|null} $filters */
    #[Scope]
    protected function filtered(Builder $query, array $filters): void
    {
        if (! empty($filters['status'])) {
            $query->published($filters['status'] === 'published');
        }
        if (! empty($filters['recent'])) {
            $query->recent();
        }
        if (! empty($filters['category'])) {
            $query->whereBelongsTo(Category::findOrFail($filters['category']));
        }
        if (! empty($filters['trash'])) {
            $query->onlyTrashed();
        }
    }

    /**
     * @param array{title?: string, content?: string, is_published?: bool|int|string,
     *     category_id?: int|string|null, new_category?: string|null,
     *     tags?: array<int, int|string>|null, new_tags?: string|null} $attributes
     */
    public function saveWithRelations(array $attributes): void
    {
        DB::transaction(function () use ($attributes): void {
            if (! empty($attributes['new_category'])) {
                $category = Category::firstOrCreate(['name' => trim($attributes['new_category'])]);
                $attributes['category_id'] = $category->id;
            }

            $this->fill(Arr::only($attributes, $this->getFillable()));
            $this->save();

            if (array_key_exists('tags', $attributes) || ! empty($attributes['new_tags'])) {
                $tagIds = array_key_exists('tags', $attributes)
                    ? ($attributes['tags'] ?? [])
                    : $this->tags()->pluck('tags.id')->all();

                foreach (explode(',', $attributes['new_tags'] ?? '') as $name) {
                    $name = trim($name);
                    if ($name !== '') {
                        $tagIds[] = Tag::firstOrCreate(['name' => $name])->id;
                    }
                }

                $this->tags()->sync(array_unique($tagIds));
            }
        });
    }
}
