<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Print Admit Card - GPI LMS</title>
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
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2 d-print-none">
                <div>
                    <h2 class="fw-bold text-navy mb-0">Print Examination Admit Card</h2>
                    <small class="text-secondary">Enter your Student Registration Number (e.g. <code>2023-gpi-IT0001</code> or <code>GPI-CIT-2024-003</code>) to fetch your exam slip.</small>
                </div>
                <a href="{{ url('/') }}" class="btn btn-outline-primary rounded-pill px-3 btn-sm fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Back to Home
                </a>
            </div>

            <div class="card border rounded-4 p-4 bg-white shadow-sm mb-4 d-print-none">
                <form method="GET" action="{{ route('portal.admit') }}" class="row g-2 align-items-end">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Student Registration Number</label>
                        <input type="text" name="reg_no" class="form-control" value="{{ $searchedReg }}" placeholder="e.g. 2023-gpi-IT0001 or GPI-CIT-2024-003" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill fw-semibold">
                            <i class="bi bi-search me-1"></i> Load Admit Card
                        </button>
                    </div>
                </form>
            </div>

            @if($searchedReg !== '' && !$student)
                <div class="alert alert-warning rounded-4 border-0 shadow-xs">
                    No student found matching Registration Number <strong>{{ $searchedReg }}</strong>.
                </div>
            @endif

            @if($student)
                <div class="card border-2 border-primary rounded-4 p-4 p-md-5 bg-white shadow-sm">
                    <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom flex-wrap gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ asset('images/logo.png') }}" width="60" height="60" class="rounded-circle" alt="GPI Logo">
                            <div>
                                <h4 class="fw-bold text-navy mb-0">Government Polytechnic Institute, Gilgit</h4>
                                <span class="badge bg-primary text-white rounded-pill px-3 py-1 mt-1">{{ $exam?->title ?? 'DAE Examination Admit Card 2026' }}</span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary rounded-pill px-4 d-print-none" onclick="window.print()">
                            <i class="bi bi-printer me-1"></i> Print Admit Card
                        </button>
                    </div>

                    <div class="row g-3 mb-4 small">
                        <div class="col-md-4"><strong>Student Name:</strong> {{ $student->user?->name }}</div>
                        <div class="col-md-4"><strong>Registration No:</strong> <span class="text-primary fw-bold">{{ $student->registration_number }}</span></div>
                        <div class="col-md-4"><strong>Roll Number:</strong> {{ $student->roll_number }}</div>
                        <div class="col-md-4"><strong>Department:</strong> {{ $student->department?->name }}</div>
                        <div class="col-md-4"><strong>Academic Year:</strong> {{ $student->year }}</div>
                        <div class="col-md-4"><strong>Attendance Rate:</strong> {{ $student->attendancePercentage() }}% ({{ $student->attendancePercentage() >= 75 ? 'Eligible' : 'Low Attendance' }})</div>
                    </div>

                    <h6 class="fw-bold text-navy mb-2">Enrolled Examination Subjects</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Subject Code</th>
                                    <th>Subject Name</th>
                                    <th>Credit Hrs</th>
                                    <th>Theory Marks</th>
                                    <th>Practical Marks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($subjects as $sub)
                                    <tr>
                                        <td class="fw-bold text-primary">{{ $sub->code }}</td>
                                        <td class="fw-semibold">{{ $sub->name }}</td>
                                        <td>{{ $sub->credit_hours }}</td>
                                        <td>{{ $sub->theory_marks }}</td>
                                        <td>{{ $sub->practical_marks }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-3">No subjects listed for this class yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </main>

    @include('sections.footer')
    @include('sections.modals')
</body>
</html>
