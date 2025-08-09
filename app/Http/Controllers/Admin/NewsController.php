namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsSubmission;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        $query = NewsSubmission::with(['user', 'category', 'reviewer']);

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->has('category') && $request->category !== '') {
            $query->where('category_id', $request->category);
        }

        // Search
        if ($request->has('search') && $request->search !== '') {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', function ($userQuery) use ($request) {
                      $userQuery->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        // Date range filter
        if ($request->has('date_from') && $request->date_from !== '') {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to !== '') {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $submissions = $query->latest()->paginate(20)->withQueryString();
        $categories = Category::active()->get();

        return view('admin.news.index', compact('submissions', 'categories'));
    }

    public function show(NewsSubmission $newsSubmission)
    {
        $newsSubmission->load(['user', 'category', 'reviewer']);
        return view('admin.news.show', compact('newsSubmission'));
    }

    public function approve(Request $request, NewsSubmission $newsSubmission)
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:1000',
            'points' => 'integer|min:0|max:1000',
            'is_breaking_news' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $newsSubmission->approve(
            auth()->id(),
            $request->admin_notes,
            $request->points ?? 100
        );

        if ($request->is_breaking_news) {
            $newsSubmission->update(['is_breaking_news' => true]);
        }

        if ($request->is_featured) {
            $newsSubmission->update(['is_featured' => true]);
        }

        return redirect()->back()->with('success', 'Berita berhasil disetujui!');
    }

    public function reject(Request $request, NewsSubmission $newsSubmission)
    {
        $request->validate([
            'admin_notes' => 'required|string|max:1000',
        ]);

        $newsSubmission->reject(auth()->id(), $request->admin_notes);

        return redirect()->back()->with('success', 'Berita telah ditolak.');
    }

    public function publish(NewsSubmission $newsSubmission)
    {
        if ($newsSubmission->status !== 'approved') {
            return redirect()->back()->with('error', 'Hanya berita yang sudah disetujui yang bisa dipublikasi.');
        }

        $newsSubmission->publish(auth()->id());

        return redirect()->back()->with('success', 'Berita berhasil dipublikasi!');
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:approve,reject,publish,delete',
            'submissions' => 'required|array',
            'submissions.*' => 'exists:news_submissions,id',
            'bulk_notes' => 'nullable|string|max:500',
        ]);

        $submissions = NewsSubmission::whereIn('id', $request->submissions)->get();
        $count = 0;

        foreach ($submissions as $submission) {
            switch ($request->action) {
                case 'approve':
                    if ($submission->status === 'pending') {
                        $submission->approve(auth()->id(), $request->bulk_notes);
                        $count++;
                    }
                    break;
                case 'reject':
                    if (in_array($submission->status, ['pending', 'under_review'])) {
                        $submission->reject(auth()->id(), $request->bulk_notes ?? 'Bulk rejection');
                        $count++;
                    }
                    break;
                case 'publish':
                    if ($submission->status === 'approved') {
                        $submission->publish(auth()->id());
                        $count++;
                    }
                    break;
                case 'delete':
                    if (in_array($submission->status, ['rejected'])) {
                        $submission->delete();
                        $count++;
                    }
                    break;
            }
        }

        return redirect()->back()->with('success', "Berhasil memproses {$count} berita.");
    }
}
