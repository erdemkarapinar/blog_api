<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $request->user();
        $isOwner = $user && $user->id === $this->user_id;

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'visibility' => $this->visibility,
            'tags' => $this->tags->pluck('name'),
            'categories' => $this->categories->pluck('name'),
            'media' => $this->media->map(function($m) {
                return [
                    'id' => $m->id,
                    'file_name' => $m->file_name,
                    'url' => $m->getUrl(),
                ];
            }),
            'owner' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'username' => $this->user->username ?? null,
            ],
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
