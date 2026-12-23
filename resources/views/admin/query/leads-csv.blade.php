@extends('admin.layout.main')
@section('title', 'Leads Sheet | ')
@section('content')
    <style>
        .leads-sheet-card {
            min-width: 0;
        }
        .leads-table-scroll {
            width: 100%;
            min-width: 0;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .leads-table-scroll table {
            white-space: nowrap;
            font-size: 13px;
        }
        .leads-table-scroll td.wrap-col {
            white-space: normal;
            min-width: 200px;
            max-width: 320px;
        }
    </style>

    <section class="section dashboard">
        <div class="row">
            <div class="col-lg-12 leads-sheet-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mt-2 mb-3 gap-2">
                            <div>
                                <h5 class="card-title mb-0">Leads Sheet (Contact Us &amp; Career)</h5>
                                <small class="text-muted">
                                    Contact: <strong>{{ count($contactRows) }}</strong> &middot;
                                    Career: <strong>{{ count($careerRows) }}</strong> &middot;
                                    Total: <strong>{{ count($allRows) }}</strong>
                                </small>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('admin.enquiries.export-csv', ['download' => 'xlsx']) }}" class="btn btn-sm btn-success">
                                    <i class="bi bi-file-earmark-excel"></i> Download Excel (.xlsx)
                                </a>
                                <a href="{{ route('admin.enquiries.export-csv', ['download' => 'csv', 'type' => 'all']) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-filetype-csv"></i> Download All CSV
                                </a>
                                <a href="{{ route('contacts.index') }}" class="btn btn-sm btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Back to Contacts
                                </a>
                            </div>
                        </div>

                        <!-- Bootstrap Tabs -->
                        <ul class="nav nav-tabs mb-3" id="leadsSheetTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tab-contact-btn" data-bs-toggle="tab" data-bs-target="#tab-contact" type="button" role="tab">
                                    Contact Us <span class="badge bg-info text-dark ms-1">{{ count($contactRows) }}</span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-career-btn" data-bs-toggle="tab" data-bs-target="#tab-career" type="button" role="tab">
                                    Career <span class="badge bg-primary ms-1">{{ count($careerRows) }}</span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-all-btn" data-bs-toggle="tab" data-bs-target="#tab-all" type="button" role="tab">
                                    All Leads <span class="badge bg-secondary ms-1">{{ count($allRows) }}</span>
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="leadsSheetTabContent">
                            @foreach ([
                                ['id' => 'tab-contact', 'active' => true, 'type' => 'contact', 'label' => 'Contact Us CSV', 'rows' => $contactRows],
                                ['id' => 'tab-career', 'active' => false, 'type' => 'career', 'label' => 'Career CSV', 'rows' => $careerRows],
                                ['id' => 'tab-all', 'active' => false, 'type' => 'all', 'label' => 'All Leads CSV', 'rows' => $allRows],
                            ] as $tab)
                                <div class="tab-pane fade {{ $tab['active'] ? 'show active' : '' }}" id="{{ $tab['id'] }}" role="tabpanel">
                                    <div class="d-flex justify-content-end mb-2">
                                        <a href="{{ route('admin.enquiries.export-csv', ['download' => 'csv', 'type' => $tab['type']]) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-download"></i> Download {{ $tab['label'] }}
                                        </a>
                                    </div>
                                    <div class="leads-table-scroll">
                                        <table class="table table-sm table-bordered table-hover align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>#</th>
                                                    @foreach ($headers as $header)
                                                        <th>{{ $header }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($tab['rows'] as $idx => $row)
                                                    <tr>
                                                        <td>{{ $idx + 1 }}</td>
                                                        @foreach ($headers as $colIdx => $h)
                                                            @php $val = $row[$colIdx] ?? ''; @endphp
                                                            <td class="{{ $h === 'Message / Cover Letter' ? 'wrap-col' : '' }}">
                                                                @if ($h === 'Monday CRM Status')
                                                                    @if (strtolower($val) === 'synced')
                                                                        <span class="badge bg-success">Synced</span>
                                                                    @else
                                                                        <span class="badge bg-warning text-dark">{{ $val ?: 'Not Synced' }}</span>
                                                                    @endif
                                                                @elseif ($h === 'Monday CRM Item ID')
                                                                    @if (!empty($val))
                                                                        <code>#{{ $val }}</code>
                                                                    @else
                                                                        <span class="text-muted">—</span>
                                                                    @endif
                                                                @elseif ($h === 'Lead Type')
                                                                    <span class="badge {{ strtolower($val) === 'career' ? 'bg-primary' : 'bg-info text-dark' }}">{{ $val }}</span>
                                                                @elseif ($h === 'Page URL' && (str_starts_with($val, 'http://') || str_starts_with($val, 'https://')))
                                                                    <a href="{{ $val }}" target="_blank" rel="noopener">{{ \Illuminate\Support\Str::limit($val, 42) }}</a>
                                                                @elseif ($h === 'Message / Cover Letter')
                                                                    {{ \Illuminate\Support\Str::limit($val, 90) }}
                                                                @else
                                                                    {{ $val }}
                                                                @endif
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="{{ count($headers) + 1 }}" class="text-center text-muted py-4">
                                                            No records in this tab yet.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
