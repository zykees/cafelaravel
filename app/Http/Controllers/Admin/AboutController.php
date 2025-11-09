<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function index()
    {
        $about = About::first() ?? new About();
        return view('admin.about.index', compact('about'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'remove_image' => 'nullable',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'remove_hero_image' => 'nullable',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'opening_hours' => 'nullable|string',
            'facebook_url' => 'nullable|url',
            'twitter_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'line_url' => 'nullable|url',
            'google_map_url' => 'nullable|string'
        ]);

        $about = About::firstOrNew();
        // fill everything except file inputs
        $about->fill($request->except(['image', 'hero_image']));

        // handle about page image
        if ($request->hasFile('image')) {
            if ($about->image) {
                Storage::disk('public')->delete($about->image);
            }
            $path = $request->file('image')->store('about', 'public');
            $about->image = $path;
        } elseif ($request->has('remove_image')) {
            if ($about->image) {
                Storage::disk('public')->delete($about->image);
                $about->image = null;
            }
        }

        // handle homepage hero image (separate)
        if ($request->hasFile('hero_image')) {
            if ($about->hero_image) {
                Storage::disk('public')->delete($about->hero_image);
            }
            $path = $request->file('hero_image')->store('about', 'public');
            $about->hero_image = $path;
        } elseif ($request->has('remove_hero_image')) {
            if ($about->hero_image) {
                Storage::disk('public')->delete($about->hero_image);
                $about->hero_image = null;
            }
        }

        $about->save();

        return redirect()->route('admin.about.index')
            ->with('success', 'อัพเดทข้อมูลเกี่ยวกับเราและข้อมูลติดต่อเรียบร้อยแล้ว');
    }
}
