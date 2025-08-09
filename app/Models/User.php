<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'phone', 'bio', 'avatar', 'total_points'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_active_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relationships
    public function newsSubmissions()
    {
        return $this->hasMany(NewsSubmission::class);
    }

    public function points()
    {
        return $this->hasMany(UserPoint::class);
    }

    public function reviewedSubmissions()
    {
        return $this->hasMany(NewsSubmission::class, 'reviewed_by');
    }

    // Scopes
    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeUsers($query)
    {
        return $query->where('role', 'user');
    }

    public function scopeActiveContributors($query)
    {
        return $query->where('total_points', '>', 0)
                    ->orderBy('total_points', 'desc');
    }

    // Accessors & Mutators
    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            return asset('storage/avatars/' . $this->avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=1e40af&color=fff&size=200';
    }

    public function getIsAdminAttribute()
    {
        return $this->role === 'admin';
    }

    public function getSubmissionStatsAttribute()
    {
        return [
            'total' => $this->newsSubmissions()->count(),
            'published' => $this->newsSubmissions()->where('status', 'published')->count(),
            'pending' => $this->newsSubmissions()->where('status', 'pending')->count(),
            'accuracy_rate' => $this->calculateAccuracyRate(),
        ];
    }

    // Helper Methods
    public function calculateAccuracyRate()
    {
        $total = $this->newsSubmissions()->whereIn('status', ['approved', 'published', 'rejected'])->count();
        if ($total === 0) return 0;
        
        $approved = $this->newsSubmissions()->whereIn('status', ['approved', 'published'])->count();
        return round(($approved / $total) * 100);
    }

    public function addPoints($points, $type, $description, $newsSubmission = null, $metadata = null)
    {
        $this->points()->create([
            'points' => $points,
            'type' => $type,
            'description' => $description,
            'news_submission_id' => $newsSubmission?->id,
            'metadata' => $metadata,
        ]);

        $this->increment('total_points', $points);
    }
}

