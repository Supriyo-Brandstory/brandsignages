@extends('admin.layout.main')
@section('title', 'Career Applications | ')
@section('content')
    <section class="section dashboard">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 mt-2">
                            <h5 class="card-title mb-0">Career Applications</h5>
                            <a class="btn btn-sm btn-secondary" href="{{ route('admin.careers.index') }}">
                                <i class="bi bi-briefcase"></i> Back to Job Postings
                            </a>
                        </div>

                        @if (Session::has('msg'))
                            <p id="flash-message" class="alert alert-info">{{ Session::get('msg') }}</p>
                        @endif

                        <form action="{{ route('admin.careers.applications') }}" method="GET" class="row g-2 mb-3">
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control form-control-sm"
                                    placeholder="Search candidate, email, phone..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-4">
                                <select name="job_id" class="form-select form-select-sm">
                                    <option value="">All Job Postings</option>
                                    @foreach ($jobs as $j)
                                        <option value="{{ $j->id }}" {{ request('job_id') == $j->id ? 'selected' : '' }}>
                                            {{ $j->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                                @if (request('search') || request('job_id'))
                                    <a href="{{ route('admin.careers.applications') }}" class="btn btn-sm btn-secondary ms-1">Clear</a>
                                @endif
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Candidate</th>
                                        <th>Applied Position</th>
                                        <th>Contact</th>
                                        <th>Exp / Salary</th>
                                        <th>Documents</th>
                                        <th>Monday CRM</th>
                                        <th>Applied On</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $startIndex = ($applications->currentPage() - 1) * $applications->perPage() + 1;
                                    @endphp
                                    @forelse ($applications as $app)
                                        <tr>
                                            <th scope="row">{{ $startIndex++ }}</th>
                                            <td>
                                                <strong>{{ $app->full_name }}</strong>
                                                <div class="text-muted small">{{ $app->gender }}{{ $app->current_location ? ' · ' . $app->current_location : '' }}</div>
                                            </td>
                                            <td>{{ $app->job->title ?? $app->job_title ?? 'General Application' }}</td>
                                            <td>
                                                <div>{{ $app->phone_country_code }} {{ $app->phone }}</div>
                                                <div class="text-muted small">{{ $app->email }}</div>
                                            </td>
                                            <td class="small">
                                                @if (!is_null($app->experience_years) || !is_null($app->experience_months))
                                                    <div>{{ $app->experience_years ?? 0 }}y {{ $app->experience_months ?? 0 }}m</div>
                                                @endif
                                                @if ($app->expected_salary)
                                                    <div class="text-muted">Exp: ₹{{ number_format($app->expected_salary) }}</div>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($app->resume_path)
                                                    <a href="{{ asset('storage/' . $app->resume_path) }}" target="_blank" class="badge bg-primary text-decoration-none">
                                                        Resume
                                                    </a>
                                                @endif
                                                @if ($app->additional_documents_path)
                                                    <a href="{{ asset('storage/' . $app->additional_documents_path) }}" target="_blank" class="badge bg-secondary text-decoration-none">
                                                        Docs
                                                    </a>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($app->monday_sync_status === 'synced')
                                                    <span class="badge bg-success">Synced</span>
                                                    @if ($app->monday_item_id)
                                                        <div class="text-muted small">#{{ $app->monday_item_id }}</div>
                                                    @endif
                                                @else
                                                    <span class="badge bg-warning text-dark">{{ ucfirst($app->monday_sync_status) }}</span>
                                                @endif
                                            </td>
                                            <td class="small">{{ $app->created_at?->format('d M Y') }}</td>
                                            <td>
                                                <form method="POST" action="{{ route('admin.careers.applications.destroy', $app->id) }}"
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
                                            <td colspan="9" class="text-center text-muted py-4">No applications received yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        {{ $applications->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
