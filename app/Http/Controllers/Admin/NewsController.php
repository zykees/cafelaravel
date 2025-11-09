<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\News;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with('primaryImage')
            ->orderBy('priority', 'desc')
            ->orderBy('publish_at', 'desc')
            ->paginate(10);
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(NewsRequest $request)
    {
        $data = $request->validated();
        $news = News::create($data);

        if ($request->hasFile('images')) {
            $primaryIndex = $request->input('primary_image_new', 0);
            $imageFiles = $request->file('images');
            
            foreach ($imageFiles as $index => $image) {
                $path = $image->store('news', 'public');
                
                $news->images()->create([
                    'image_path' => $path,
                    'is_primary' => $index == $primaryIndex,
                    'sort_order' => $index
                ]);
            }
        }

        return redirect()->route('admin.news.index')
            ->with('success', 'เพิ่มข่าวประชาสัมพันธ์เรียบร้อยแล้ว');
    }

    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(NewsRequest $request, News $news)
    {
        $data = $request->validated();
        $news->update($data);

        if ($request->hasFile('images')) {
            $primaryIndex = $request->input('primary_image_new', 0);
            
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('news', 'public');
                
                $news->images()->create([
                    'image_path' => $path,
                    'is_primary' => $index == $primaryIndex,
                    'sort_order' => $news->images()->count() + $index
                ]);
            }
        }

        if ($request->has('primary_image')) {
            $news->images()->update(['is_primary' => false]);
            $news->images()->where('id', $request->primary_image)->update(['is_primary' => true]);
        }

        return redirect()->route('admin.news.index')
            ->with('success', 'อัพเดทข่าวประชาสัมพันธ์เรียบร้อยแล้ว');
    }

    public function destroy(News $news)
    {
        if ($news->image) {
            Storage::disk('public')->delete($news->image);
        }

        $news->delete();

        return redirect()->route('admin.news.index')
            ->with('success', 'ลบข่าวประชาสัมพันธ์เรียบร้อยแล้ว');
    }

    public function deleteImage(News $news, $image_id)
    {
        // หา image ที่ต้องการลบ
        $image = $news->images()->findOrFail($image_id);
        
        // ถ้าเป็นภาพหลัก ให้เลือกภาพอื่นเป็นภาพหลักแทน
        if ($image->is_primary) {
            $newPrimaryImage = $news->images()
                ->where('id', '!=', $image->id)
                ->first();
            if ($newPrimaryImage) {
                $newPrimaryImage->update(['is_primary' => true]);
            }
        }

        // ลบไฟล์จาก storage
        if (Storage::exists('public/' . $image->image_path)) {
            Storage::delete('public/' . $image->image_path);
        }

        // ลบข้อมูลจากฐานข้อมูล
        $image->delete();

        return back()->with('success', 'ลบรูปภาพเรียบร้อยแล้ว');
    }
}