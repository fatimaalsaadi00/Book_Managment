<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title', 'author_id', 'description',
    ];
    public function author()
    {
        return $this->belongsTo(Author::class);
}
    public function categories()
{
    return $this->belongsToMany(Category::class);
}
}