@extends('frontend.layout.appLayout')
@section('content')
<style>
    .career-hero {
        background: linear-gradient(135deg, #1b1b1b 0%, #2c221d 100%);
        color: #ffffff;
        padding: 72px 0 56px;
    }
    .career-hero .career-badge {
        display: inline-block;
        background: rgba(230, 81, 0, 0.18);
        color: #ff8a50;
        border: 1px solid rgba(255, 138, 80, 0.35);
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 14px;
    }
    .career-hero h1 {
        font-size: 40px;
        font-weight: 700;
        margin-bottom: 14px;
        color: #ffffff;
    }
    .career-hero p {
        font-size: 17px;
        color: #d6d6d6;
        max-width: 680px;
        margin: 0 auto;
    }
    .career-jobs-section {
        padding: 56px 0 72px;
        background: #f8f9fb;
    }
    .career-section-title {
        font-size: 30px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 8px;
    }
    .career-section-subtitle {
        color: #5f6672;
        margin-bottom: 32px;
    }
    .job-card {
        background: #ffffff;
        border: 1px solid #e6e8ec;
        border-radius: 14px;
        padding: 24px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .job-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
        border-color: #e65100;
    }
    .job-card-title {
        font-size: 20px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 10px;
    }
    .job-meta-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
    }
    .job-meta-tag {
        font-size: 12px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 6px;
        background: #f3f4f6;
        color: #374151;
    }
    .job-meta-tag.type {
        background: #fff3e0;
        color: #e65100;
    }
    .job-desc {
        font-size: 14px;
        color: #4b5563;
        line-height: 1.6;
        margin-bottom: 18px;
    }
    .btn-apply-job {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: #e65100;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 11px 18px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.2s ease;
        width: 100%;
    }
    .btn-apply-job:hover {
        background: #cc4700;
        color: #ffffff;
    }
    .career-form-wrapper {
        max-width: 920px;
        margin: 0 auto;
    }
    @media (max-width: 767px) {
        .career-hero h1 {
            font-size: 30px;
        }
    }
</style>

<section class="career-hero text-center">
    <div class="container">
        <span class="career-badge">Careers at Brand Signages</span>
        <h1>Build Iconic Brands With Us</h1>
        <p>Join our team of designers, fabricators, engineers, and project specialists crafting high-impact signage solutions across India.</p>
    </div>
</section>

<section class="career-jobs-section">
    <div class="container">
        @if ($jobs->count() > 0)
            <div class="text-center">
                <h2 class="career-section-title">Open Positions</h2>
                <p class="career-section-subtitle">Select a role to view full job details and submit your application.</p>
            </div>

            <div class="row g-4">
                @foreach ($jobs as $job)
                    <div class="col-lg-6 col-md-6">
                        <div class="job-card">
                            <div>
                                <h3 class="job-card-title">{{ $job->title }}</h3>
                                <div class="job-meta-tags">
                                    <span class="job-meta-tag type">{{ $job->employment_type }}</span>
                                    @if ($job->department)
                                        <span class="job-meta-tag"><i class="fa-solid fa-layer-group me-1"></i>{{ $job->department }}</span>
                                    @endif
                                    @if ($job->location)
                                        <span class="job-meta-tag"><i class="fa-solid fa-location-dot me-1"></i>{{ $job->location }}</span>
                                    @endif
                                    @if ($job->experience_required)
                                        <span class="job-meta-tag"><i class="fa-solid fa-briefcase me-1"></i>{{ $job->experience_required }}</span>
                                    @endif
                                    @if ($job->salary_range)
                                        <span class="job-meta-tag"><i class="fa-solid fa-indian-rupee-sign me-1"></i>{{ $job->salary_range }}</span>
                                    @endif
                                </div>
                                @if ($job->description)
                                    <div class="job-desc">{{ \Illuminate\Support\Str::limit(strip_tags($job->description), 180) }}</div>
                                @endif
                            </div>
                            <a href="{{ route('careers.show', $job->slug) }}" class="btn-apply-job">
                                View Details &amp; Apply <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center mb-4">
                <h2 class="career-section-title">Apply to Join Our Team</h2>
                <p class="career-section-subtitle">We don't have specific openings listed right now, but we are always looking for talented individuals. Submit your application below.</p>
            </div>
            <div class="career-form-wrapper">
                @include('frontend.partials.career-form', ['job' => null])
            </div>
        @endif
    </div>
</section>
@endsection
