<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use App\Http\Resources\CategoryResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CategoryController extends Controller
{   
    use AuthorizesRequests;

    public function index(Request $request)
    {   
        $filters = $request->all();
        
        $query = Category::with(['user'])
            ->where('user_id', auth()->id());

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                  ->orWhere('slug', 'like', "%$s%");
            });
        }


         if (!empty($filters['categories'])) {
            $query->withAnyTags([$filters['categories']]);
        }

        $categories = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'data' => CategoryResource::collection($categories),
            'meta' => [
                'current_page' => $categories->currentPage(),
                'last_page' => $categories->lastPage(),
                'per_page' => $categories->perPage(),
                'total' => $categories->total(),
            ]
        ]);
    }   
    
    public function store(StoreCategoryRequest $request)
    {
        $validated = $request->validated();

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?? \Str::slug($validated['name']),
            'user_id' => $request->user()->id,
        ]);

        return response()->json($category);
    }

    public function show(Category $category)
    {
        $category = Category::where('user_id', auth()->id())->get();

        return response()->json($category);
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
         $validated = $request->validated();

         if ($category->user_id !== auth()->id()) {
                return response()->json(['message' => 'Bu kategori size ait değil.'], 403);
            }

        $category->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?? \Str::slug($validated['name']),
        ]);

        return response()->json($category);
    }

    public function publicListByUser($slug)
    {
        $user = \App\Models\User::where('slug', $slug)->firstOrFail();

        $query = Category::with(['user'])
            ->where('user_id', $user->id)
            ->orWhere('name');

        $categories = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'data' => CategoryResource::collection($categories),
            'meta' => [
                'current_page' => $categories->currentPage(),
                'last_page' => $categories->lastPage(),
                'per_page' => $categories->perPage(),
                'total' => $categories->total(),
            ]
        ]);
    }
}
