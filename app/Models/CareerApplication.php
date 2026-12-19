<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CareerApplication extends Model
{
    use HasFactory;

    protected $table = 'career_applications';

    protected $fillable = [
        'career_job_id',
        'job_title',
        'full_name',
        'phone_country_code',
        'phone_country_iso',
        'phone',
        'email',
        'gender',
        'nationality',
        'nationality_code',
        'resume_path',
        'additional_documents_path',
        'date_of_birth',
        'experience_years',
        'experience_months',
        'current_salary',
        'expected_salary',
        'available_to_join_days',
        'current_location',
        'experience_details',
        'education_details',
        'skills',
        'monday_item_id',
        'monday_sync_status',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function job()
    {
        return $this->belongsTo(CareerJob::class, 'career_job_id');
    }
}
