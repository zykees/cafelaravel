<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ActivityRequest;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::with('primaryImage')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('admin.activities.index', compact('activities'));
    }

    public function create()
    {
        return view('admin.activities.create');
    }

    public function store(ActivityRequest $request)
    {
        $data = $request->validated();
        $activity = Activity::create($data);

        if ($request->hasFile('images')) {
            $primaryIndex = $request->input('primary_image_new', 0);
            $imageFiles = $request->file('images');
            
            foreach ($imageFiles as $index => $image) {
                $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                $extension = $image->getClientOriginalExtension();
                $newFileName = $originalName . '_' . time() . '_' . ($index + 1) . '.' . $extension;
                
                $path = $image->storeAs('activities', $newFileName, 'public');
                
                $activity->images()->create([
                    'image_path' => $path,
                    'is_primary' => $index == $primaryIndex,
                    'sort_order' => $index
                ]);
            }
        }

        return redirect()->route('admin.activities.index')
            ->with('success', 'เพิ่มกิจกรรมเรียบร้อยแล้ว');
    }

    public function edit(Activity $activity)
    {
        $activity->load('images');
        return view('admin.activities.edit', compact('activity'));
    }

    public function update(ActivityRequest $request, Activity $activity)
    {
        $data = $request->validated();
        $activity->update($data);

        if ($request->hasFile('images')) {
            $primaryIndex = $request->input('primary_image_new', 0);
            
            foreach ($request->file('images') as $index => $image) {
                $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                $extension = $image->getClientOriginalExtension();
                $newFileName = $originalName . '_' . time() . '_' . ($index + 1) . '.' . $extension;
                
                $path = $image->storeAs('activities', $newFileName, 'public');
                
                $activity->images()->create([
                    'image_path' => $path,
                    'is_primary' => $index == $primaryIndex,
                    'sort_order' => $activity->images()->count() + $index
                ]);
            }
        }

        if ($request->has('primary_image')) {
            $activity->images()->update(['is_primary' => false]);
            $activity->images()->where('id', $request->primary_image)->update(['is_primary' => true]);
        }

        return redirect()->route('admin.activities.index')
            ->with('success', 'อัพเดทกิจกรรมเรียบร้อยแล้ว');
    }

    public function destroy(Activity $activity)
    {
        foreach($activity->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }
        
        $activity->delete();

        return redirect()->route('admin.activities.index')
            ->with('success', 'ลบกิจกรรมเรียบร้อยแล้ว');
    }

    public function deleteImage(Activity $activity, $imageId)
    {
        $image = $activity->images()->findOrFail($imageId);
        
        if ($image->is_primary) {
            $newPrimaryImage = $activity->images()
                ->where('id', '!=', $imageId)
                ->first();
            
            if ($newPrimaryImage) {
                $newPrimaryImage->update(['is_primary' => true]);
            }
        }

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return response()->json(['success' => true]);
    }

    public function toggleStatus(Activity $activity)
    {
        $activity->update(['is_active' => !$activity->is_active]);
        
        return response()->json([
            'success' => true,
            'message' => 'เปลี่ยนสถานะเรียบร้อยแล้ว'
        ]);
    }

    public function toggleFeatured(Activity $activity)
    {
        $activity->update(['is_featured' => !$activity->is_featured]);
        
        return response()->json([
            'success' => true,
            'message' => $activity->is_featured ? 'เพิ่มในกิจกรรมแนะนำเรียบร้อยแล้ว' : 'นำออกจากกิจกรรมแนะนำเรียบร้อยแล้ว'
        ]);
    }

    public function featured()
    {
        $featuredActivities = Activity::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        return response()->json($featuredActivities);
    }
}
