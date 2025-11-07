<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CategoryController extends Controller
{   
    use AuthorizesRequests;
    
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

    public function show(Category $categories)
    {
        $categories = Category::where('user_id', auth()->id())->get();

        return response()->json($categories);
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
}
