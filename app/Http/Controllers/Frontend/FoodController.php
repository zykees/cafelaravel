<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Food;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    public function index(Request $request)
    {
        $foods = Food::query()
            ->with('primaryImage') // Eager load primary image
            ->when($request->search, function($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->when($request->price_range, function($query, $range) {
                [$min, $max] = explode('-', $range);
                return $query->whereBetween('price', [$min, $max]);
            })
            ->active()
            ->orderBy('name')
            ->paginate(12);

        // คำนวณช่วงราคาสำหรับตัวกรอง
        $priceRanges = [
            '0-100' => 'ต่ำกว่า 100 บาท',
            '100-200' => '100 - 200 บาท',
            '200-300' => '200 - 300 บาท',
            '300-1000' => 'มากกว่า 300 บาท'
        ];

        return view('frontend.foods.index', compact('foods', 'priceRanges'));
    }

    public function show(Food $food)
    {
        if (!$food->is_active) {
            return redirect()->route('foods.index')
                ->with('error', 'สินค้านี้ไม่พร้อมให้บริการ');
        }

        // Load all images and ensure they're ordered correctly
        $food->load(['images' => function($query) {
            $query->orderBy('is_main', 'desc')->orderBy('order');
        }]);

        // ดึงสินค้าที่แนะนำอื่นๆ พร้อมรูปภาพหลัก
        $relatedFoods = Food::with('primaryImage')
            ->where('id', '!=', $food->id)
            ->active()
            ->recommended()
            ->take(4)
            ->get();

        return view('frontend.foods.show', compact('food', 'relatedFoods'));
    }
}
