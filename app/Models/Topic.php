<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Topic extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'description', 'background_type', 'thumbnail'
    ];

    public function pages()
    {
        return $this->hasMany(Page::class)->orderBy('order');
    }
}
