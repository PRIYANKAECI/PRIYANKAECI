<?php
    namespace App\Models;
    use Illuminate\Database\Eloquent\Model;

class CommonSliderImage extends Model{

    protected $table = 'common_slider_images';
    protected $fillable = ['title', 'description', 'date', 'path', 'is_published', 'form_token'];

}
