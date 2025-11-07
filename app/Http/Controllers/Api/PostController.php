<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StorePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PostController extends Controller
{   
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $filters = $request->input('filter', []);

        $query = Post::with(['categories','tags','media','user'])
            ->where('user_id', auth()->id());

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $query->where(function($q) use ($s) {
                $q->where('title', 'like', "%$s%")
                  ->orWhere('description', 'like', "%$s%");
            });
        }

        if (!empty($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }

        if (!empty($filters['tag'])) {
            $query->withAnyTags([$filters['tag']]);
        }

        if (!empty($filters['category_id'])) {
            $query->whereHas('categories', function ($q) use ($filters) {
                $q->where('categories.id', $filters['category_id']);
            });
        }

        $posts = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'data' => PostResource::collection($posts),
            'meta' => [
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage(),
                'per_page' => $posts->perPage(),
                'total' => $posts->total(),
            ]
        ]);
    }


    public function store(StorePostRequest $request)
    {
        $data = $request->only(['title','description','visibility']);
        $data['user_id'] = auth()->id();
        $post = Post::create($data);

        if ($request->filled('tags')) {
            $tags = array_map('trim', explode(',', $request->tags));
            $post->syncTags($tags);
        }

        if ($request->filled('category_ids')) {
            $post->categories()->sync($request->category_ids);
        }

        activity()
            ->causedBy(auth()->user())
            ->performedOn($post)
            ->withProperties(['title' => $post->title])
            ->log('created post');

        return response()->json([
            'success' => true,
            'message' => 'Post created.',
            'data' => new PostResource($post->load(['categories','tags','media','user']))
        ], 201);
    }

    public function show(Post $post)
    {
        $this->authorize('view', $post);
        return response()->json(['success' => true, 'data' => new PostResource($post->load(['categories','tags','media','user']))]);
    }

    public function update(StorePostRequest $request, Post $post)
    {
        $this->authorize('update', $post);

        $post->update($request->only(['title','description','visibility']));

        if ($request->filled('tags')) {
            $post->syncTags(array_map('trim', explode(',', $request->tags)));
        }

        if ($request->filled('category_ids')) {
            $post->categories()->sync($request->category_ids);
        }

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $post->addMedia($file)->toMediaCollection('docs');
            }
        }

        activity()->causedBy(auth()->user())->performedOn($post)->log('updated post');

        return response()->json([
            'success'=>true,
            'message'=>'Updated',
            'data'=>new PostResource($post->load(['categories','tags','media','user']))
        ]);
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete();

        activity()->causedBy(auth()->user())->performedOn($post)->log('deleted post');

        return response()->json(['success'=>true,'message'=>'Deleted']);
    }

    public function publicListByUser($slug)
    {
        $user = \App\Models\User::where('slug', $slug)->firstOrFail();

        $query = Post::with(['categories','tags','user','media'])
            ->where('user_id', $user->id)
            ->where('visibility', 'public_list');

        $posts = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'data' => PostResource::collection($posts),
            'meta' => [
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage(),
                'per_page' => $posts->perPage(),
                'total' => $posts->total(),
            ]
        ]);
    }

    public function activityLog(Request $request)
    {
        $logs = Activity::where('causer_id', auth()->id())->latest()->paginate(20);
        return response()->json([
            'success'=>true,
            'data' => $logs->items(),
            'meta' => [
                'current_page' => $logs->currentPage(),
                'last_page' => $logs->lastPage(),
            ]
        ]);
    }
}
