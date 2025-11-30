<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'topic_id', 'title', 'slug', 'content', 'formula', 'examples', 'youtube', 'order'
    ];

    protected $casts = [
        'examples' => 'array' // store examples as JSON
    ];

    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }
}
