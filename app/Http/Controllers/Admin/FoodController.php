<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FoodRequest;
use App\Models\Food;
use App\Models\FoodImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class FoodController extends Controller
{

    public function index()
    {
        $foods = Food::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.foods.index', compact('foods'));
    }

    public function create()
    {
        return view('admin.foods.create');
    }

    public function store(FoodRequest $request)
    {
        try {
            DB::beginTransaction();
            
            $data = $request->safe()->except(['images', 'main_image']);
            $food = Food::create($data);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('foods', 'public');
                    $food->images()->create([
                        'image_path' => $path,
                        'is_main' => $index == $request->main_image,
                        'order' => $index
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('admin.foods.index')
                ->with('success', 'เพิ่มรายการอาหาร/สินค้าเรียบร้อยแล้ว');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'เกิดข้อผิดพลาด: ' . $e->getMessage());
        }
    }

    public function edit(Food $food)
    {
        $food->load('images');
        return view('admin.foods.edit', compact('food'));
    }

    public function update(FoodRequest $request, Food $food)
    {
        try {
            DB::beginTransaction();
            
            $data = $request->safe()->except(['images', 'main_image', 'remove_images', 'primary_image_existing', 'primary_image_new']);
            $food->update($data);

            // ลบรูปภาพที่เลือก
            if ($request->filled('remove_images')) {
                $removeIds = explode(',', $request->remove_images);
                foreach ($removeIds as $imageId) {
                    $image = FoodImage::find($imageId);
                    if ($image && $image->food_id == $food->id) {
                        Storage::disk('public')->delete($image->image_path);
                        $image->delete();
                    }
                }
            }

            // อัปเดตรูปภาพหลักสำหรับรูปเก่า
            if ($request->filled('primary_image_existing')) {
                // รีเซ็ตรูปทั้งหมดให้ไม่เป็นรูปหลัก
                $food->images()->update(['is_main' => false]);
                // ตั้งรูปที่เลือกเป็นรูปหลัก
                $food->images()->where('id', $request->primary_image_existing)->update(['is_main' => true]);
            }

            // เพิ่มรูปภาพใหม่
            if ($request->hasFile('images')) {
                $existingImagesCount = $food->images()->count();
                
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('foods', 'public');
                    $isPrimary = false;
                    
                    // ตรวจสอบว่าต้องตั้งเป็นรูปหลักหรือไม่
                    if ($request->filled('primary_image_new') && $request->primary_image_new == $index) {
                        // รีเซ็ตรูปเก่าทั้งหมด
                        $food->images()->update(['is_main' => false]);
                        $isPrimary = true;
                    }
                    
                    $food->images()->create([
                        'image_path' => $path,
                        'is_main' => $isPrimary,
                        'order' => $existingImagesCount + $index
                    ]);
                }
            }

            // หากไม่มีรูปหลักและมีรูปอยู่ ให้ตั้งรูปแรกเป็นหลัก
            if (!$food->images()->where('is_main', true)->exists() && $food->images()->exists()) {
                $food->images()->first()->update(['is_main' => true]);
            }

            DB::commit();
            return redirect()->route('admin.foods.index')
                ->with('success', 'อัพเดทรายการอาหาร/สินค้าเรียบร้อยแล้ว');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'เกิดข้อผิดพลาด: ' . $e->getMessage());
        }
    }

    public function destroy(Food $food)
    {
        try {
            DB::beginTransaction();
            
            // ลบรูปภาพทั้งหมดของสินค้า
            foreach ($food->images as $image) {
                Storage::disk('public')->delete($image->image_path);
            }
            $food->images()->delete();
            $food->delete();
            
            DB::commit();
            return redirect()->route('admin.foods.index')
                ->with('success', 'ลบรายการอาหาร/สินค้าเรียบร้อยแล้ว');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'เกิดข้อผิดพลาด: ' . $e->getMessage());
        }
    }

    public function toggleStatus(Food $food)
    {
        try {
            $food->update(['is_active' => !$food->is_active]);
            
            $message = $food->is_active ? 'เปิดใช้งานรายการเรียบร้อยแล้ว' : 'ปิดใช้งานรายการเรียบร้อยแล้ว';
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'is_active' => $food->is_active
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการอัพเดทสถานะ'
            ], 500);
        }
    }

    public function toggleRecommended(Food $food)
    {
        try {
            $food->update(['is_recommended' => !$food->is_recommended]);
            
            $message = $food->is_recommended ? 'เพิ่มในรายการแนะนำเรียบร้อยแล้ว' : 'นำออกจากรายการแนะนำเรียบร้อยแล้ว';
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'is_recommended' => $food->is_recommended
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการอัพเดทสถานะ'
            ], 500);
        }
    }
}