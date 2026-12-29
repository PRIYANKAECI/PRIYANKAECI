<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    //
	protected $fillable = ['title', 'description', 'event_coordinator', 'tags', 'start_date', 'end_date', 'venue', 'video_link', 'url', 'remarks', 'user_id', 'tags', 'resource_type', 'form_token'];

	public function event_attachment(){
		return $this->hasMany('App\Models\EventAttachment', 'event_id');
    }


}
