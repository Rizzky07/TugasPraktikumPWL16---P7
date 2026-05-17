<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
      protected $fillable =[
        'title',
        'author',
        'year',
        'publisher',
        'city',
        'quantity',
        'cover',
        'bookshelf_id',
    ];

    public function bookshelf()
    {
        return $this->belongsTo(Bookshelf::class, 'bookshelf_id', 'id');
    }

    
}
