<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Food;
use App\Models\Gallery;
use App\Models\News;
use App\Models\About;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // ดึงข่าวล่าสุด
        $latestNews = News::with('primaryImage')
            ->where('is_active', true)
            ->whereNotNull('publish_at')
            ->where('publish_at', '<=', now())
            ->orderBy('publish_at', 'desc')
            ->take(3)
            ->get();

        // ดึงกิจกรรมแนะนำ (แสดงจากฟิลด์ is_featured)
        $recommendedActivities = Activity::with('primaryImage')
            ->where('is_featured', true)
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        // ดึงกิจกรรมแนะนำ (สำหรับหน้าเก่า)
        $featuredActivities = Activity::with('images')
            ->where('is_featured', true)
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        // ดึงอาหารแนะนำ
        $recommendedFoods = Food::with('images')
            ->where('is_recommended', true)
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        // ดึง banners
        $banners = Gallery::where('is_active', true)
            ->where('category', 'banner')
            ->orderBy('sort_order', 'asc')
            ->get();

        // สถิติสำหรับแสดงผล
        $totalBookings = \App\Models\Booking::count();
        $totalActivities = Activity::where('is_active', true)->count();
        $totalStudents = \App\Models\Booking::sum('student_count');
            
        $about = About::first();

        return view('frontend.home', compact(
            'featuredActivities', 
            'recommendedFoods', 
            'latestNews', 
            'banners',
            'recommendedActivities',
            'totalBookings',
            'totalActivities', 
            'totalStudents',
            'about'
        ));
    }

    public function gallery()
    {
        $galleries = Gallery::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('frontend.gallery.index', compact('galleries'));
    }
}
