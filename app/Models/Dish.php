<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Dish extends Model
{
    use HasFactory;
    protected $fillable= ['category_id','name','slug','price','image_path','is_popular','description'];
    protected $appends = ['image_url'];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlAttribute()
    {
        return $this->image_path
            ? Storage::disk('s3')->url($this->image_path)
            : null;
    }
}
