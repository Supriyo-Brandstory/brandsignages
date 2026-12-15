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
                                <form action="{{ route('blogs.index') }}" method="GET" class="d-flex">
                                    <input type="text" name="search" class="form-control form-control-sm me-2" placeholder="Search blogs..." value="{{ request('search') }}">
                                    <button type="submit" class="btn btn-sm btn-primary">Search</button>
                                    @if(request('search'))
                                        <a href="{{ route('blogs.index') }}" class="btn btn-sm btn-secondary ms-2">Clear</a>
                                    @endif
                                </form>
                            </div>
                            <div class="col-md-6 text-end">
                                <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#bulkUploadBlogsModal">
                                    <i class="ri-upload-cloud-2-line"></i> Bulk Upload HTMLs
                                </button>
                                <a class="btn btn-sm btn-outline-success" href="{{ route('blogs.create') }}">Add Blog</a>
                            </div>
                        </div>
                        <table class="table">
                            <thead>
                                <tr>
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
                                        <th scope="row">{{ $startIndex++ }}</th>
                                        <td>{{ $blog->title }}</td>
                                        <td>
                                            @if ($blog->image)
                                                <img src="{{ asset('storage/' . $blog->image) }}" alt="Blog Image"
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
                        {{ $blogs->appends(['search' => request('search')])->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bulk Upload Blogs Modal -->
    <div class="modal fade" id="bulkUploadBlogsModal" tabindex="-1" aria-labelledby="bulkUploadBlogsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('blogs.bulk-upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="bulkUploadBlogsModalLabel">
                            <i class="ri-upload-cloud-2-line text-primary me-2"></i>Bulk Upload Blogs (HTML / ZIP)
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info mb-3">
                            <h6 class="fw-bold mb-1"><i class="ri-information-line me-1"></i> Auto Setup Guidelines</h6>
                            <ul class="mb-2 ps-3 small">
                                <li><strong>Header &amp; Footer Auto Setup:</strong> Blogs automatically render inside the website layout. Any <code>&lt;head&gt;</code>, <code>&lt;header&gt;</code>, <code>&lt;footer&gt;</code>, <code>&lt;html&gt;</code>, or <code>&lt;body&gt;</code> tags in your HTML files are stripped automatically.</li>
                                <li><strong>SEO Data Auto Update:</strong> <code>&lt;title&gt;</code>, <code>&lt;meta name="description"&gt;</code>, and <code>&lt;style&gt;</code> tags (or <code>&lt;!-- Meta Title: ... --&gt;</code> / <code>&lt;!-- Meta Description: ... --&gt;</code>) are automatically saved to SEO for <code>blogs/{slug}</code>.</li>
                                <li><strong>Sitemap Auto Add:</strong> Every created or updated blog URL is automatically added/updated in <code>/sitemap.xml</code>.</li>
                                <li><strong>Images &amp; ZIP Support:</strong> Upload multiple <code>.html</code>/<code>.htm</code> files (with optional images) or a <code>.zip</code> archive containing HTML files and images.</li>
                            </ul>
                            <a href="{{ route('blogs.sample-file') }}" class="btn btn-sm btn-outline-dark">
                                <i class="ri-file-zip-line"></i> Download Sample ZIP Template (.zip)
                            </a>
                        </div>

                        <div class="mb-3">
                            <label for="bulk_blog_files" class="form-label fw-bold">Select HTML Files / ZIP / Images <span class="text-danger">*</span></label>
                            <input type="file" name="files[]" id="bulk_blog_files" class="form-control" multiple accept=".html,.htm,.php,.zip,.jpg,.jpeg,.png,.webp,.svg,.gif,.avif" required>
                            <div class="form-text">Select multiple <code>.html</code> files (and images) or a <code>.zip</code> archive.</div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="bulk_blog_subcategory" class="form-label fw-bold">Default Sub-Category <span class="text-danger">*</span></label>
                                <select name="blog_sub_category_id" id="bulk_blog_subcategory" class="form-select" required>
                                    <option value="">-- Select Sub-Category --</option>
                                    @foreach ($subcategories as $subcat)
                                        <option value="{{ $subcat->id }}">{{ $subcat->name }}</option>
                                    @endforeach
                                </select>
                                <div class="form-text">Can be overridden per file with <code>&lt;!-- Category: ... --&gt;</code>.</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="bulk_default_topic" class="form-label fw-bold">Default Topic (Optional)</label>
                                <input type="text" name="default_topic" id="bulk_default_topic" class="form-control" placeholder="e.g. LED Signages">
                                <div class="form-text">Auto-detected from <code>&lt;!-- Topic: ... --&gt;</code> or keywords if blank.</div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="bulk_default_reading_time" class="form-label fw-bold">Default Reading Time (mins, Optional)</label>
                                <input type="number" name="default_reading_time" id="bulk_default_reading_time" class="form-control" min="1" placeholder="Auto-calculated from content">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="bulk_default_image" class="form-label fw-bold">Default Featured Image (Optional)</label>
                                <input type="file" name="default_image" id="bulk_default_image" class="form-control" accept=".jpg,.jpeg,.png,.gif,.webp">
                            </div>
                        </div>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="overwrite" value="1" id="overwriteBlogs" checked>
                            <label class="form-check-label" for="overwriteBlogs">
                                <strong>Overwrite existing blogs</strong> if a blog with the same slug already exists
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-upload-2-line me-1"></i> Start Bulk Upload
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
