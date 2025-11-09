<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Activity;
use App\Models\User;
use App\Models\News;
use App\Models\About;

class AboutController extends Controller
{
    public function index()
    {
        // ดึงข้อมูลเกี่ยวกับเรา
        $about = About::first() ?? new About([
            'description' => 'Kids Cafe เป็นมากกว่าคาเฟ่ธรรมดา เราคือพื้นที่แห่งการเรียนรู้และความสนุกสำหรับเด็กๆ เราให้บริการกิจกรรมสร้างสรรค์ที่หลากหลาย พร้อมอาหารและเครื่องดื่มที่มีประโยชน์ ในบรรยากาศที่อบอุ่นและปลอดภัย เพื่อสร้างประสบการณ์ที่ดีให้กับทุกครอบครัว',
        ]);

        // ดึงรูปภาพแกลเลอรี่
        $galleries = Gallery::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->limit(6)
            ->get();
            
        // Debug: ดูข้อมูลที่ได้
        \Log::info('About Page Galleries:', [
            'count' => $galleries->count(),
            'data' => $galleries->toArray()
        ]);

        // จำนวนสถิติต่างๆ
        $stats = [
            'users' => User::count(),
            'activities' => Activity::where('is_active', true)->count(),
            'bookings' => \App\Models\Booking::count(),
            'galleries' => Gallery::where('is_active', true)->count(),
        ];

        return view('frontend.about.index', compact('about', 'galleries', 'stats'));
    }

    public function contact()
    {
        $about = About::first() ?? new About();
        return view('frontend.about.contact', compact('about'));
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        // TODO: Implement email sending logic
        // You can use Laravel's Mail facade to send emails
        
        return redirect()->route('about.contact')
            ->with('success', 'ส่งข้อความเรียบร้อยแล้ว เราจะติดต่อกลับไปให้เร็วที่สุด');
    }
}
