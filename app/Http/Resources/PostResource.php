<?php

namespace App\Http\Resources;

use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'is_published' => $this->is_published,
            'category' => $this->whenLoaded('category', fn (): ?array => $this->category
                ? ['id' => $this->category->id, 'name' => $this->category->name] : null),
            'tags' => $this->whenLoaded('tags', fn (): array => $this->tags->map(
                fn (Tag $tag): array => ['id' => $tag->id, 'name' => $tag->name],
            )->all()),
            'comments_count' => $this->whenCounted('comments'),
            'comments' => CommentResource::collection($this->whenLoaded('comments')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'deleted_at' => $this->deleted_at?->toIso8601String(),
        ];
    }
}