@extends('admin.layout.main')
@section('title', 'Blogs | ')
@section('content')
    <section class="section dashboard">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">All Blogs</h5>
                        @if (Session::has('msg'))
                            <p id="flash-message" class="alert alert-info">{{ Session::get('msg') }}</p>
                        @endif
                        @if (Session::has('error'))
                            <p class="alert alert-danger">{{ Session::get('error') }}</p>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <form action="{{ route('blogs.index') }}" method="GET" class="d-flex align-items-center gap-2">
                                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search blogs by title or slug..." value="{{ request('search') }}">
                                    <select name="per_page" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()" title="Rows per page">
                                        @foreach ([10, 25, 50, 100, 250, 500] as $size)
                                            <option value="{{ $size }}" {{ ($perPage ?? 10) == $size ? 'selected' : '' }}>{{ $size }} / page</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Search</button>
                                    @if(request('search'))
                                        <a href="{{ route('blogs.index', ['per_page' => $perPage ?? 10]) }}" class="btn btn-sm btn-secondary">Clear</a>
                                    @endif
                                </form>
                            </div>
                            <div class="col-md-6 text-end">
                                <button type="button" id="bulkDeleteBlogsBtn" class="btn btn-sm btn-danger me-1 d-none">
                                    <i class="ri-delete-bin-2-line"></i> Delete Selected (<span id="selectedBlogsCount">0</span>)
                                </button>
                                <a class="btn btn-sm btn-outline-primary me-1" href="{{ route('blogs.bulk-upload') }}">
                                    <i class="ri-upload-cloud-2-line"></i> Bulk Upload
                                </a>
                                <a class="btn btn-sm btn-outline-success" href="{{ route('blogs.create') }}">Add Blog</a>
                            </div>
                        </div>
                        <form id="bulkDeleteBlogsForm" action="{{ route('blogs.bulk-delete') }}" method="POST" class="d-none">
                            @csrf
                            @method('DELETE')
                            <div id="bulkDeleteBlogsInputs"></div>
                        </form>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col" style="width: 38px;">
                                        <input type="checkbox" class="form-check-input" id="selectAllBlogs" title="Select All">
                                    </th>
                                    <th scope="col">#</th>
                                    <th scope="col">Title</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Topic</th>
                                    <th scope="col">Reading Time</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $startIndex = ($blogs->currentPage() - 1) * $blogs->perPage() + 1;
                                @endphp
                                @foreach ($blogs as $blog)
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="form-check-input blog-row-checkbox" value="{{ $blog->id }}">
                                        </td>
                                        <th scope="row">{{ $startIndex++ }}</th>
                                        <td>{{ $blog->title }}</td>
                                        <td>
                                            @if ($blog->image_url)
                                                <img src="{{ $blog->image_url }}" alt="Blog Image"
                                                    height="50px" width="50px">
                                            @else
                                                <span class="text-muted small">No image</span>
                                            @endif
                                        </td>
                                        <td>{{ $blog->topic }}</td>
                                        <td>{{ $blog->reding_time }} mins</td>
                                        <td>
                                            <a href="{{ route('blogs.edit', $blog->id) }}"><i
                                                    class="ri-pencil-fill"></i></a>
                                            <form method="POST" action="{{ route('blogs.destroy', $blog->id) }}"
                                                class="d-inline-block pl-2">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete-icon show_confirm"
                                                    data-toggle="tooltip" title='Delete'>
                                                    <i class="ri-delete-bin-2-fill"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $blogs->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAll = document.getElementById('selectAllBlogs');
            const checkboxes = Array.from(document.querySelectorAll('.blog-row-checkbox'));
            const deleteBtn = document.getElementById('bulkDeleteBlogsBtn');
            const countSpan = document.getElementById('selectedBlogsCount');
            const bulkForm = document.getElementById('bulkDeleteBlogsForm');
            const inputsContainer = document.getElementById('bulkDeleteBlogsInputs');

            function updateBulkState() {
                const checked = checkboxes.filter(cb => cb.checked);
                countSpan.textContent = checked.length;
                deleteBtn.classList.toggle('d-none', checked.length === 0);
                if (selectAll) {
                    selectAll.checked = checkboxes.length > 0 && checked.length === checkboxes.length;
                    selectAll.indeterminate = checked.length > 0 && checked.length < checkboxes.length;
                }
            }

            if (selectAll) {
                selectAll.addEventListener('change', function () {
                    checkboxes.forEach(cb => cb.checked = this.checked);
                    updateBulkState();
                });
            }

            checkboxes.forEach(cb => cb.addEventListener('change', updateBulkState));

            if (deleteBtn) {
                deleteBtn.addEventListener('click', function () {
                    const checked = checkboxes.filter(cb => cb.checked);
                    if (checked.length === 0) return;
                    if (!confirm('Are you sure you want to delete ' + checked.length + ' selected blog(s)?')) return;

                    inputsContainer.innerHTML = '';
                    checked.forEach(cb => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'ids[]';
                        input.value = cb.value;
                        inputsContainer.appendChild(input);
                    });
                    bulkForm.submit();
                });
            }
        });
    </script>

@endsection
