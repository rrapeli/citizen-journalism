<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsSubmission;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function dashboard()
    {
        $stats = [
            'total_submissions' => NewsSubmission::count(),
            'pending_submissions' => NewsSubmission::where('status', 'pending')->count(),
            'published_news' => NewsSubmission::where('status', 'published')->count(),
            'active_contributors' => User::where('role', 'user')->where('total_points', '>', 0)->count(),
            'today_submissions' => NewsSubmission::whereDate('created_at', today())->count(),
            'this_week_submissions' => NewsSubmission::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
        ];

        $recentSubmissions = NewsSubmission::with(['user', 'category'])
            ->latest()
            ->take(10)
            ->get();

        $topContributors = User::where('role', 'user')
            ->where('total_points', '>', 0)
            ->orderBy('total_points', 'desc')
            ->take(5)
            ->get();

        $categoryStats = Category::withCount([
            'newsSubmissions as total_count',
            'newsSubmissions as published_count' => function ($query) {
                $query->where('status', 'published');
            }
        ])->get();

        // Chart data for submissions over time
        $submissionTrends = NewsSubmission::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('count', 'date');

        return view('admin.dashboard', compact(
            'stats', 'recentSubmissions', 'topContributors', 'categoryStats', 'submissionTrends'
        ));
    }

    public function statistics()
    {
        $stats = [
            'submissions_by_month' => NewsSubmission::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, COUNT(*) as count')
                ->where('created_at', '>=', now()->subYear())
                ->groupBy('year', 'month')
                ->orderBy('year')
                ->orderBy('month')
                ->get(),
            
            'submissions_by_category' => Category::withCount('newsSubmissions')->get(),
            
            'submissions_by_status' => NewsSubmission::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get(),
                
            'top_contributors' => User::where('role', 'user')
                ->where('total_points', '>', 0)
                ->orderBy('total_points', 'desc')
                ->take(10)
                ->get(),
        ];

        return view('admin.reports.statistics', compact('stats'));
    }

    public function export(Request $request)
    {
        // Implementation for data export (CSV, Excel, PDF)
        // Example: maatwebsite/excel
        return response()->download(storage_path('app/exports/report.csv'));
    }

    public function settings()
    {
        $settings = [
            'site_name' => config('app.name'),
            'points_per_submission' => 50,
            'points_per_approval' => 100,
            'points_per_publication' => 150,
            'auto_approve_threshold' => 95, // Auto approve if user accuracy > 95%
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:100',
            'points_per_submission' => 'required|integer|min:0|max:1000',
            'points_per_approval' => 'required|integer|min:0|max:1000',
            'points_per_publication' => 'required|integer|min:0|max:1000',
            'auto_approve_threshold' => 'required|integer|min:0|max:100',
        ]);

        // Save settings (ke config atau database sesuai kebutuhan)
        
        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan!');
    }
}
