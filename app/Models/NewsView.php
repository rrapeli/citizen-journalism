<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsView extends Model
{
    use HasFactory;

    protected $fillable = [
        'news_submission_id', 'ip_address', 'user_agent', 'viewed_at'
    ];

    protected $casts = [
        'viewed_at' => 'datetime',
    ];

    public $timestamps = false;

    // Relationships
    public function newsSubmission()
    {
        return $this->belongsTo(NewsSubmission::class);
    }
}

