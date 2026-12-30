@extends('admin.layout.main')
@section('title', 'Monthly Leads CSV | ')
@section('content')
    <section class="section dashboard">
        <div class="row">
            <div class="col-lg-12" style="min-width: 0;">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mt-2 mb-3 gap-2">
                            <div>
                                <h5 class="card-title mb-0">Monthly Leads CSV Files</h5>
                                <small class="text-muted">Total months: <strong>{{ count($monthlyFiles) }}</strong></small>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('contacts.index') }}" class="btn btn-sm btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Back to Contacts
                                </a>
                            </div>
                        </div>

                        @php
                            $csvFileCount = count($monthlyFiles);
                        @endphp

                        <ul class="nav nav-tabs mb-3" id="monthlyListTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="mlist-contact-tab" data-bs-toggle="tab" data-bs-target="#mlist-contact" type="button" role="tab">
                                    Contact Us <span class="badge bg-info text-dark ms-1">{{ $csvFileCount }}</span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="mlist-business-tab" data-bs-toggle="tab" data-bs-target="#mlist-business" type="button" role="tab">
                                    Business Leads <span class="badge bg-success ms-1">{{ $csvFileCount }}</span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="mlist-career-tab" data-bs-toggle="tab" data-bs-target="#mlist-career" type="button" role="tab">
                                    Career <span class="badge bg-primary ms-1">{{ $csvFileCount }}</span>
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="monthlyListTabContent">
                            @foreach ([
                                ['id' => 'mlist-contact', 'active' => true, 'type' => 'contact', 'key' => 'contact', 'label' => 'Contact Us', 'badgeClass' => 'bg-info text-dark'],
                                ['id' => 'mlist-business', 'active' => false, 'type' => 'register', 'key' => 'register', 'label' => 'Business Leads', 'badgeClass' => 'bg-success'],
                                ['id' => 'mlist-career', 'active' => false, 'type' => 'career', 'key' => 'career', 'label' => 'Career', 'badgeClass' => 'bg-primary'],
                            ] as $mtab)
                                <div class="tab-pane fade {{ $mtab['active'] ? 'show active' : '' }}" id="{{ $mtab['id'] }}" role="tabpanel">
                                    <div class="table-responsive" style="min-width: 0;">
                                        <table class="table table-bordered table-hover align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Month</th>
                                                    <th>CSV File</th>
                                                    <th>{{ $mtab['label'] }} Leads</th>
                                                    <th>Size</th>
                                                    <th>Last Updated</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($monthlyFiles as $idx => $file)
                                                    @php $meta = $file[$mtab['key']]; @endphp
                                                    <tr>
                                                        <td>{{ $idx + 1 }}</td>
                                                        <td><strong>{{ $file['month_label'] }}</strong></td>
                                                        <td><code>{{ $meta['filename'] }}</code></td>
                                                        <td><span class="badge {{ $mtab['badgeClass'] }}">{{ $meta['count'] }}</span></td>
                                                        <td class="small">{{ $meta['size'] }}</td>
                                                        <td class="small text-nowrap">{{ $meta['updated_at'] }}</td>
                                                        <td class="text-nowrap">
                                                            <button type="button"
                                                                class="btn btn-sm btn-outline-secondary js-preview-csv"
                                                                data-type="{{ $mtab['type'] }}"
                                                                data-month="{{ $file['month'] }}"
                                                                data-filename="{{ $meta['filename'] }}"
                                                                data-download-url="{{ route('admin.enquiries.export-csv', ['download' => 'csv', 'type' => $mtab['type'], 'month' => $file['month']]) }}">
                                                                <i class="bi bi-eye"></i> View
                                                            </button>
                                                            <a href="{{ route('admin.enquiries.export-csv', ['download' => 'csv', 'type' => $mtab['type'], 'month' => $file['month']]) }}" class="btn btn-sm btn-outline-primary">
                                                                <i class="bi bi-filetype-csv"></i> Download CSV
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class="text-center text-muted py-4">No CSV files generated yet.</td>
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

    <!-- CSV Preview Modal -->
    <div class="modal fade" id="csvPreviewModal" tabindex="-1" aria-labelledby="csvPreviewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="csvPreviewModalLabel">CSV Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="csvPreviewLoading" class="text-center py-4 text-muted">Loading CSV data...</div>
                    <div id="csvPreviewTableWrap" class="table-responsive d-none" style="min-width: 0;">
                        <table class="table table-sm table-bordered table-hover align-middle mb-0" style="font-size: 13px; white-space: nowrap;">
                            <thead class="table-light" id="csvPreviewHead"></thead>
                            <tbody id="csvPreviewBody"></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="#" id="csvPreviewDownloadBtn" class="btn btn-sm btn-primary">
                        <i class="bi bi-filetype-csv"></i> Download CSV
                    </a>
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('csvPreviewModal');
            const titleEl = document.getElementById('csvPreviewModalLabel');
            const loadingEl = document.getElementById('csvPreviewLoading');
            const wrapEl = document.getElementById('csvPreviewTableWrap');
            const headEl = document.getElementById('csvPreviewHead');
            const bodyEl = document.getElementById('csvPreviewBody');
            const downloadBtn = document.getElementById('csvPreviewDownloadBtn');
            const baseUrl = "{{ route('admin.enquiries.export-csv') }}";

            function esc(str) {
                return String(str ?? '').replace(/[&<>"']/g, function (m) {
                    return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
                });
            }

            document.querySelectorAll('.js-preview-csv').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const type = this.getAttribute('data-type');
                    const month = this.getAttribute('data-month');
                    const filename = this.getAttribute('data-filename');
                    const downloadUrl = this.getAttribute('data-download-url');

                    titleEl.textContent = filename;
                    downloadBtn.href = downloadUrl;
                    loadingEl.classList.remove('d-none');
                    loadingEl.textContent = 'Loading CSV data...';
                    wrapEl.classList.add('d-none');
                    headEl.innerHTML = '';
                    bodyEl.innerHTML = '';

                    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modal.show();

                    fetch(baseUrl + '?preview=1&type=' + encodeURIComponent(type) + '&month=' + encodeURIComponent(month), {
                        headers: { 'Accept': 'application/json' }
                    })
                    .then(r => r.json())
                    .then(data => {
                        loadingEl.classList.add('d-none');
                        wrapEl.classList.remove('d-none');

                        let ths = '<tr><th>#</th>' + (data.headers || []).map(h => '<th>' + esc(h) + '</th>').join('') + '</tr>';
                        headEl.innerHTML = ths;

                        const rows = data.rows || [];
                        if (rows.length === 0) {
                            bodyEl.innerHTML = '<tr><td colspan="' + ((data.headers || []).length + 1) + '" class="text-center text-muted py-3">No leads in this CSV yet.</td></tr>';
                            return;
                        }

                        bodyEl.innerHTML = rows.map(function (row, idx) {
                            const tds = (data.headers || []).map(function (_, colIdx) {
                                const val = row[colIdx] ?? '';
                                return '<td style="max-width: 260px; overflow: hidden; text-overflow: ellipsis;">' + esc(val) + '</td>';
                            }).join('');
                            return '<tr><td>' + (idx + 1) + '</td>' + tds + '</tr>';
                        }).join('');
                    })
                    .catch(function () {
                        loadingEl.textContent = 'Failed to load CSV preview.';
                    });
                });
            });
        });
    </script>
@endsection
