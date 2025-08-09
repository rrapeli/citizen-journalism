<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\NewsSubmission;
use App\Models\Category;
use App\Http\Requests\NewsSubmissionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class NewsSubmissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create()
    {
        $categories = Category::active()->get();
        return view('user.submit', compact('categories'));
    }

    public function store(NewsSubmissionRequest $request)
    {
        $mediaFiles = [];

        // Handle file uploads
        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $path = 'news/' . $filename;

                // Store file
                Storage::disk('public')->put($path, file_get_contents($file));

                // Create thumbnail for images
                if (str_contains($file->getMimeType(), 'image')) {
                    $thumbnailPath = 'news/thumbnails/' . $filename;
                    $image = Image::make($file)->fit(300, 200);
                    Storage::disk('public')->put($thumbnailPath, $image->encode());
                }

                $mediaFiles[] = [
                    'filename' => $filename,
                    'original_name' => $file->getClientOriginalName(),
                    'type' => $file->getMimeType(),
                    'size' => $file->getSize(),
                ];
            }
        }

        $submission = NewsSubmission::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'reporter_name' => $request->reporter_name,
            'contact' => $request->contact,
            'email' => $request->email,
            'sources' => $request->sources,
            'media_files' => $mediaFiles,
        ]);

        // Award points for submission
        auth()->user()->addPoints(50, 'submission', 'Laporan berita baru: ' . $request->title, $submission);

        return redirect()->route('user.submissions.show', $submission)
            ->with('success', 'Laporan berita berhasil dikirim! Tim redaksi akan melakukan verifikasi dalam 1-2 jam.');
    }

    public function index()
    {
        $submissions = auth()->user()->newsSubmissions()
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('user.submissions', compact('submissions'));
    }

    public function show(NewsSubmission $newsSubmission)
    {
        if ($newsSubmission->user_id !== auth()->id()) {
            abort(403);
        }

        return view('user.submission-detail', compact('newsSubmission'));
    }

    public function edit(NewsSubmission $newsSubmission)
    {
        if ($newsSubmission->user_id !== auth()->id() || $newsSubmission->status !== 'pending') {
            abort(403);
        }

        $categories = Category::active()->get();
        return view('user.edit-submission', compact('newsSubmission', 'categories'));
    }

    public function update(NewsSubmissionRequest $request, NewsSubmission $newsSubmission)
    {
        if ($newsSubmission->user_id !== auth()->id() || $newsSubmission->status !== 'pending') {
            abort(403);
        }

        $mediaFiles = $newsSubmission->media_files ?? [];

        // Handle new file uploads
        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $path = 'news/' . $filename;

                Storage::disk('public')->put($path, file_get_contents($file));

                if (str_contains($file->getMimeType(), 'image')) {
                    $thumbnailPath = 'news/thumbnails/' . $filename;
                    $image = Image::make($file)->fit(300, 200);
                    Storage::disk('public')->put($thumbnailPath, $image->encode());
                }

                $mediaFiles[] = [
                    'filename' => $filename,
                    'original_name' => $file->getClientOriginalName(),
                    'type' => $file->getMimeType(),
                    'size' => $file->getSize(),
                ];
            }
        }

        $newsSubmission->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'reporter_name' => $request->reporter_name,
            'contact' => $request->contact,
            'email' => $request->email,
            'sources' => $request->sources,
            'media_files' => $mediaFiles,
        ]);

        return redirect()->route('user.submissions.show', $newsSubmission)
            ->with('success', 'Laporan berhasil diperbarui!');
    }

    public function deleteMedia(Request $request, NewsSubmission $newsSubmission)
    {
        if ($newsSubmission->user_id !== auth()->id() || $newsSubmission->status !== 'pending') {
            abort(403);
        }

        $mediaFiles = $newsSubmission->media_files ?? [];
        $indexToDelete = $request->index;

        if (isset($mediaFiles[$indexToDelete])) {
            $file = $mediaFiles[$indexToDelete];
            
            // Delete files from storage
            Storage::disk('public')->delete('news/' . $file['filename']);
            Storage::disk('public')->delete('news/thumbnails/' . $file['filename']);

            // Remove from array
            unset($mediaFiles[$indexToDelete]);
            $mediaFiles = array_values($mediaFiles); // Reindex array

            $newsSubmission->update(['media_files' => $mediaFiles]);
        }

        return response()->json(['success' => true]);
    }
}