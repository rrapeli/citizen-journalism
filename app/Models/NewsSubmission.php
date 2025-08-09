<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class NewsSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug', 'description', 'location',
        'reporter_name', 'contact', 'email', 'sources', 'media_files', 'status',
        'admin_notes', 'points_awarded', 'published_at', 'reviewed_by', 'reviewed_at',
        'is_breaking_news', 'is_featured', 'metadata'
    ];

    protected $casts = [
        'media_files' => 'array',
        'metadata' => 'array',
        'published_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'is_breaking_news' => 'boolean',
        'is_featured' => 'boolean',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function pointTransactions()
    {
        return $this->hasMany(UserPoint::class);
    }

    public function views()
    {
        return $this->hasMany(NewsView::class);
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeBreakingNews($query)
    {
        return $query->where('is_breaking_news', true)->published();
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->published();
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', Carbon::now()->subDays($days));
    }

    public function scopeByCategory($query, $categorySlug)
    {
        return $query->whereHas('category', function ($q) use ($categorySlug) {
            $q->where('slug', $categorySlug);
        });
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => ['class' => 'status-pending', 'text' => 'Menunggu Review'],
            'under_review' => ['class' => 'status-review', 'text' => 'Dalam Review'],
            'approved' => ['class' => 'status-approved', 'text' => 'Disetujui'],
            'rejected' => ['class' => 'status-rejected', 'text' => 'Ditolak'],
            'published' => ['class' => 'status-published', 'text' => 'Dipublikasi'],
        ];

        return $badges[$this->status] ?? ['class' => 'status-pending', 'text' => 'Unknown'];
    }

    public function getExcerptAttribute($limit = 150)
    {
        return Str::limit(strip_tags($this->description), $limit);
    }

    public function getReadingTimeAttribute()
    {
        $wordCount = str_word_count(strip_tags($this->description));
        $minutes = ceil($wordCount / 200); // Average reading speed
        return $minutes . ' min read';
    }

    public function getFirstImageAttribute()
    {
        if ($this->media_files && count($this->media_files) > 0) {
            $firstMedia = $this->media_files[0];
            if (isset($firstMedia['type']) && str_contains($firstMedia['type'], 'image')) {
                return asset('storage/news/' . $firstMedia['filename']);
            }
        }
        return asset('images/news-placeholder.jpg');
    }

    public function getUrlAttribute()
    {
        return route('news.show', $this->slug);
    }

    // Mutators
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = $value;
        $this->attributes['slug'] = $this->generateUniqueSlug($value);
    }

    // Helper Methods
    private function generateUniqueSlug($title)
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        while (static::where('slug', $slug)->where('id', '!=', $this->id ?? 0)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public function recordView($ipAddress, $userAgent = null)
    {
        $this->views()->updateOrCreate(
            ['ip_address' => $ipAddress],
            [
                'user_agent' => $userAgent,
                'viewed_at' => now(),
            ]
        );

        $this->increment('views_count');
    }

    public function approve($adminId, $notes = null, $points = 100)
    {
        $this->update([
            'status' => 'approved',
            'reviewed_by' => $adminId,
            'reviewed_at' => now(),
            'admin_notes' => $notes,
            'points_awarded' => $points,
        ]);

        if ($points > 0) {
            $this->user->addPoints($points, 'approval', 'Berita disetujui: ' . $this->title, $this);
        }
    }

    public function publish($adminId = null)
    {
        $this->update([
            'status' => 'published',
            'published_at' => now(),
            'reviewed_by' => $adminId ?? $this->reviewed_by,
            'reviewed_at' => $this->reviewed_at ?? now(),
        ]);

        // Award publication bonus points
        $bonusPoints = 150;
        if ($this->is_breaking_news) $bonusPoints += 250;
        if ($this->is_featured) $bonusPoints += 100;

        $this->user->addPoints($bonusPoints, 'publication', 'Berita dipublikasi: ' . $this->title, $this);
    }

    public function reject($adminId, $notes)
    {
        $this->update([
            'status' => 'rejected',
            'reviewed_by' => $adminId,
            'reviewed_at' => now(),
            'admin_notes' => $notes,
        ]);
    }
}
