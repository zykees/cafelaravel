<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $activities = Activity::query()
            ->with('primaryImage')
            ->when($request->search, function($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('frontend.activities.index', compact('activities'));
    }

    public function show(Activity $activity)
    {
        if (!$activity->is_active) {
            return redirect()->route('activities.index')
                ->with('error', 'กิจกรรมนี้ไม่พร้อมให้บริการในขณะนี้');
        }

        // Load images for the main activity
        $activity->load('images');

        // Get recommended activities
        $recommendedActivities = Activity::where('is_active', true)
            ->where('id', '!=', $activity->id)
            ->where('is_featured', true)
            ->with('primaryImage')
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('frontend.activities.show', compact('activity', 'recommendedActivities'));
    }
}
