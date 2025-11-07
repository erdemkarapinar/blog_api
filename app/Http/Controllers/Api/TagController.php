<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tag;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use App\Http\Resources\TagResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class TagController extends Controller
{

    use AuthorizesRequests;

    public function index(Request $request)
    {   
        $filters = $request->all();
        
        $query = Tag::with(['user'])
            ->where('user_id', auth()->id());

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                  ->orWhere('slug', 'like', "%$s%");
            });
        }


         if (!empty($filters['tags'])) {
            $query->withAnyTags([$filters['tags']]);
        }

        $tags = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'data' => TagResource::collection($tags),
            'meta' => [
                'current_page' => $tags->currentPage(),
                'last_page' => $tags->lastPage(),
                'per_page' => $tags->perPage(),
                'total' => $tags->total(),
            ]
        ]);
    }   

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

    public function show(Tag $tag)
    {
        $tags = Tag::where('user_id', auth()->id())->get();
        return response()->json($tag);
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

    public function publicListByUser($slug)
    {
        $user = \App\Models\User::where('slug', $slug)->firstOrFail();

        $query = Tag::with(['user'])
            ->where('user_id', $user->id)
            ->orWhere('name', 'public_list');

        $tags = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'data' => TagResource::collection($tags),
            'meta' => [
                'current_page' => $tags->currentPage(),
                'last_page' => $tags->lastPage(),
                'per_page' => $tags->perPage(),
                'total' => $tags->total(),
            ]
        ]);
    }

}
