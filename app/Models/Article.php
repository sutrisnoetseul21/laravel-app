<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'thumbnail',
        'excerpt',
        'content',  // Field yang benar sesuai migration
        'user_id',
        'status',
        'views',
    ];

    // Increment views when article is accessed
    public function incrementViews()
    {
        $this->increment('views');
    }

    // Definisi relasi dengan User (penulis artikel)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}