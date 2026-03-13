<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'system_email',
        'send_email',
        'favicon_image',
        'logo',
        'preloader_image',
        'about_us_footer',
        'meta_author',
        'meta_keyword',
        'meta_description',
        'is_sunday_enable'
    ];

    public function faviconImage(){
        return $this->belongsTo(UploadImage::class,'favicon_image');
    }
    public function logoImage(){
        return $this->belongsTo(UploadImage::class,'logo');
    }
    public function preloaderImage(){
        return $this->belongsTo(UploadImage::class,'preloader_image');
    }

}
