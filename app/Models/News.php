<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    //
    protected $fillable = [
        'title',
        'content',
        'tags',
        'news_published_date',
        'resource_type',
        'form_token'
    ];
}
