<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use App\Models\Food;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->pluck('name');
        return view('admin.categories.index', compact('categories'));
    }

    public function store(CategoryRequest $request): JsonResponse
    {
        try {
            $category = Category::create([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'is_active' => true
            ]);

            return response()->json([
                'success' => true,
                'message' => 'เพิ่มหมวดหมู่สำเร็จ',
                'category' => $category
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการเพิ่มหมวดหมู่: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(CategoryRequest $request, Category $category): JsonResponse
    {
        try {
            $category->update([
                'name' => $request->name,
                'slug' => Str::slug($request->name)
            ]);

            return response()->json([
                'success' => true,
                'category' => $category,
                'message' => 'แก้ไขชื่อหมวดหมู่สำเร็จ'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการแก้ไขหมวดหมู่: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Category $category): JsonResponse
    {
        try {
            if ($category->foods()->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'ไม่สามารถลบหมวดหมู่ที่มีสินค้าอยู่ได้'
                ], 400);
            }

            $category->delete();

            return response()->json([
                'success' => true,
                'message' => 'ลบหมวดหมู่สำเร็จ'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการลบหมวดหมู่: ' . $e->getMessage()
            ], 500);
        }
    }

    public function counts(): JsonResponse
    {
        try {
            $categories = Category::withCount('foods')
                ->where('is_active', true)
                ->get()
                ->mapWithKeys(function ($category) {
                    return [$category->slug => $category->foods_count];
                });

            return response()->json($categories);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการดึงข้อมูล: ' . $e->getMessage()
            ], 500);
        }
    }
}
