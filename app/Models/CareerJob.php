<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CareerJob extends Model
{
    use HasFactory;

    protected $table = 'career_jobs';

    protected $fillable = [
        'title',
        'slug',
        'department',
        'location',
        'employment_type',
        'experience_required',
        'salary_range',
        'description',
        'requirements',
        'status',
        'sort_order',
    ];

    public function applications()
    {
        return $this->hasMany(CareerApplication::class, 'career_job_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($job) {
            if (empty($job->slug)) {
                $baseSlug = Str::slug($job->title, '-');
                $slug = $baseSlug;
                $counter = 1;
                while (static::where('slug', $slug)->where('id', '!=', $job->id ?? 0)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }
                $job->slug = $slug;
            }
        });
    }
}
