<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tag extends Model
{   
    use HasFactory;

    protected $fillable =
    [
        'name',
        'slug',
        'type',
        'translations',
        'user_id',

    ];

    public function user()
    {
        $this->belongsTo(User::class, 'user_id');
    }

    public function posts()
    {
        $this->belongsToMany(Post::class, 'tag_post');
    }
}
