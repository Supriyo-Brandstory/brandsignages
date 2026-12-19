@extends('frontend.layout.appLayout')
@section('content')
<style>
    .career-detail-hero {
        background: linear-gradient(135deg, #161616 0%, #2a1914 100%);
        color: #ffffff;
        padding: 48px 0 40px;
        font-family: 'Roboto', sans-serif;
    }
    .career-back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #ff8a6b;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 14px;
    }
    .career-back-link:hover {
        color: #ffb19d;
    }
    .career-detail-hero h1 {
        font-family: 'Lora', serif;
        font-size: 34px;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 12px;
    }
    .career-detail-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .career-detail-tag {
        font-size: 13px;
        font-weight: 500;
        padding: 5px 12px;
        border-radius: 6px;
        background: rgba(255, 255, 255, 0.12);
        color: #f3f4f6;
    }
    .career-detail-tag.type {
        background: rgba(228, 61, 18, 0.28);
        color: #ffb19d;
        border: 1px solid rgba(228, 61, 18, 0.45);
    }
    .career-detail-body {
        padding: 48px 0 76px;
        background: #f9f9fb;
        font-family: 'Roboto', sans-serif;
    }
    .job-details-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 28px;
        position: sticky;
        top: 90px;
    }
    .job-details-card h3 {
        font-family: 'Lora', serif;
        font-size: 21px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 12px;
    }
    .job-details-section {
        margin-bottom: 24px;
    }
    .job-details-section:last-child {
        margin-bottom: 0;
    }
    .job-details-text {
        font-size: 15px;
        line-height: 1.7;
        color: #4b5563;
    }
    .job-summary-list {
        list-style: none;
        padding: 0;
        margin: 0 0 22px 0;
        border: 1px solid #eef0f3;
        border-radius: 10px;
        overflow: hidden;
    }
    .job-summary-list li {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 11px 14px;
        font-size: 14px;
        border-bottom: 1px solid #eef0f3;
    }
    .job-summary-list li:last-child {
        border-bottom: none;
    }
    .job-summary-label {
        color: #6b7280;
        font-weight: 500;
    }
    .job-summary-value {
        color: #111827;
        font-weight: 600;
        text-align: right;
    }
    @media (max-width: 991px) {
        .job-details-card {
            position: static;
            margin-bottom: 8px;
        }
    }
    @media (max-width: 767px) {
        .career-detail-hero {
            padding: 34px 0 28px;
        }
        .career-detail-hero h1 {
            font-size: 26px;
        }
        .career-detail-body {
            padding: 28px 0 48px;
        }
        .job-details-card {
            padding: 20px 18px;
        }
        .job-summary-list li {
            flex-direction: column;
            gap: 2px;
        }
        .job-summary-value {
            text-align: left;
        }
    }
</style>

<section class="career-detail-hero">
    <div class="container">
        <a href="{{ route('careers') }}" class="career-back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to All Open Positions
        </a>
        <h1>{{ $job->title }}</h1>
        <div class="career-detail-tags">
            <span class="career-detail-tag type">{{ $job->employment_type }}</span>
            @if ($job->department)
                <span class="career-detail-tag"><i class="fa-solid fa-layer-group me-1"></i>{{ $job->department }}</span>
            @endif
            @if ($job->location)
                <span class="career-detail-tag"><i class="fa-solid fa-location-dot me-1"></i>{{ $job->location }}</span>
            @endif
            @if ($job->experience_required)
                <span class="career-detail-tag"><i class="fa-solid fa-briefcase me-1"></i>{{ $job->experience_required }}</span>
            @endif
            @if ($job->salary_range)
                <span class="career-detail-tag"><i class="fa-solid fa-indian-rupee-sign me-1"></i>{{ $job->salary_range }}</span>
            @endif
        </div>
    </div>
</section>

<section class="career-detail-body">
    <div class="container">
        <div class="row g-4 align-items-start">
            <!-- Left Column: Job Details -->
            <div class="col-lg-5">
                <div class="job-details-card">
                    <h3>Job Overview</h3>
                    <ul class="job-summary-list">
                        <li>
                            <span class="job-summary-label">Position</span>
                            <span class="job-summary-value">{{ $job->title }}</span>
                        </li>
                        <li>
                            <span class="job-summary-label">Employment Type</span>
                            <span class="job-summary-value">{{ $job->employment_type }}</span>
                        </li>
                        @if ($job->department)
                            <li>
                                <span class="job-summary-label">Department</span>
                                <span class="job-summary-value">{{ $job->department }}</span>
                            </li>
                        @endif
                        @if ($job->location)
                            <li>
                                <span class="job-summary-label">Location</span>
                                <span class="job-summary-value">{{ $job->location }}</span>
                            </li>
                        @endif
                        @if ($job->experience_required)
                            <li>
                                <span class="job-summary-label">Experience</span>
                                <span class="job-summary-value">{{ $job->experience_required }}</span>
                            </li>
                        @endif
                        @if ($job->salary_range)
                            <li>
                                <span class="job-summary-label">Salary Range</span>
                                <span class="job-summary-value">{{ $job->salary_range }}</span>
                            </li>
                        @endif
                    </ul>

                    @if ($job->description)
                        <div class="job-details-section">
                            <h3>Job Description</h3>
                            <div class="job-details-text">{!! nl2br(e($job->description)) !!}</div>
                        </div>
                    @endif

                    @if ($job->requirements)
                        <div class="job-details-section">
                            <h3>Requirements &amp; Qualifications</h3>
                            <div class="job-details-text">{!! nl2br(e($job->requirements)) !!}</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column: Application Form -->
            <div class="col-lg-7">
                @include('frontend.partials.career-form', ['job' => $job])
            </div>
        </div>
    </div>
</section>
@endsection
