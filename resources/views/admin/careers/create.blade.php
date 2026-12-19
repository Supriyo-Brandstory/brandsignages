@extends('admin.layout.main')
@section('title', 'Post New Job | ')
@section('content')
    <section class="section dashboard">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3 mt-2">
                            <h5 class="card-title mb-0">Post New Job</h5>
                            <a href="{{ route('admin.careers.index') }}" class="btn btn-sm btn-secondary">Back to Jobs</a>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.careers.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Job Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" value="{{ old('title') }}"
                                        placeholder="e.g. Senior Graphic Designer" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Slug (Optional)</label>
                                    <input type="text" name="slug" class="form-control" value="{{ old('slug') }}"
                                        placeholder="Auto-generated from title if blank">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Department</label>
                                    <input type="text" name="department" class="form-control" value="{{ old('department') }}"
                                        placeholder="e.g. Design & Production">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Location</label>
                                    <input type="text" name="location" class="form-control" value="{{ old('location', 'Bangalore, India') }}"
                                        placeholder="e.g. Bangalore, India">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Employment Type <span class="text-danger">*</span></label>
                                    <select name="employment_type" class="form-select" required>
                                        @foreach (['Full-time', 'Part-time', 'Contract', 'Internship', 'Remote'] as $type)
                                            <option value="{{ $type }}" {{ old('employment_type', 'Full-time') === $type ? 'selected' : '' }}>
                                                {{ $type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Experience Required</label>
                                    <input type="text" name="experience_required" class="form-control" value="{{ old('experience_required') }}"
                                        placeholder="e.g. 2 - 4 Years">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Salary Range (Optional)</label>
                                    <input type="text" name="salary_range" class="form-control" value="{{ old('salary_range') }}"
                                        placeholder="e.g. ₹3.5L - ₹6L / year">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">Status</label>
                                    <select name="status" class="form-select" required>
                                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">Sort Order</label>
                                    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}" min="0">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Job Description</label>
                                    <textarea name="description" class="form-control" rows="5"
                                        placeholder="Describe the role, responsibilities, and day-to-day work...">{{ old('description') }}</textarea>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Requirements &amp; Qualifications</label>
                                    <textarea name="requirements" class="form-control" rows="4"
                                        placeholder="List required skills, tools, or qualifications (one per line)...">{{ old('requirements') }}</textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">Create Job Posting</button>
                                    <a href="{{ route('admin.careers.index') }}" class="btn btn-secondary">Cancel</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
