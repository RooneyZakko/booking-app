<?php

namespace App\Http\Controllers\Api;

use App\Models\Category;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json(
            Category::latest()->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

        ]);

        $category = Category::create([

            'name' => $validated['name'],

            'slug' => Str::slug(
                $validated['name']
            ),

            'description' => $validated['description'] ?? null,

        ]);

        return response()->json($category, 201);
    }

    public function show(Category $category)
    {
        return response()->json($category);
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([

            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

        ]);

        $category->update([

            'name' => $validated['name'],

            'slug' => Str::slug(
                $validated['name']
            ),

            'description' => $validated['description'] ?? null,

        ]);

        return response()->json($category);
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return response()->json([
            'message' => 'Category deleted'
        ]);
    }
}