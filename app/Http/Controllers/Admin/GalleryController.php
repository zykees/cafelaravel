<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryRequest;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(12);
        return view('admin.gallery.index', compact('galleries'));
    }

    public function upload()
    {
        return view('admin.gallery.upload');
    }

    public function store(GalleryRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('gallery', 'public');
            
            // Handle additional images
            $imageList = [];
            if ($request->hasFile('image_list')) {
                foreach ($request->file('image_list') as $image) {
                    $imageList[] = $image->store('gallery', 'public');
                }
            }

            // ดูข้อมูลที่จะบันทึก
            \Log::info('Gallery Data:', [
                'title' => $data['title'],
                'cover_image' => $data['cover_image'],
                'image_list' => $imageList
            ]);

            $gallery = Gallery::create([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'cover_image' => $data['cover_image'],
                'image_list' => $imageList, // เก็บเป็น array
                'sort_order' => $data['sort_order'] ?? 0,
                'is_active' => $data['is_active'] ?? true
            ]);

            // ดูข้อมูลหลังจากบันทึก
            \Log::info('Saved Gallery:', [
                'id' => $gallery->id,
                'image_list' => $gallery->image_list
            ]);
        }

        return redirect()->route('admin.gallery.index')
            ->with('success', 'อัพโหลดรูปภาพเรียบร้อยแล้ว');
    }

    public function updateOrder(Request $request)
    {
        $items = $request->get('items', []);
        
        foreach ($items as $item) {
            Gallery::where('id', $item['id'])
                ->update(['sort_order' => $item['order']]);
        }

        return response()->json(['success' => true]);
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.gallery.edit', compact('gallery'));
    }

    public function update(GalleryRequest $request, Gallery $gallery)
    {
        $data = $request->validated();

        // อัพเดทรูปภาพหลักถ้ามีการอัพโหลดใหม่
        if ($request->hasFile('cover_image')) {
            // ลบรูปเก่า
            Storage::disk('public')->delete($gallery->cover_image);
            // เก็บรูปใหม่
            $data['cover_image'] = $request->file('cover_image')->store('gallery', 'public');
        }

        // จัดการรูปภาพเพิ่มเติม
        if ($request->hasFile('image_list')) {
            $newImages = [];
            foreach ($request->file('image_list') as $image) {
                $newImages[] = $image->store('gallery', 'public');
            }
            // รวมรูปเก่าและรูปใหม่
            $data['image_list'] = array_merge($gallery->image_list ?? [], $newImages);
        }

        $gallery->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'cover_image' => $data['cover_image'] ?? $gallery->cover_image,
            'image_list' => $data['image_list'] ?? $gallery->image_list,
            'sort_order' => $data['sort_order'] ?? $gallery->sort_order,
            'is_active' => $data['is_active'] ?? false
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'อัพเดทแกลเลอรี่เรียบร้อยแล้ว');
    }

    public function deleteImage(Gallery $gallery, $imageIndex)
    {
        $imageList = $gallery->image_list ?? [];
        
        if (isset($imageList[$imageIndex])) {
            // ลบไฟล์
            Storage::disk('public')->delete($imageList[$imageIndex]);
            // ลบจาก array
            unset($imageList[$imageIndex]);
            // reindex array
            $imageList = array_values($imageList);
            // อัพเดท gallery
            $gallery->update(['image_list' => $imageList]);
            
            return response()->json(['success' => true]);
        }
        
        return response()->json(['success' => false], 404);
    }

    public function destroy(Gallery $gallery)
    {
        // ลบรูปหลัก
        if ($gallery->cover_image) {
            Storage::disk('public')->delete($gallery->cover_image);
        }
        
        // ลบรูปเพิ่มเติม
        if ($gallery->image_list) {
            foreach ($gallery->image_list as $image) {
                Storage::disk('public')->delete($image);
            }
        }
        
        $gallery->delete();

        return redirect()->route('admin.gallery.index')
            ->with('success', 'ลบรูปภาพเรียบร้อยแล้ว');
    }
}