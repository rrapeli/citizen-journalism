<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\NewsSubmission;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'total_submissions' => NewsSubmission::count(),
            'published_news' => NewsSubmission::where('status', 'published')->count(),
            'active_contributors' => User::where('role', 'user')->where('total_points', '>', 0)->count(),
            'average_response_time' => '1.8', // This could be calculated based on actual data
        ];

        $recentSubmissions = NewsSubmission::with(['user', 'category'])
            ->whereIn('status', ['approved', 'published'])
            ->latest()
            ->take(5)
            ->get();

        $topContributors = User::where('role', 'user')
            ->where('total_points', '>', 0)
            ->orderBy('total_points', 'desc')
            ->take(5)
            ->get();

        $categories = Category::active()
            ->withCount(['newsSubmissions as active_count' => function ($query) {
                $query->whereIn('status', ['pending', 'under_review', 'approved']);
            }])
            ->get();

        $breakingNews = NewsSubmission::published()
            ->where('is_breaking_news', true)
            ->latest()
            ->take(3)
            ->get();

        return view('user.home', compact(
            'stats', 'recentSubmissions', 'topContributors', 'categories', 'breakingNews'
        ));
    }

    public function news(Request $request, $categorySlug = null)
    {
        $query = NewsSubmission::published()->with(['user', 'category']);

        if ($categorySlug) {
            $category = Category::where('slug', $categorySlug)->firstOrFail();
            $query->where('category_id', $category->id);
        }

        if ($request->has('search') && $request->search !== '') {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $news = $query->latest('published_at')->paginate(12)->withQueryString();
        $categories = Category::active()->get();

        return view('user.news', compact('news', 'categories', 'categorySlug'));
    }

    public function showNews(NewsSubmission $newsSubmission)
    {
        if ($newsSubmission->status !== 'published') {
            abort(404);
        }

        // Record view
        $newsSubmission->recordView(request()->ip(), request()->userAgent());

        $relatedNews = NewsSubmission::published()
            ->where('category_id', $newsSubmission->category_id)
            ->where('id', '!=', $newsSubmission->id)
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('user.news-detail', compact('newsSubmission', 'relatedNews'));
    }
}
