@extends('admin.layout.main')
@section('title', 'Bulk Upload Blogs | ')
@section('content')
    <section class="section dashboard">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mt-2 mb-3">
                            <div>
                                <h5 class="card-title mb-0">Bulk Blog Upload (CSV &amp; HTML + Images ZIP)</h5>
                                <small class="text-muted">Upload blogs in bulk with automatic header/footer cleanup, SEO sync, and sitemap updates.</small>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('blogs.demo', 'csv') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-filetype-csv"></i> Demo CSV
                                </a>
                                <a href="{{ route('blogs.demo', 'zip') }}" class="btn btn-sm btn-outline-dark">
                                    <i class="bi bi-file-earmark-zip"></i> Demo ZIP (HTML + CSV + Images)
                                </a>
                                <a href="{{ route('blogs.index') }}" class="btn btn-sm btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Back to Blogs
                                </a>
                            </div>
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

                        @if (session('bulk_results'))
                            @php $res = session('bulk_results'); @endphp
                            <div class="row g-3 mb-4">
                                <div class="col-md-3 col-6">
                                    <div class="p-3 rounded border bg-success bg-opacity-10">
                                        <div class="small text-muted">Created</div>
                                        <div class="fs-4 fw-bold text-success">{{ $res['created'] ?? 0 }}</div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="p-3 rounded border bg-primary bg-opacity-10">
                                        <div class="small text-muted">Updated</div>
                                        <div class="fs-4 fw-bold text-primary">{{ $res['updated'] ?? 0 }}</div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="p-3 rounded border bg-warning bg-opacity-10">
                                        <div class="small text-muted">Skipped</div>
                                        <div class="fs-4 fw-bold text-warning">{{ $res['skipped'] ?? 0 }}</div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="p-3 rounded border bg-danger bg-opacity-10">
                                        <div class="small text-muted">Failed</div>
                                        <div class="fs-4 fw-bold text-danger">{{ $res['failed'] ?? 0 }}</div>
                                    </div>
                                </div>
                            </div>

                            @if (!empty($res['items']))
                                <div class="table-responsive mb-4">
                                    <table class="table table-sm table-bordered align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Title</th>
                                                <th>Slug</th>
                                                <th>Status</th>
                                                <th>Message</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($res['items'] as $idx => $item)
                                                <tr>
                                                    <td>{{ $idx + 1 }}</td>
                                                    <td>{{ $item['title'] }}</td>
                                                    <td><code>{{ $item['slug'] }}</code></td>
                                                    <td>
                                                        @if ($item['status'] === 'created')
                                                            <span class="badge bg-success">Created</span>
                                                        @elseif ($item['status'] === 'updated')
                                                            <span class="badge bg-primary">Updated</span>
                                                        @elseif ($item['status'] === 'skipped')
                                                            <span class="badge bg-warning text-dark">Skipped</span>
                                                        @else
                                                            <span class="badge bg-danger">Failed</span>
                                                        @endif
                                                    </td>
                                                    <td class="small">{{ $item['message'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        @endif

                        <form action="{{ route('blogs.bulk-upload.process') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label for="bulk_file" class="form-label fw-bold">Upload File (.csv, .zip, .txt) <span class="text-danger">*</span></label>
                                    <input type="file" name="bulk_file" id="bulk_file" class="form-control" accept=".csv,.zip,.txt" required>
                                    <div class="form-text">
                                        Upload a <code>.csv</code> file or a <code>.zip</code> archive containing <code>.html</code>/<code>.htm</code> files (or <code>.csv</code>) and an <code>images/</code> folder.
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label for="default_category_id" class="form-label fw-bold">Default Category <span class="text-danger">*</span></label>
                                    <select name="default_category_id" id="default_category_id" class="form-select" required>
                                        <option value="">-- Select Default Category --</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ old('default_category_id') == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text">Fallback when CSV or HTML <code>&lt;meta name="category"&gt;</code> is blank.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="default_sub_category_id" class="form-label fw-bold">Default Sub-Category (Optional)</label>
                                    <select name="default_sub_category_id" id="default_sub_category_id" class="form-select">
                                        <option value="">-- Auto-select or create --</option>
                                        @foreach ($subcategories as $sub)
                                            <option value="{{ $sub->id }}" data-category="{{ $sub->blog_category_id }}">
                                                {{ $sub->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text">Dynamically filtered when Default Category changes.</div>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold d-block">Duplicate Slug Handling <span class="text-danger">*</span></label>
                                    <div class="d-flex flex-wrap gap-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="update_mode" id="mode_update" value="update_existing" checked>
                                            <label class="form-check-label" for="mode_update">
                                                <strong>Update Existing</strong> (overwrite post with matching slug)
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="update_mode" id="mode_new_slug" value="create_new_slug">
                                            <label class="form-check-label" for="mode_new_slug">
                                                <strong>Create New Slug</strong> (append <code>-1</code>, <code>-2</code>, ...)
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="update_mode" id="mode_skip" value="skip_existing">
                                            <label class="form-check-label" for="mode_skip">
                                                <strong>Skip Existing</strong>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="d-flex flex-wrap gap-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="sync_seo" id="sync_seo" value="1" checked>
                                            <label class="form-check-label" for="sync_seo">
                                                <strong>Auto-sync SEO Meta Tags</strong> (updates <code>seos</code> table for <code>blogs/{slug}</code>)
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="sync_sitemap" id="sync_sitemap" value="1" checked>
                                            <label class="form-check-label" for="sync_sitemap">
                                                <strong>Auto-add to Sitemap</strong> (updates <code>/sitemap.xml</code>)
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-cloud-upload"></i> Start Bulk Upload
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const catSelect = document.getElementById('default_category_id');
            const subSelect = document.getElementById('default_sub_category_id');
            const baseSubUrl = "{{ url('admin/blogs/subcategories-by-category') }}";

            if (catSelect && subSelect) {
                catSelect.addEventListener('change', function () {
                    const catId = this.value;
                    subSelect.innerHTML = '<option value="">-- Auto-select or create --</option>';
                    if (!catId) return;

                    fetch(baseSubUrl + '/' + catId, {
                        headers: { 'Accept': 'application/json' }
                    })
                    .then(r => r.json())
                    .then(items => {
                        items.forEach(item => {
                            const opt = document.createElement('option');
                            opt.value = item.id;
                            opt.textContent = item.name;
                            subSelect.appendChild(opt);
                        });
                    })
                    .catch(() => {});
                });
            }
        });
    </script>
@endsection
