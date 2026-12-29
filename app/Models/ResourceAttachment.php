<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceAttachment extends Model
{
    //
	protected $fillable = ['resource_id', 'attachment', 'file_name', 'file_size'];
	
	public function user(){
       // return $this->belongsTo('App\User', 'user_id');
    }
}
