<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    //
	protected $fillable = ['title', 'description', 'tag_id', 'user_id', 'is_published', 'resource_type'];
	
	public function member_attachment(){
		return $this->hasMany('App\Models\MemberAttachment', 'member_id');
    }


}
