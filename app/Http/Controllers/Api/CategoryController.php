<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        //
        $categoryName = trim((string) $request->query('categoryname', ''));

        $categories = Category::query()
            ->when($categoryName !== '', function ($query) use ($categoryName) {
                $query->where('categoryname', 'like', "%{$categoryName}%");
            })
            ->orderBy('categoryid')
            ->get();
        return response()->json([
            'status' => true,
            'count'  => $categories->count(),
            'data'   => $categories,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $category = Category::where('categoryid', $id)->first();
        $validated = $request->validate([
            'categoryname' => 'required|string|max:120',
            'description'  => 'nullable|string',
        ]);

        $category->update($validated);

        return response()->json([
            'status'  => true,
            'message' => 'Category updated successfully',
            'data'    => $category,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //DELETE Category
        $category = Category::where('categoryid', $id)->first();
        $category->delete();
        return response()->json([
            'status'  => true,
            'message' => 'Category deleted successfully',
        ], 200);
    }
    public function search(Request $request)
    {
        $categoryName = trim((string) $request->query('categoryname', ''));

        $categories = Category::query()
            ->when($categoryName !== '', function ($query) use ($categoryName) {
                $query->where('categoryname', 'like', "%{$categoryName}%");
            })
            ->orderBy('categoryid')
            ->get();

        return response()->json([
            'status' => true,
            'count'  => $categories->count(),
            'data'   => $categories,
        ], 200);
    }
}
