<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Complaints &amp; Tracking - GPI LMS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script>(function(){document.documentElement.setAttribute('data-bs-theme',localStorage.getItem('gpi-theme')||'light');})();</script>
    <link rel="stylesheet" href="{{ asset('css/gpi.css') }}?v={{ filemtime(public_path('css/gpi.css')) }}">
</head>
<body class="gpi-body d-flex flex-column min-vh-100">
    @include('sections.navbar')

    <main class="gpi-portal-canvas flex-grow-1 py-5">
        <div class="container-xl position-relative z-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-xs mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div>
                    <h2 class="fw-bold text-navy mb-0">Student Complaint &amp; Resolution Desk</h2>
                    <small class="text-secondary">Submit an academic/LMS complaint or track your ticket status with your Tracking Code.</small>
                </div>
                <a href="{{ url('/') }}" class="btn btn-outline-primary rounded-pill px-3 btn-sm fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Back to Home
                </a>
            </div>

            <div class="row g-4">
                <!-- Left: Submit Complaint -->
                <div class="col-lg-7">
                    <div class="card border rounded-4 p-4 bg-white shadow-sm">
                        <h5 class="fw-bold text-navy mb-3"><i class="bi bi-chat-square-text-fill text-danger me-2"></i>Submit New Complaint</h5>
                        <form method="POST" action="{{ route('portal.complaints.store') }}">
                            @csrf
                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Student Name *</label>
                                    <input type="text" name="student_name" class="form-control form-control-sm" value="{{ $loggedStudent?->user?->name ?? '' }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Registration Number</label>
                                    <input type="text" name="registration_number" class="form-control form-control-sm" value="{{ $loggedStudent?->registration_number ?? '' }}" placeholder="e.g. 2023-gpi-IT0001">
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Department</label>
                                    <select name="department_id" class="form-select form-select-sm">
                                        <option value="">General / Administration</option>
                                        @foreach($departments as $d)
                                            <option value="{{ $d->id }}" {{ ($loggedStudent?->department_id === $d->id) ? 'selected' : '' }}>{{ $d->code }} - {{ $d->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Category *</label>
                                    <select name="category" class="form-select form-select-sm" required>
                                        <option value="Portal / Login Issue">Portal / Login Issue</option>
                                        <option value="Attendance / Marks">Attendance / Marks</option>
                                        <option value="Fee Challan">Fee Challan</option>
                                        <option value="Academic / Timetable">Academic / Timetable</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Email</label>
                                    <input type="email" name="email" class="form-control form-control-sm" value="{{ Auth::user()?->email ?? '' }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Phone</label>
                                    <input type="text" name="phone" class="form-control form-control-sm" value="{{ Auth::user()?->phone ?? '' }}">
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Subject *</label>
                                <input type="text" name="subject" class="form-control form-control-sm" placeholder="Brief summary of the issue" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Complaint Details *</label>
                                <textarea name="message" rows="4" class="form-control form-control-sm" placeholder="Explain the issue clearly..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold">
                                <i class="bi bi-send-fill me-1"></i> Submit Complaint
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right: Track Complaint -->
                <div class="col-lg-5" id="track-complaint">
                    <div class="card border rounded-4 p-4 bg-white shadow-sm">
                        <h5 class="fw-bold text-navy mb-3"><i class="bi bi-search text-primary me-2"></i>Track Complaint Status</h5>
                        <form method="GET" action="{{ route('portal.complaints') }}" class="mb-3">
                            <div class="input-group">
                                <input type="text" name="tracking_code" class="form-control" value="{{ $trackingCode }}" placeholder="e.g. CMP-2026-0001" required>
                                <button type="submit" class="btn btn-primary fw-semibold">Track</button>
                            </div>
                        </form>

                        @if($trackingCode !== '' && !$trackedComplaint)
                            <div class="alert alert-warning rounded-3 small mb-0">
                                No complaint found with Tracking Code <strong>{{ $trackingCode }}</strong>.
                            </div>
                        @elseif($trackedComplaint)
                            <div class="p-3 rounded-3 bg-light border">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong class="text-navy">{{ $trackedComplaint->tracking_code }}</strong>
                                    <span class="badge {{ $trackedComplaint->status === 'resolved' ? 'bg-success' : ($trackedComplaint->status === 'in_review' ? 'bg-info text-dark' : 'bg-warning text-dark') }} rounded-pill px-3">
                                        {{ ucfirst(str_replace('_', ' ', $trackedComplaint->status)) }}
                                    </span>
                                </div>
                                <div class="small mb-1"><strong>Student:</strong> {{ $trackedComplaint->student_name }} ({{ $trackedComplaint->registration_number ?: 'N/A' }})</div>
                                <div class="small mb-1"><strong>Subject:</strong> {{ $trackedComplaint->subject }}</div>
                                <p class="small text-secondary mb-2">{{ $trackedComplaint->message }}</p>
                                @if($trackedComplaint->admin_reply)
                                    <div class="p-2 rounded bg-white border-start border-success border-3 small">
                                        <strong class="text-success d-block">Admin Response:</strong>
                                        {{ $trackedComplaint->admin_reply }}
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('sections.footer')
    @include('sections.modals')
</body>
</html>
