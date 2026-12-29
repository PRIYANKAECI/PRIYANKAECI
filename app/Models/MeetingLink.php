<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MeetingLink extends Model
{
    //
    
    protected $table = 'meeting_link';
	protected $fillable = ['name','meeting_id', 'link_desc'];
	
	public function user(){
       // return $this->belongsTo('App\User', 'user_id');
    }
}
