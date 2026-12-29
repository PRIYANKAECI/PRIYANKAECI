<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    //
    protected $fillable = [
        'title',
        'date',
        'place',
        'excerpt',
        'tags',
        'content',
         'type',
        'front_image_url',
        'm_published_date',
        'm_published_by',
        'resource_type',
        'form_token'
    ];
}
