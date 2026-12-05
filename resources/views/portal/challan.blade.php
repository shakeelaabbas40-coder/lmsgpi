<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Generate Fee Challan - GPI LMS</title>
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
                    <h2 class="fw-bold text-navy mb-0">Generate Online Fee Challan</h2>
                    <small class="text-secondary">Select a fee category and enter your GPI registration details to print your bank challan.</small>
                </div>
                <a href="{{ url('/') }}" class="btn btn-outline-primary rounded-pill px-3 btn-sm fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Back to Home
                </a>
            </div>

            <div class="row g-4">
                <div class="col-lg-7 d-print-none">
                    <div class="card border rounded-4 p-4 bg-white shadow-sm mb-4">
                        <h6 class="fw-bold text-navy mb-3">1. Select Fee Category</h6>
                        <div class="row row-cols-2 row-cols-md-3 g-2">
                            @foreach($categories as $label => $meta)
                                <div class="col">
                                    <button type="button"
                                            class="btn btn-outline-secondary w-100 h-100 p-3 text-start rounded-3 challan-cat-btn {{ ($challanData['category'] ?? '') === $label ? 'active border-primary bg-primary-subtle text-navy' : '' }}"
                                            data-category="{{ $label }}"
                                            data-amount="{{ $meta['amount'] }}">
                                        <i class="bi {{ $meta['icon'] }} text-primary d-block fs-5 mb-1"></i>
                                        <span class="fw-bold d-block small">{{ $label }}</span>
                                        <small class="text-muted">Rs. {{ number_format($meta['amount']) }}</small>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 d-print-none">
                    <div class="card border rounded-4 p-4 bg-white shadow-sm">
                        <h6 class="fw-bold text-navy mb-3">2. Student Challan Details</h6>
                        <form method="GET" action="{{ route('portal.challan') }}">
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Fee Category *</label>
                                <input type="text" name="category" id="challanCatInput" class="form-control form-control-sm fw-bold" value="{{ $challanData['category'] ?? 'Semester Fee' }}" readonly required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Student Full Name *</label>
                                <input type="text" name="student_name" class="form-control form-control-sm" value="{{ $challanData['student_name'] ?? ($loggedStudent?->user?->name ?? '') }}" placeholder="e.g. Shakeela" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Registration Number</label>
                                <input type="text" name="registration_number" class="form-control form-control-sm" value="{{ $challanData['reg_no'] ?? ($loggedStudent?->registration_number ?? '') }}" placeholder="e.g. 2023-gpi-IT0001">
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-7">
                                    <label class="form-label small fw-semibold">Department</label>
                                    <select name="department_name" class="form-select form-select-sm">
                                        @foreach($departments as $d)
                                            <option value="{{ $d->name }}" {{ ($loggedStudent?->department_id === $d->id) ? 'selected' : '' }}>{{ $d->code }} - {{ $d->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-5">
                                    <label class="form-label small fw-semibold">Class / Year</label>
                                    <select name="year" class="form-select form-select-sm">
                                        <option value="1st Year">1st Year</option>
                                        <option value="2nd Year">2nd Year</option>
                                        <option value="3rd Year" {{ ($loggedStudent?->year === '3rd Year') ? 'selected' : '' }}>3rd Year</option>
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 rounded-pill fw-semibold">
                                <i class="bi bi-receipt me-1"></i> Generate Printable Challan
                            </button>
                        </form>
                    </div>
                </div>

                @if($challanData)
                    <div class="col-12">
                        <div class="card border-2 border-primary rounded-4 p-4 bg-white shadow-sm">
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ asset('images/logo.png') }}" width="52" height="52" class="rounded-circle" alt="GPI Logo">
                                    <div>
                                        <h5 class="fw-bold text-navy mb-0">Government Polytechnic Institute, Gilgit</h5>
                                        <small class="text-secondary">Official Bank / Student Copy Fee Challan &bull; Challan No: <strong>{{ $challanData['challan_no'] }}</strong></small>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-primary rounded-pill px-4 d-print-none" onclick="window.print()">
                                    <i class="bi bi-printer me-1"></i> Print Challan
                                </button>
                            </div>
                            <div class="row g-3 small">
                                <div class="col-md-4"><strong>Student Name:</strong> {{ $challanData['student_name'] }}</div>
                                <div class="col-md-4"><strong>Registration No:</strong> {{ $challanData['reg_no'] }}</div>
                                <div class="col-md-4"><strong>Department / Year:</strong> {{ $challanData['department'] }} ({{ $challanData['year'] }})</div>
                                <div class="col-md-4"><strong>Fee Category:</strong> {{ $challanData['category'] }}</div>
                                <div class="col-md-4"><strong>Issue Date:</strong> {{ $challanData['issue_date'] }}</div>
                                <div class="col-md-4"><strong>Due Date:</strong> <span class="text-danger fw-bold">{{ $challanData['due_date'] }}</span></div>
                            </div>
                            <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                                <span class="text-muted small">Payable at National Bank / Designated Campus Counter</span>
                                <h4 class="fw-bold text-primary mb-0">Total Payable: Rs. {{ number_format($challanData['amount']) }}/-</h4>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </main>

    @include('sections.footer')
    @include('sections.modals')
    <script>
        document.querySelectorAll('.challan-cat-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.challan-cat-btn').forEach(b => b.classList.remove('active', 'border-primary', 'bg-primary-subtle'));
                this.classList.add('active', 'border-primary', 'bg-primary-subtle');
                document.getElementById('challanCatInput').value = this.dataset.category;
            });
        });
    </script>
</body>
</html>
