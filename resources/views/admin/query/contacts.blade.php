@extends('admin.layout.main')
@section('title', 'Contacts | ')
@section('content')
    <section class="section dashboard">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 mt-2 gap-2">
                            <h5 class="card-title mb-0">All Contacts</h5>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <form action="{{ route('contacts.index') }}" method="GET" class="d-inline-flex align-items-center gap-2">
                                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search contacts..." value="{{ request('search') }}">
                                    <select name="per_page" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()" title="Rows per page">
                                        @foreach ([10, 25, 50, 100, 250, 500] as $size)
                                            <option value="{{ $size }}" {{ ($perPage ?? 10) == $size ? 'selected' : '' }}>{{ $size }} / page</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Search</button>
                                    @if (request('search'))
                                        <a href="{{ route('contacts.index', ['per_page' => $perPage ?? 10]) }}" class="btn btn-sm btn-secondary">Clear</a>
                                    @endif
                                </form>
                                <a href="{{ route('admin.enquiries.export-csv') }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-file-earmark-spreadsheet"></i> View Leads CSV
                                </a>
                            </div>
                        </div>
                        
                        @if (Session::has('msg'))
                            <p id="flash-message" class="alert alert-info">{{ Session::get('msg') }}</p>
                        @endif

                        <div class="table-responsive" style="min-width: 0;">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Lead Type</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Phone</th>
                                    <th scope="col">Monday CRM</th>
                                    <th scope="col">Received At</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $startIndex = ($contacts->currentPage() - 1) * $contacts->perPage() + 1;
                                @endphp
                                @foreach ($contacts as $contact)
                                    @php
                                        $msgText = (string) ($contact->message ?? '');
                                        if (str_contains($msgText, 'Form Type: Business / Partner Registration')) {
                                            $leadType = 'Business Registration';
                                            $leadBadge = 'bg-primary';
                                        } elseif (str_contains($msgText, 'Form Type: Custom Signage Inquiry')) {
                                            $leadType = 'Custom Inquiry';
                                            $leadBadge = 'bg-warning text-dark';
                                        } elseif (str_contains($msgText, 'Form Type: Project Enquiry')) {
                                            $leadType = 'Project Enquiry';
                                            $leadBadge = 'bg-info text-dark';
                                        } else {
                                            $leadType = 'Website Lead';
                                            $leadBadge = 'bg-secondary';
                                        }
                                    @endphp
                                    <tr>
                                        <th scope="row">{{ $startIndex++ }}</th>
                                        <td><span class="badge {{ $leadBadge }}">{{ $leadType }}</span></td>
                                        <td>{{ trim($contact->first_name . ' ' . $contact->last_name) }}</td>
                                        <td>{{ $contact->email ?: '—' }}</td>
                                        <td>{{ $contact->phone_number }}</td>
                                        <td>
                                            @if ($contact->monday_sync_status === 'synced')
                                                <span class="badge bg-success">Synced</span>
                                                @if ($contact->monday_item_id)
                                                    <div class="text-muted small">#{{ $contact->monday_item_id }}</div>
                                                @endif
                                            @elseif ($contact->monday_sync_status === 'failed')
                                                <span class="badge bg-danger">Failed</span>
                                            @else
                                                <span class="badge bg-secondary">Pending</span>
                                            @endif
                                        </td>
                                        <td class="small text-nowrap">{{ \Carbon\Carbon::parse($contact->created_at)->isoFormat('Do MMM YYYY, h:mm A') }}</td>
                                        <td class="text-nowrap">
                                            <a href="#" class="text-info view-contact me-2" 
                                            data-id="{{ $contact->id }}"
                                            data-type="{{ $leadType }}"
                                            data-name="{{ trim($contact->first_name . ' ' . $contact->last_name) }}"
                                            data-email="{{ $contact->email ?: '—' }}"
                                            data-phone="{{ $contact->phone_number }}"
                                            data-location="{{ $contact->location ?: '—' }}"
                                            data-message="{{ $contact->message }}"
                                            data-monday="{{ $contact->monday_sync_status === 'synced' ? 'Synced (#' . $contact->monday_item_id . ')' : ucfirst($contact->monday_sync_status ?? 'pending') }}"
                                            data-received="{{ \Carbon\Carbon::parse($contact->created_at)->isoFormat('Do MMMM YYYY, h:mm A') }}"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#contactModal">
                                             <i class="ri-eye-fill"></i>
                                         </a>
                                            <form method="POST" action="{{ route('contacts.destroy', $contact->id) }}" class="d-inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete-icon show_confirm" data-toggle="tooltip" title="Delete">
                                                    <i class="ri-delete-bin-2-fill text-danger"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        </div>

                        {{ $contacts->appends(request()->query())->links() }}
                        <!-- End Table -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Details Modal -->
    <div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="contactModalLabel">Contact Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Lead Type:</strong> <span id="contact-type" class="badge bg-secondary"></span></p>
                    <p><strong>Name:</strong> <span id="contact-name"></span></p>
                    <p><strong>Email:</strong> <span id="contact-email"></span></p>
                    <p><strong>Phone:</strong> <span id="contact-phone"></span></p>
                    <p><strong>Location:</strong> <span id="contact-location"></span></p>
                    <p><strong>Details / Message:</strong><br><span id="contact-message" style="white-space: pre-line;"></span></p>
                    <p><strong>Monday CRM:</strong> <span id="contact-monday"></span></p>
                    <p><strong>Received At:</strong> <span id="contact-received"></span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap JS (Ensure it's included AFTER jQuery) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function () {
            $(".view-contact").click(function () {
                let type = $(this).data("type");
                let name = $(this).data("name");
                let email = $(this).data("email");
                let phone = $(this).data("phone");
                let location = $(this).data("location");
                let message = $(this).data("message");
                let monday = $(this).data("monday");
                let received = $(this).data("received");

                $("#contact-type").text(type);
                $("#contact-name").text(name);
                $("#contact-email").text(email);
                $("#contact-phone").text(phone);
                $("#contact-location").text(location);
                $("#contact-message").text(message);
                $("#contact-monday").text(monday);
                $("#contact-received").text(received);
            });
        });
    </script>
@endsection
