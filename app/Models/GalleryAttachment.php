<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryAttachment extends Model
{
    //
    protected $table = 'gallery_attachments';
	protected $fillable = ['gallery_id', 'attachment','original_name'];
	
    public function gallery(){
		return $this->hasMany('App\Models\Gallery', 'id');
    }
}
