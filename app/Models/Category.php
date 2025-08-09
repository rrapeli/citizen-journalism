<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'icon', 'color', 'is_active', 'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function newsSubmissions()
    {
        return $this->hasMany(NewsSubmission::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    // Accessors
    public function getSubmissionCountAttribute()
    {
        return $this->newsSubmissions()->count();
    }

    public function getActiveSubmissionCountAttribute()
    {
        return $this->newsSubmissions()->whereIn('status', ['pending', 'under_review', 'approved'])->count();
    }

    public function getPublishedSubmissionCountAttribute()
    {
        return $this->newsSubmissions()->where('status', 'published')->count();
    }

    // Mutators
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }
}
