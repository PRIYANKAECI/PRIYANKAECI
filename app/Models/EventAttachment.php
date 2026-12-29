<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventAttachment extends Model
{
    //
	protected $fillable = ['event_id', 'attachment'];
	
	public function user(){
       // return $this->belongsTo('App\User', 'user_id');
    }
}
