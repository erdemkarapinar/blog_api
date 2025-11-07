<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tag;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class TagController extends Controller
{

    use AuthorizesRequests;
    public function store(StoreTagRequest $request)
    {
        $validated = $request->validated();

        $tag = Tag::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?? \Str::slug($validated['name']),
            'user_id' => auth()->id(),
        ]);

        return response()->json($tag);
    }

    public function show(Tag $tags)
    {
        $tags = Tag::where('user_id', auth()->id())->get();

        return response()->json($tags);
    }

    public function update(UpdateTagRequest $request, Tag $tag)
    {
         $validated = $request->validated();

         if ($tag->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $tag->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?? \Str::slug($validated['name']),
        ]);

        return response()->json($tag);
    }
}
