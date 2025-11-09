<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with('primaryImage')
            ->whereNotNull('publish_at')
            ->where('publish_at', '<=', now())
            ->orderBy('priority', 'desc')
            ->orderBy('publish_at', 'desc')
            ->paginate(12);

        return view('frontend.news.index', compact('news'));
    }

    public function show(News $news)
    {
        if (!$news->publish_at || $news->publish_at->isFuture()) {
            abort(404);
        }

        $news->load('images');
        return view('frontend.news.show', compact('news'));
    }
}
