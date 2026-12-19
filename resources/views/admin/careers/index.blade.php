@extends('admin.layout.main')
@section('title', 'Careers & Job Postings | ')
@section('content')
    <section class="section dashboard">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 mt-2">
                            <h5 class="card-title mb-0">Job Postings</h5>
                            <div class="d-flex gap-2">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.careers.applications') }}">
                                    <i class="bi bi-people"></i> Applications ({{ $totalApplications }})
                                </a>
                                <a class="btn btn-sm btn-outline-info" href="{{ route('careers') }}" target="_blank">
                                    <i class="bi bi-box-arrow-up-right"></i> View Career Page
                                </a>
                                <a class="btn btn-sm btn-success" href="{{ route('admin.careers.create') }}">
                                    <i class="bi bi-plus-circle"></i> Post New Job
                                </a>
                            </div>
                        </div>

                        @if (Session::has('msg'))
                            <p id="flash-message" class="alert alert-info">{{ Session::get('msg') }}</p>
                        @endif

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <form action="{{ route('admin.careers.index') }}" method="GET" class="d-flex">
                                    <input type="text" name="search" class="form-control form-control-sm me-2"
                                        placeholder="Search jobs by title, department, location..." value="{{ request('search') }}">
                                    <button type="submit" class="btn btn-sm btn-primary">Search</button>
                                    @if (request('search'))
                                        <a href="{{ route('admin.careers.index') }}" class="btn btn-sm btn-secondary ms-2">Clear</a>
                                    @endif
                                </form>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Job Title</th>
                                        <th>Department</th>
                                        <th>Location</th>
                                        <th>Type</th>
                                        <th>Experience</th>
                                        <th>Applicants</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $startIndex = ($jobs->currentPage() - 1) * $jobs->perPage() + 1;
                                    @endphp
                                    @forelse ($jobs as $job)
                                        <tr>
                                            <th scope="row">{{ $startIndex++ }}</th>
                                            <td>
                                                <strong>{{ $job->title }}</strong>
                                                <div class="text-muted small">{{ $job->slug }}</div>
                                            </td>
                                            <td>{{ $job->department ?: '—' }}</td>
                                            <td>{{ $job->location ?: '—' }}</td>
                                            <td><span class="badge bg-light text-dark border">{{ $job->employment_type }}</span></td>
                                            <td>{{ $job->experience_required ?: '—' }}</td>
                                            <td>
                                                <a href="{{ route('admin.careers.applications', ['job_id' => $job->id]) }}"
                                                    class="badge bg-info text-dark text-decoration-none">
                                                    {{ $job->applications_count }}
                                                </a>
                                            </td>
                                            <td>
                                                @if ($job->status === 'active')
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-secondary">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.careers.edit', $job->id) }}" class="me-2" title="Edit">
                                                    <i class="ri-pencil-fill"></i>
                                                </a>
                                                <form method="POST" action="{{ route('admin.careers.destroy', $job->id) }}"
                                                    class="d-inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="delete-icon show_confirm" title="Delete">
                                                        <i class="ri-delete-bin-2-fill"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted py-4">
                                                No job postings found. Click <strong>Post New Job</strong> to add your first opening.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        {{ $jobs->appends(['search' => request('search')])->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
