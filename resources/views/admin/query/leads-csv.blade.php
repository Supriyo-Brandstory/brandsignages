@extends('admin.layout.main')
@section('title', 'Combined Leads CSV | ')
@section('content')
    <section class="section dashboard">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mt-2 mb-3">
                            <div>
                                <h5 class="card-title mb-0">Combined Leads CSV (Contacts &amp; Careers)</h5>
                                <small class="text-muted">Total records: <strong>{{ count($rows) }}</strong> &middot; File: <code>storage/app/leads/all_leads.csv</code></small>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.enquiries.export-csv', ['download' => 1]) }}" class="btn btn-sm btn-success">
                                    <i class="bi bi-download"></i> Download CSV
                                </a>
                                <a href="{{ route('contacts.index') }}" class="btn btn-sm btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Back to Contacts
                                </a>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        @foreach ($headers as $header)
                                            <th>{{ $header }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($rows as $idx => $row)
                                        <tr>
                                            <td>{{ $idx + 1 }}</td>
                                            @foreach ($headers as $colIdx => $h)
                                                @php $val = $row[$colIdx] ?? ''; @endphp
                                                <td class="small">
                                                    @if ($h === 'Monday CRM Status')
                                                        @if (strtolower($val) === 'synced')
                                                            <span class="badge bg-success">Synced</span>
                                                        @else
                                                            <span class="badge bg-warning text-dark">{{ $val ?: 'Not Synced' }}</span>
                                                        @endif
                                                    @elseif ($h === 'Lead Type')
                                                        <span class="badge {{ strtolower($val) === 'career' ? 'bg-primary' : 'bg-info text-dark' }}">{{ $val }}</span>
                                                    @elseif ($h === 'Message / Cover Letter')
                                                        {{ \Illuminate\Support\Str::limit($val, 60) }}
                                                    @else
                                                        {{ $val }}
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ count($headers) + 1 }}" class="text-center text-muted py-4">
                                                No leads recorded in CSV yet.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
