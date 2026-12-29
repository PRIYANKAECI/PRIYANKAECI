<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Resource extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'resource_type_id', 'resource_type_sub_cat_id', 'election_calendar', 'tag_id', 'user_id', 'title', 'short_description', 'description', 'author', 'url', 'publication_date', 'attachment', 'display_image', 'no_of_downloads', 'is_published', 'is_featured', 'form_token'
    ];

    public function resource_attachment(){
		  return $this->hasMany('App\Models\ResourceAttachment', 'resource_id');
    }

    public function resource_preview_thumb(){
      return $this->hasMany('App\Models\ResourcePreviewThumb', 'resource_id');
    }

}
