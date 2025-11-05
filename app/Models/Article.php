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
        'content',
        'user_id',
        'status',
        'views',
    ];

    // Definisi relasi dengan User (penulis artikel)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}