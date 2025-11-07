<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = 
    [
        'name',
        'slug',
        'user_id',
    ];

    public function user()
    {
        $this->belongsTo(User::class, 'categories');
    }

    public function posts()
    {
        $this->belongsToMany(Post::class, 'category_post');
    }
}
