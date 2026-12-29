<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberAttachment extends Model
{
    //
	protected $fillable = ['member_id', 'attachment'];
	
	public function user(){
       // return $this->belongsTo('App\User', 'user_id');
    }
}
