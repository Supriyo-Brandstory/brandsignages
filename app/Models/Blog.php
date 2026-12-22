<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'blog_sub_category_id',
        'title',
        'content',
        'image',
        'gallery_images',
        'slug',
        'topic',
        'reding_time',
    ];

    protected $casts = [
        'gallery_images' => 'array',
    ];

    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image)) {
            return null;
        }
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }
        if (str_starts_with($this->image, '/uploads/') || str_starts_with($this->image, 'uploads/')) {
            return asset(ltrim($this->image, '/'));
        }
        return asset('storage/' . ltrim($this->image, '/'));
    }

    public function subCategory()
    {
        // return $this->belongsTo(BlogSubCategory::class);
        return $this->belongsTo(BlogSubCategory::class, 'blog_sub_category_id', 'id');
    }
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($blog) {
            if (empty($blog->slug)) {
                $blog->slug = Str::slug($blog->title, '-');
            }
        });
    }
}
