<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    //
    protected $table = 'galleries';
    protected $fillable = [
        'id',
        'title',
        'category',
        'description',
         'tags',
        'event_date',
        'event_place',
        'resource_type',
        'user_id',
        'form_token'
    ];
    public function gallery_attachment(){
		return $this->hasMany('App\Models\GalleryAttachment', 'gallery_id');
    }
}
