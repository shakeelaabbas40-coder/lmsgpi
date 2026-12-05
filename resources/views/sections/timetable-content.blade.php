<!-- ========================================================
     Official Timetable Content Partial
     GOVERNMENT POLYTECHNIC INSTITUTE GILGIT
     CLASS-WISE WEEKLY TIMETABLE (9 Classes: CIT, Electrical, Civil)
     Source: Final Weekly Timetable (4)
     ======================================================== -->

<!-- Master Department Selector -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 p-3 bg-white rounded-4 border shadow-xs">
    <div>
        <h6 class="fw-bold text-navy mb-1"><i class="bi bi-calendar3-week text-primary me-2"></i>Select Department</h6>
        <small class="text-secondary">Choose technology to inspect class-wise weekly schedule</small>
    </div>
    <ul class="nav nav-pills custom-portal-tabs gap-2" id="ttDeptTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill px-4 py-2 fw-semibold d-flex align-items-center gap-2" id="tt-cit-master-tab" data-bs-toggle="pill" data-bs-target="#tt-cit-pane" type="button" role="tab">
                <i class="bi bi-laptop"></i> Computer (CIT)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill px-4 py-2 fw-semibold d-flex align-items-center gap-2" id="tt-et-master-tab" data-bs-toggle="pill" data-bs-target="#tt-et-pane" type="button" role="tab">
                <i class="bi bi-lightning-charge"></i> Electrical Dept
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill px-4 py-2 fw-semibold d-flex align-items-center gap-2" id="tt-ct-master-tab" data-bs-toggle="pill" data-bs-target="#tt-ct-pane" type="button" role="tab">
                <i class="bi bi-buildings"></i> Civil Dept
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill px-4 py-2 fw-semibold d-flex align-items-center gap-2" id="tt-gen-master-tab" data-bs-toggle="pill" data-bs-target="#tt-gen-pane" type="button" role="tab">
                <i class="bi bi-book-half"></i> General Teachers
            </button>
        </li>
    </ul>
</div>

<!-- Department Panes -->
<div class="tab-content" id="ttDeptTabsContent">

    {{-- =========================================================
         1. COMPUTER (CIT) DEPARTMENT (1st, 2nd & 3rd Year)
         ========================================================= --}}
    <div class="tab-pane fade show active" id="tt-cit-pane" role="tabpanel">
        <!-- Sub-Nav: Class Switcher -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary text-white rounded-pill px-3 py-1-5 fw-semibold">Computer Department</span>
                <span class="text-muted small">Choose Academic Class:</span>
            </div>
            <ul class="nav nav-pills gap-1 bg-white p-1 rounded-pill border shadow-2xs" id="citClassTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-pill px-3 py-1 small fw-semibold" id="cit-1st-tab" data-bs-toggle="pill" data-bs-target="#cit-1st" type="button">Computer-1st</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1 small fw-semibold" id="cit-2nd-tab" data-bs-toggle="pill" data-bs-target="#cit-2nd" type="button">Computer-2nd</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1 small fw-semibold" id="cit-3rd-tab" data-bs-toggle="pill" data-bs-target="#cit-3rd" type="button">Computer-3rd</button>
                </li>
            </ul>
        </div>

        <div class="tab-content" id="citClassContent">
            <!-- PAGE 1: Computer-1st -->
            <div class="tab-pane fade show active" id="cit-1st" role="tabpanel">
                <div class="card border rounded-4 shadow-xs bg-white overflow-hidden mb-3">
                    <div class="card-header bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-navy"><i class="bi bi-table me-2 text-primary"></i>CLASS-WISE WEEKLY TIMETABLE: Computer-1st</span>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1">28 Periods / Week</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle text-center mb-0 small">
                            <thead class="table-light text-navy fw-bold">
                                <tr>
                                    <th style="width: 14%;">DAY</th>
                                    <th style="width: 17%;">PERIOD 1<br><span class="fw-normal text-muted">9:20 - 10:05</span></th>
                                    <th style="width: 17%;">PERIOD 2<br><span class="fw-normal text-muted">10:05 - 10:50</span></th>
                                    <th style="width: 17%;">PERIOD 3<br><span class="fw-normal text-muted">10:50 - 11:35</span></th>
                                    <th style="width: 17%;">PERIOD 4<br><span class="fw-normal text-muted">12:00 - 12:45</span></th>
                                    <th style="width: 18%;">PERIOD 5<br><span class="fw-normal text-muted">12:45 - 1:30</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">MONDAY</td>
                                    <td><strong class="text-primary d-block">CIT-114</strong><span class="text-secondary small">Syeda Tasnia Zahra</span></td>
                                    <td><strong class="text-primary d-block">ENG-112</strong><span class="text-secondary small">Khurram Abbas</span></td>
                                    <td><strong class="text-primary d-block">CIT-103</strong><span class="text-secondary small">Batool Zehra</span></td>
                                    <td><strong class="text-primary d-block">CH-132</strong><span class="text-secondary small">Zamir</span></td>
                                    <td><strong class="text-primary d-block">PHY-132</strong><span class="text-secondary small">Khanum</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">TUESDAY</td>
                                    <td><strong class="text-primary d-block">CIT-114</strong><span class="text-secondary small">Syeda Tasnia Zahra</span></td>
                                    <td><strong class="text-primary d-block">PHY-132</strong><span class="text-secondary small">Khanum</span></td>
                                    <td><strong class="text-primary d-block">CIT-124</strong><span class="text-secondary small">Iqbal Haider</span></td>
                                    <td><strong class="text-primary d-block">CIT-103</strong><span class="text-secondary small">Batool Zehra</span></td>
                                    <td><strong class="text-primary d-block">ENG-112</strong><span class="text-secondary small">Khurram Abbas</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">WEDNESDAY</td>
                                    <td><strong class="text-primary d-block">CIT-114</strong><span class="text-secondary small">Syeda Tasnia Zahra</span></td>
                                    <td><strong class="text-primary d-block">ENG-112</strong><span class="text-secondary small">Khurram Abbas</span></td>
                                    <td><strong class="text-primary d-block">CIT-124</strong><span class="text-secondary small">Iqbal Haider</span></td>
                                    <td><strong class="text-primary d-block">TTQ-111</strong><span class="text-secondary small">Riaz Ahmad</span></td>
                                    <td><strong class="text-primary d-block">MATH-123</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">THURSDAY</td>
                                    <td><strong class="text-primary d-block">ENG-112</strong><span class="text-secondary small">Khurram Abbas</span></td>
                                    <td><strong class="text-primary d-block">MATH-123</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                    <td><strong class="text-primary d-block">CIT-101</strong><span class="text-secondary small">Khanum</span></td>
                                    <td><strong class="text-primary d-block">CH-132</strong><span class="text-secondary small">Zamir</span></td>
                                    <td><strong class="text-primary d-block">GEN-111</strong><span class="text-secondary small">Riaz Ahmad</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">FRIDAY</td>
                                    <td><strong class="text-primary d-block">CIT-124</strong><span class="text-secondary small">Iqbal Haider</span></td>
                                    <td><strong class="text-primary d-block">PHY-132</strong><span class="text-secondary small">Khanum</span></td>
                                    <td><strong class="text-primary d-block">CIT-103</strong><span class="text-secondary small">Batool Zehra</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">SATURDAY</td>
                                    <td><strong class="text-primary d-block">CIT-114</strong><span class="text-secondary small">Syeda Tasnia Zahra</span></td>
                                    <td><strong class="text-primary d-block">MATH-123</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                    <td><strong class="text-primary d-block">PHY-132</strong><span class="text-secondary small">Khanum</span></td>
                                    <td><strong class="text-primary d-block">CH-132</strong><span class="text-secondary small">Zamir</span></td>
                                    <td><strong class="text-primary d-block">CIT-141</strong><span class="text-secondary small">Inzamam</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-light p-2 text-center text-muted small">
                        Assigned weekly periods: 28 &bull; Monday &ndash; Saturday &bull; Source: Final Weekly Timetable (4)
                    </div>
                </div>
            </div>

            <!-- PAGE 2: Computer-2nd -->
            <div class="tab-pane fade" id="cit-2nd" role="tabpanel">
                <div class="card border rounded-4 shadow-xs bg-white overflow-hidden mb-3">
                    <div class="card-header bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-navy"><i class="bi bi-table me-2 text-primary"></i>CLASS-WISE WEEKLY TIMETABLE: Computer-2nd</span>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1">28 Periods / Week</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle text-center mb-0 small">
                            <thead class="table-light text-navy fw-bold">
                                <tr>
                                    <th style="width: 14%;">DAY</th>
                                    <th style="width: 17%;">PERIOD 1<br><span class="fw-normal text-muted">9:20 - 10:05</span></th>
                                    <th style="width: 17%;">PERIOD 2<br><span class="fw-normal text-muted">10:05 - 10:50</span></th>
                                    <th style="width: 17%;">PERIOD 3<br><span class="fw-normal text-muted">10:50 - 11:35</span></th>
                                    <th style="width: 17%;">PERIOD 4<br><span class="fw-normal text-muted">12:00 - 12:45</span></th>
                                    <th style="width: 18%;">PERIOD 5<br><span class="fw-normal text-muted">12:45 - 1:30</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">MONDAY</td>
                                    <td><strong class="text-primary d-block">CIT-222</strong><span class="text-secondary small">Batool Zehra</span></td>
                                    <td><strong class="text-primary d-block">CIT-222</strong><span class="text-secondary small">Batool Zehra</span></td>
                                    <td><strong class="text-primary d-block">CIT-273</strong><span class="text-secondary small">Hassaan</span></td>
                                    <td><strong class="text-primary d-block">CIT-203</strong><span class="text-secondary small">Inzamam</span></td>
                                    <td><strong class="text-primary d-block">CIT-203</strong><span class="text-secondary small">Inzamam</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">TUESDAY</td>
                                    <td><strong class="text-primary d-block">CIT-293</strong><span class="text-secondary small">Batool Zehra</span></td>
                                    <td><strong class="text-primary d-block">CIT-283</strong><span class="text-secondary small">Inzamam</span></td>
                                    <td><strong class="text-primary d-block">CIT-204</strong><span class="text-secondary small">Chand Safi</span></td>
                                    <td><strong class="text-primary d-block">MATH-233</strong><span class="text-secondary small">Zamir</span></td>
                                    <td><strong class="text-primary d-block">TIQ-211</strong><span class="text-secondary small">Riaz Ahmad</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">WEDNESDAY</td>
                                    <td><strong class="text-primary d-block">CIT-222</strong><span class="text-secondary small">Batool Zehra</span></td>
                                    <td><strong class="text-primary d-block">MGM-211</strong><span class="text-secondary small">Qurban</span></td>
                                    <td><strong class="text-primary d-block">MATH-233</strong><span class="text-secondary small">Zamir</span></td>
                                    <td><strong class="text-primary d-block">CIT-273</strong><span class="text-secondary small">Hassaan</span></td>
                                    <td><strong class="text-primary d-block">GEN-201</strong><span class="text-secondary small">Khanum</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">THURSDAY</td>
                                    <td><strong class="text-primary d-block">CIT-293</strong><span class="text-secondary small">Batool Zehra</span></td>
                                    <td><strong class="text-primary d-block">MATH-233</strong><span class="text-secondary small">Zamir</span></td>
                                    <td><strong class="text-primary d-block">CIT-283</strong><span class="text-secondary small">Inzamam</span></td>
                                    <td><strong class="text-primary d-block">CIT-283</strong><span class="text-secondary small">Inzamam</span></td>
                                    <td><strong class="text-primary d-block">CIT-204</strong><span class="text-secondary small">Chand Safi</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">FRIDAY</td>
                                    <td><strong class="text-primary d-block">CIT-222</strong><span class="text-secondary small">Batool Zehra</span></td>
                                    <td><strong class="text-primary d-block">CIT-283</strong><span class="text-secondary small">Inzamam</span></td>
                                    <td><strong class="text-primary d-block">CIT-204</strong><span class="text-secondary small">Chand Safi</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">SATURDAY</td>
                                    <td><strong class="text-primary d-block">CIT-293</strong><span class="text-secondary small">Batool Zehra</span></td>
                                    <td><strong class="text-primary d-block">CIT-273</strong><span class="text-secondary small">Hassaan</span></td>
                                    <td><strong class="text-primary d-block">CIT-273</strong><span class="text-secondary small">Hassaan</span></td>
                                    <td><strong class="text-primary d-block">CIT-203</strong><span class="text-secondary small">Inzamam</span></td>
                                    <td><strong class="text-primary d-block">CIT-204</strong><span class="text-secondary small">Chand Safi</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-light p-2 text-center text-muted small">
                        Assigned weekly periods: 28 &bull; Monday &ndash; Saturday &bull; Source: Final Weekly Timetable (4)
                    </div>
                </div>
            </div>

            <!-- PAGE 3: Computer-3rd -->
            <div class="tab-pane fade" id="cit-3rd" role="tabpanel">
                <div class="card border rounded-4 shadow-xs bg-white overflow-hidden mb-3">
                    <div class="card-header bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-navy"><i class="bi bi-table me-2 text-primary"></i>CLASS-WISE WEEKLY TIMETABLE: Computer-3rd</span>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1">28 Periods / Week</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle text-center mb-0 small">
                            <thead class="table-light text-navy fw-bold">
                                <tr>
                                    <th style="width: 14%;">DAY</th>
                                    <th style="width: 17%;">PERIOD 1<br><span class="fw-normal text-muted">9:20 - 10:05</span></th>
                                    <th style="width: 17%;">PERIOD 2<br><span class="fw-normal text-muted">10:05 - 10:50</span></th>
                                    <th style="width: 17%;">PERIOD 3<br><span class="fw-normal text-muted">10:50 - 11:35</span></th>
                                    <th style="width: 17%;">PERIOD 4<br><span class="fw-normal text-muted">12:00 - 12:45</span></th>
                                    <th style="width: 18%;">PERIOD 5<br><span class="fw-normal text-muted">12:45 - 1:30</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">MONDAY</td>
                                    <td><strong class="text-primary d-block">CIT-392</strong><span class="text-secondary small">Chand Safi</span></td>
                                    <td><strong class="text-primary d-block">CIT-392</strong><span class="text-secondary small">Chand Safi</span></td>
                                    <td><strong class="text-primary d-block">CIT-313</strong><span class="text-secondary small">Inzamam</span></td>
                                    <td><strong class="text-primary d-block">CIT-312</strong><span class="text-secondary small">Hassaan</span></td>
                                    <td><strong class="text-primary d-block">CIT-322</strong><span class="text-secondary small">Syeda Tasnia Zahra</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">TUESDAY</td>
                                    <td><strong class="text-primary d-block">CIT-372</strong><span class="text-secondary small">Chand Safi</span></td>
                                    <td><strong class="text-primary d-block">CIT-312</strong><span class="text-secondary small">Hassaan</span></td>
                                    <td><strong class="text-primary d-block">CIT-381</strong><span class="text-secondary small">Batool Zehra</span></td>
                                    <td><strong class="text-primary d-block">CIT-372</strong><span class="text-secondary small">Chand Safi</span></td>
                                    <td><strong class="text-primary d-block">CIT-313</strong><span class="text-secondary small">Inzamam</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">WEDNESDAY</td>
                                    <td><strong class="text-primary d-block">CIT-372</strong><span class="text-secondary small">Chand Safi</span></td>
                                    <td><strong class="text-primary d-block">CIT-343</strong><span class="text-secondary small">Abdul Hadi</span></td>
                                    <td><strong class="text-primary d-block">CIT-313</strong><span class="text-secondary small">Inzamam</span></td>
                                    <td><strong class="text-primary d-block">CIT-392</strong><span class="text-secondary small">Chand Safi</span></td>
                                    <td><strong class="text-primary d-block">GEN-301</strong><span class="text-secondary small">Riaz Ahmad</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">THURSDAY</td>
                                    <td><strong class="text-primary d-block">CIT-314</strong><span class="text-secondary small">Chand Safi</span></td>
                                    <td><strong class="text-primary d-block">CIT-314</strong><span class="text-secondary small">Chand Safi</span></td>
                                    <td><strong class="text-primary d-block">CIT-312</strong><span class="text-secondary small">Hassaan</span></td>
                                    <td><strong class="text-primary d-block">CIT-343</strong><span class="text-secondary small">Abdul Hadi</span></td>
                                    <td><strong class="text-primary d-block">CIT-381</strong><span class="text-secondary small">Batool Zehra</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">FRIDAY</td>
                                    <td><strong class="text-primary d-block">CIT-314</strong><span class="text-secondary small">Chand Safi</span></td>
                                    <td><strong class="text-primary d-block">CIT-314</strong><span class="text-secondary small">Chand Safi</span></td>
                                    <td><strong class="text-primary d-block">CIT-343</strong><span class="text-secondary small">Abdul Hadi</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">SATURDAY</td>
                                    <td><strong class="text-primary d-block">CIT-314</strong><span class="text-secondary small">Chand Safi</span></td>
                                    <td><strong class="text-primary d-block">CIT-314</strong><span class="text-secondary small">Chand Safi</span></td>
                                    <td><strong class="text-primary d-block">CIT-313</strong><span class="text-secondary small">Inzamam</span></td>
                                    <td><strong class="text-primary d-block">CIT-322</strong><span class="text-secondary small">Syeda Tasnia Zahra</span></td>
                                    <td><strong class="text-primary d-block">CIT-343</strong><span class="text-secondary small">Abdul Hadi</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-light p-2 text-center text-muted small">
                        Assigned weekly periods: 28 &bull; Monday &ndash; Saturday &bull; Source: Final Weekly Timetable (4)
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- =========================================================
         2. ELECTRICAL TECHNOLOGY (1st, 2nd & 3rd Year)
         ========================================================= --}}
    <div class="tab-pane fade" id="tt-et-pane" role="tabpanel">
        <!-- Sub-Nav: Class Switcher -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-warning text-dark rounded-pill px-3 py-1-5 fw-semibold">Electrical Department</span>
                <span class="text-muted small">Choose Academic Class:</span>
            </div>
            <ul class="nav nav-pills gap-1 bg-white p-1 rounded-pill border shadow-2xs" id="etClassTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-pill px-3 py-1 small fw-semibold" id="et-1st-tab" data-bs-toggle="pill" data-bs-target="#et-1st" type="button">Electrical-1st</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1 small fw-semibold" id="et-2nd-tab" data-bs-toggle="pill" data-bs-target="#et-2nd" type="button">Electrical-2nd</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1 small fw-semibold" id="et-3rd-tab" data-bs-toggle="pill" data-bs-target="#et-3rd" type="button">Electrical-3rd</button>
                </li>
            </ul>
        </div>

        <div class="tab-content" id="etClassContent">
            <!-- PAGE 4: Electrical-1st -->
            <div class="tab-pane fade show active" id="et-1st" role="tabpanel">
                <div class="card border rounded-4 shadow-xs bg-white overflow-hidden mb-3">
                    <div class="card-header bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-navy"><i class="bi bi-table me-2 text-warning"></i>CLASS-WISE WEEKLY TIMETABLE: Electrical-1st</span>
                        <span class="badge bg-warning-subtle text-dark rounded-pill px-3 py-1">28 Periods / Week</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle text-center mb-0 small">
                            <thead class="table-light text-navy fw-bold">
                                <tr>
                                    <th style="width: 14%;">DAY</th>
                                    <th style="width: 17%;">PERIOD 1<br><span class="fw-normal text-muted">9:20 - 10:05</span></th>
                                    <th style="width: 17%;">PERIOD 2<br><span class="fw-normal text-muted">10:05 - 10:50</span></th>
                                    <th style="width: 17%;">PERIOD 3<br><span class="fw-normal text-muted">10:50 - 11:35</span></th>
                                    <th style="width: 17%;">PERIOD 4<br><span class="fw-normal text-muted">12:00 - 12:45</span></th>
                                    <th style="width: 18%;">PERIOD 5<br><span class="fw-normal text-muted">12:45 - 1:30</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">MONDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-125</strong><span class="text-secondary small">Hassaan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-143</strong><span class="text-secondary small">Saqlain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">CH-132</strong><span class="text-secondary small">Zamir</span></td>
                                    <td><strong class="text-warning-emphasis d-block">COMP-162</strong><span class="text-secondary small">Syeda Tasnia Zahra</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ENG-112</strong><span class="text-secondary small">Khurram Abbas</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">TUESDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ENG-112</strong><span class="text-secondary small">Khurram Abbas</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-143</strong><span class="text-secondary small">Saqlain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">CH-132</strong><span class="text-secondary small">Zamir</span></td>
                                    <td><strong class="text-warning-emphasis d-block">MATH-123</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                    <td><strong class="text-warning-emphasis d-block">MATH-123</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">WEDNESDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-125</strong><span class="text-secondary small">Hassaan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">TTQ-111</strong><span class="text-secondary small">Riaz Ahmad</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ENG-112</strong><span class="text-secondary small">Khurram Abbas</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-252</strong><span class="text-secondary small">Saqlain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">CH-132</strong><span class="text-secondary small">Zamir</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">THURSDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-125</strong><span class="text-secondary small">Hassaan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">COMP-162</strong><span class="text-secondary small">Syeda Tasnia Zahra</span></td>
                                    <td><strong class="text-warning-emphasis d-block">MATH-123</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-153</strong><span class="text-secondary small">Iqbal Haider</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-153</strong><span class="text-secondary small">Iqbal Haider</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">FRIDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-125</strong><span class="text-secondary small">Hassaan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-143</strong><span class="text-secondary small">Saqlain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">TTQ-111</strong><span class="text-secondary small">Riaz Ahmad</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">SATURDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">GEN-111</strong><span class="text-secondary small">Riaz Ahmad</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-153</strong><span class="text-secondary small">Iqbal Haider</span></td>
                                    <td><strong class="text-warning-emphasis d-block">CH-132</strong><span class="text-secondary small">Zamir</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-131</strong><span class="text-secondary small">Saqlain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">COMP-162</strong><span class="text-secondary small">Syeda Tasnia Zahra</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-light p-2 text-center text-muted small">
                        Assigned weekly periods: 28 &bull; Monday &ndash; Saturday &bull; Source: Final Weekly Timetable (4)
                    </div>
                </div>
            </div>

            <!-- PAGE 5: Electrical-2nd -->
            <div class="tab-pane fade" id="et-2nd" role="tabpanel">
                <div class="card border rounded-4 shadow-xs bg-white overflow-hidden mb-3">
                    <div class="card-header bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-navy"><i class="bi bi-table me-2 text-warning"></i>CLASS-WISE WEEKLY TIMETABLE: Electrical-2nd</span>
                        <span class="badge bg-warning-subtle text-dark rounded-pill px-3 py-1">28 Periods / Week</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle text-center mb-0 small">
                            <thead class="table-light text-navy fw-bold">
                                <tr>
                                    <th style="width: 14%;">DAY</th>
                                    <th style="width: 17%;">PERIOD 1<br><span class="fw-normal text-muted">9:20 - 10:05</span></th>
                                    <th style="width: 17%;">PERIOD 2<br><span class="fw-normal text-muted">10:05 - 10:50</span></th>
                                    <th style="width: 17%;">PERIOD 3<br><span class="fw-normal text-muted">10:50 - 11:35</span></th>
                                    <th style="width: 17%;">PERIOD 4<br><span class="fw-normal text-muted">12:00 - 12:45</span></th>
                                    <th style="width: 18%;">PERIOD 5<br><span class="fw-normal text-muted">12:45 - 1:30</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">MONDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">MATH-233</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-203</strong><span class="text-secondary small">Adnan Hussain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-252</strong><span class="text-secondary small">Saqlain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">GEN-211</strong><span class="text-secondary small">Riaz Ahmad</span></td>
                                    <td><strong class="text-warning-emphasis d-block">MGM-221</strong><span class="text-secondary small">Qurban</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">TUESDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">MATH-233</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-273</strong><span class="text-secondary small">Iqbal Haider</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-283</strong><span class="text-secondary small">Abdul Hadi</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-273</strong><span class="text-secondary small">Iqbal Haider</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-252</strong><span class="text-secondary small">Saqlain</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">WEDNESDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">MATH-233</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-282</strong><span class="text-secondary small">Hassaan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-282</strong><span class="text-secondary small">Hassaan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-283</strong><span class="text-secondary small">Abdul Hadi</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-273</strong><span class="text-secondary small">Iqbal Haider</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">THURSDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">MATH-233</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-253</strong><span class="text-secondary small">Adnan Hussain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-283</strong><span class="text-secondary small">Abdul Hadi</span></td>
                                    <td><strong class="text-warning-emphasis d-block">PHY-222</strong><span class="text-secondary small">Khanum</span></td>
                                    <td><strong class="text-warning-emphasis d-block">PHY-222</strong><span class="text-secondary small">Khanum</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">FRIDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-261</strong><span class="text-secondary small">Syeda Tasnia Zahra</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-203</strong><span class="text-secondary small">Adnan Hussain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-253</strong><span class="text-secondary small">Adnan Hussain</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">SATURDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-282</strong><span class="text-secondary small">Hassaan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-283</strong><span class="text-secondary small">Abdul Hadi</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-253</strong><span class="text-secondary small">Adnan Hussain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">PHY-222</strong><span class="text-secondary small">Khanum</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-273</strong><span class="text-secondary small">Iqbal Haider</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-light p-2 text-center text-muted small">
                        Assigned weekly periods: 28 &bull; Monday &ndash; Saturday &bull; Source: Final Weekly Timetable (4)
                    </div>
                </div>
            </div>

            <!-- PAGE 6: Electrical-3rd -->
            <div class="tab-pane fade" id="et-3rd" role="tabpanel">
                <div class="card border rounded-4 shadow-xs bg-white overflow-hidden mb-3">
                    <div class="card-header bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-navy"><i class="bi bi-table me-2 text-warning"></i>CLASS-WISE WEEKLY TIMETABLE: Electrical-3rd</span>
                        <span class="badge bg-warning-subtle text-dark rounded-pill px-3 py-1">28 Periods / Week</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle text-center mb-0 small">
                            <thead class="table-light text-navy fw-bold">
                                <tr>
                                    <th style="width: 14%;">DAY</th>
                                    <th style="width: 17%;">PERIOD 1<br><span class="fw-normal text-muted">9:20 - 10:05</span></th>
                                    <th style="width: 17%;">PERIOD 2<br><span class="fw-normal text-muted">10:05 - 10:50</span></th>
                                    <th style="width: 17%;">PERIOD 3<br><span class="fw-normal text-muted">10:50 - 11:35</span></th>
                                    <th style="width: 17%;">PERIOD 4<br><span class="fw-normal text-muted">12:00 - 12:45</span></th>
                                    <th style="width: 18%;">PERIOD 5<br><span class="fw-normal text-muted">12:45 - 1:30</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">MONDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-326</strong><span class="text-secondary small">Adnan Hussain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-303</strong><span class="text-secondary small">Abdul Hadi</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-303</strong><span class="text-secondary small">Abdul Hadi</span></td>
                                    <td><strong class="text-warning-emphasis d-block">MGM-311</strong><span class="text-secondary small">Qurban</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-332</strong><span class="text-secondary small">Adnan Hussain</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">TUESDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-332</strong><span class="text-secondary small">Adnan Hussain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-332</strong><span class="text-secondary small">Adnan Hussain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-363</strong><span class="text-secondary small">Saqlain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">MGM-321</strong><span class="text-secondary small">Qurban</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-373</strong><span class="text-secondary small">Abdul Hadi</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">WEDNESDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-326</strong><span class="text-secondary small">Adnan Hussain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-345</strong><span class="text-secondary small">Iqbal Haider</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-303</strong><span class="text-secondary small">Abdul Hadi</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-345</strong><span class="text-secondary small">Iqbal Haider</span></td>
                                    <td><strong class="text-warning-emphasis d-block">MGM-311</strong><span class="text-secondary small">Qurban</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">THURSDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-326</strong><span class="text-secondary small">Adnan Hussain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-373</strong><span class="text-secondary small">Abdul Hadi</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-345</strong><span class="text-secondary small">Iqbal Haider</span></td>
                                    <td><strong class="text-warning-emphasis d-block">LIBRARY</strong><span class="text-secondary small">Manzar Hussain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">MGM-321</strong><span class="text-secondary small">Qurban</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">FRIDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-326</strong><span class="text-secondary small">Adnan Hussain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-345</strong><span class="text-secondary small">Iqbal Haider</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-363</strong><span class="text-secondary small">Saqlain</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">SATURDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-326</strong><span class="text-secondary small">Adnan Hussain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-326</strong><span class="text-secondary small">Adnan Hussain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-373</strong><span class="text-secondary small">Abdul Hadi</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-345</strong><span class="text-secondary small">Iqbal Haider</span></td>
                                    <td><strong class="text-warning-emphasis d-block">GEN-311</strong><span class="text-secondary small">Riaz Ahmad</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-light p-2 text-center text-muted small">
                        Assigned weekly periods: 28 &bull; Monday &ndash; Saturday &bull; Source: Final Weekly Timetable (4)
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- =========================================================
         3. CIVIL TECHNOLOGY (1st, 2nd & 3rd Year)
         ========================================================= --}}
    <div class="tab-pane fade" id="tt-ct-pane" role="tabpanel">
        <!-- Sub-Nav: Class Switcher -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success text-white rounded-pill px-3 py-1-5 fw-semibold">Civil Department</span>
                <span class="text-muted small">Choose Academic Class:</span>
            </div>
            <ul class="nav nav-pills gap-1 bg-white p-1 rounded-pill border shadow-2xs" id="ctClassTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-pill px-3 py-1 small fw-semibold" id="ct-1st-tab" data-bs-toggle="pill" data-bs-target="#ct-1st" type="button">Civil-1st</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1 small fw-semibold" id="ct-2nd-tab" data-bs-toggle="pill" data-bs-target="#ct-2nd" type="button">Civil-2nd</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1 small fw-semibold" id="ct-3rd-tab" data-bs-toggle="pill" data-bs-target="#ct-3rd" type="button">Civil-3rd</button>
                </li>
            </ul>
        </div>

        <div class="tab-content" id="ctClassContent">
            <!-- PAGE 7: Civil-1st -->
            <div class="tab-pane fade show active" id="ct-1st" role="tabpanel">
                <div class="card border rounded-4 shadow-xs bg-white overflow-hidden mb-3">
                    <div class="card-header bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-navy"><i class="bi bi-table me-2 text-success"></i>CLASS-WISE WEEKLY TIMETABLE: Civil-1st</span>
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">28 Periods / Week</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle text-center mb-0 small">
                            <thead class="table-light text-navy fw-bold">
                                <tr>
                                    <th style="width: 14%;">DAY</th>
                                    <th style="width: 17%;">PERIOD 1<br><span class="fw-normal text-muted">9:20 - 10:05</span></th>
                                    <th style="width: 17%;">PERIOD 2<br><span class="fw-normal text-muted">10:05 - 10:50</span></th>
                                    <th style="width: 17%;">PERIOD 3<br><span class="fw-normal text-muted">10:50 - 11:35</span></th>
                                    <th style="width: 17%;">PERIOD 4<br><span class="fw-normal text-muted">12:00 - 12:45</span></th>
                                    <th style="width: 18%;">PERIOD 5<br><span class="fw-normal text-muted">12:45 - 1:30</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">MONDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-124</strong><span class="text-secondary small">Mujahid Ali</span></td>
                                    <td><strong class="text-success d-block">MATH-113</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                    <td><strong class="text-success d-block">CIVIL-153</strong><span class="text-secondary small">Khawaja Aman</span></td>
                                    <td><strong class="text-success d-block">CIVIL-103</strong><span class="text-secondary small">Jamil Hussain</span></td>
                                    <td><strong class="text-success d-block">CIVIL-103</strong><span class="text-secondary small">Jamil Hussain</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">TUESDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-124</strong><span class="text-secondary small">Mujahid Ali</span></td>
                                    <td><strong class="text-success d-block">ENG-112</strong><span class="text-secondary small">Khurram Abbas</span></td>
                                    <td><strong class="text-success d-block">CIVIL-153</strong><span class="text-secondary small">Khawaja Aman</span></td>
                                    <td><strong class="text-success d-block">CIVIL-103</strong><span class="text-secondary small">Jamil Hussain</span></td>
                                    <td><strong class="text-success d-block">PHY-122</strong><span class="text-secondary small">Khanum</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">WEDNESDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-124</strong><span class="text-secondary small">Mujahid Ali</span></td>
                                    <td><strong class="text-success d-block">CIVIL-124</strong><span class="text-secondary small">Mujahid Ali</span></td>
                                    <td><strong class="text-success d-block">CIVIL-103</strong><span class="text-secondary small">Jamil Hussain</span></td>
                                    <td><strong class="text-success d-block">ENG-112</strong><span class="text-secondary small">Khurram Abbas</span></td>
                                    <td><strong class="text-success d-block">COMP-121</strong><span class="text-secondary small">Batool Zehra</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">THURSDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-153</strong><span class="text-secondary small">Khawaja Aman</span></td>
                                    <td><strong class="text-success d-block">TTQ-111 / CIVIC-111</strong><span class="text-secondary small">Riaz Ahmad</span></td>
                                    <td><strong class="text-success d-block">CIVIL-153</strong><span class="text-secondary small">Khawaja Aman</span></td>
                                    <td><strong class="text-success d-block">ENG-112</strong><span class="text-secondary small">Khurram Abbas</span></td>
                                    <td><strong class="text-success d-block">SHOP-131</strong><span class="text-secondary small">Jamil Hussain</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">FRIDAY</td>
                                    <td><strong class="text-success d-block">CH-112</strong><span class="text-secondary small">Zamir</span></td>
                                    <td><strong class="text-success d-block">MATH-113</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                    <td><strong class="text-success d-block">MATH-113</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">SATURDAY</td>
                                    <td><strong class="text-success d-block">CH-112</strong><span class="text-secondary small">Zamir</span></td>
                                    <td><strong class="text-success d-block">PHY-122</strong><span class="text-secondary small">Khanum</span></td>
                                    <td><strong class="text-success d-block">SHOP-131</strong><span class="text-secondary small">Jamil Hussain</span></td>
                                    <td><strong class="text-success d-block">GEN-111</strong><span class="text-secondary small">Riaz Ahmad</span></td>
                                    <td><strong class="text-success d-block">PHY-122</strong><span class="text-secondary small">Khanum</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-light p-2 text-center text-muted small">
                        Assigned weekly periods: 28 &bull; Monday &ndash; Saturday &bull; Source: Final Weekly Timetable (4)
                    </div>
                </div>
            </div>

            <!-- PAGE 8: Civil-2nd -->
            <div class="tab-pane fade" id="ct-2nd" role="tabpanel">
                <div class="card border rounded-4 shadow-xs bg-white overflow-hidden mb-3">
                    <div class="card-header bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-navy"><i class="bi bi-table me-2 text-success"></i>CLASS-WISE WEEKLY TIMETABLE: Civil-2nd</span>
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">28 Periods / Week</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle text-center mb-0 small">
                            <thead class="table-light text-navy fw-bold">
                                <tr>
                                    <th style="width: 14%;">DAY</th>
                                    <th style="width: 17%;">PERIOD 1<br><span class="fw-normal text-muted">9:20 - 10:05</span></th>
                                    <th style="width: 17%;">PERIOD 2<br><span class="fw-normal text-muted">10:05 - 10:50</span></th>
                                    <th style="width: 17%;">PERIOD 3<br><span class="fw-normal text-muted">10:50 - 11:35</span></th>
                                    <th style="width: 17%;">PERIOD 4<br><span class="fw-normal text-muted">12:00 - 12:45</span></th>
                                    <th style="width: 18%;">PERIOD 5<br><span class="fw-normal text-muted">12:45 - 1:30</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">MONDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-PHT-203</strong><span class="text-secondary small">Jamil Hussain</span></td>
                                    <td><strong class="text-success d-block">CIVIL-PHT-203</strong><span class="text-secondary small">Jamil Hussain</span></td>
                                    <td><strong class="text-success d-block">MATH-212</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                    <td><strong class="text-success d-block">CIVIL-283</strong><span class="text-secondary small">Khawaja Aman</span></td>
                                    <td><strong class="text-success d-block">CIVIL-204</strong><span class="text-secondary small">Mujahid Ali</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">TUESDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-292</strong><span class="text-secondary small">Jamil Hussain</span></td>
                                    <td><strong class="text-success d-block">MATH-212</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                    <td><strong class="text-success d-block">TTQ-211 / CIVIC-211</strong><span class="text-secondary small">Riaz Ahmad</span></td>
                                    <td><strong class="text-success d-block">GEN-221</strong><span class="text-secondary small">Khurram Abbas</span></td>
                                    <td><strong class="text-success d-block">CIVIL-204</strong><span class="text-secondary small">Mujahid Ali</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">WEDNESDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-273</strong><span class="text-secondary small">Jamil Hussain</span></td>
                                    <td><strong class="text-success d-block">MATH-212</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                    <td><strong class="text-success d-block">CIVIL-283</strong><span class="text-secondary small">Khawaja Aman</span></td>
                                    <td><strong class="text-success d-block">CIVIL-204</strong><span class="text-secondary small">Mujahid Ali</span></td>
                                    <td><strong class="text-success d-block">CIVIL-204</strong><span class="text-secondary small">Mujahid Ali</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">THURSDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-PHT-203</strong><span class="text-secondary small">Jamil Hussain</span></td>
                                    <td><strong class="text-success d-block">CIVIL-EM-263</strong><span class="text-secondary small">Tahir Abbas</span></td>
                                    <td><strong class="text-success d-block">CIVIL-EM-263</strong><span class="text-secondary small">Tahir Abbas</span></td>
                                    <td><strong class="text-success d-block">GEN-201</strong><span class="text-secondary small">Riaz Ahmad</span></td>
                                    <td><strong class="text-success d-block">CIVIL-283</strong><span class="text-secondary small">Khawaja Aman</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">FRIDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-273</strong><span class="text-secondary small">Jamil Hussain</span></td>
                                    <td><strong class="text-success d-block">CIVIL-EM-263</strong><span class="text-secondary small">Tahir Abbas</span></td>
                                    <td><strong class="text-success d-block">CIVIL-283</strong><span class="text-secondary small">Khawaja Aman</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">SATURDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-273</strong><span class="text-secondary small">Jamil Hussain</span></td>
                                    <td><strong class="text-success d-block">CIVIL-EM-263</strong><span class="text-secondary small">Tahir Abbas</span></td>
                                    <td><strong class="text-success d-block">CIVIL-EM-263</strong><span class="text-secondary small">Tahir Abbas</span></td>
                                    <td><strong class="text-success d-block">CIVIL-212</strong><span class="text-secondary small">Manzar Hussain</span></td>
                                    <td><strong class="text-success d-block">CIVIL-292</strong><span class="text-secondary small">Jamil Hussain</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-light p-2 text-center text-muted small">
                        Assigned weekly periods: 28 &bull; Monday &ndash; Saturday &bull; Source: Final Weekly Timetable (4)
                    </div>
                </div>
            </div>

            <!-- PAGE 9: Civil-3rd -->
            <div class="tab-pane fade" id="ct-3rd" role="tabpanel">
                <div class="card border rounded-4 shadow-xs bg-white overflow-hidden mb-3">
                    <div class="card-header bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-navy"><i class="bi bi-table me-2 text-success"></i>CLASS-WISE WEEKLY TIMETABLE: Civil-3rd</span>
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">28 Periods / Week</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle text-center mb-0 small">
                            <thead class="table-light text-navy fw-bold">
                                <tr>
                                    <th style="width: 14%;">DAY</th>
                                    <th style="width: 17%;">PERIOD 1<br><span class="fw-normal text-muted">9:20 - 10:05</span></th>
                                    <th style="width: 17%;">PERIOD 2<br><span class="fw-normal text-muted">10:05 - 10:50</span></th>
                                    <th style="width: 17%;">PERIOD 3<br><span class="fw-normal text-muted">10:50 - 11:35</span></th>
                                    <th style="width: 17%;">PERIOD 4<br><span class="fw-normal text-muted">12:00 - 12:45</span></th>
                                    <th style="width: 18%;">PERIOD 5<br><span class="fw-normal text-muted">12:45 - 1:30</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">MONDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-374</strong><span class="text-secondary small">Tahir Abbas</span></td>
                                    <td><strong class="text-success d-block">CIVIL-374</strong><span class="text-secondary small">Tahir Abbas</span></td>
                                    <td><strong class="text-success d-block">MGM-341</strong><span class="text-secondary small">Qurban</span></td>
                                    <td><strong class="text-success d-block">CIVIL-324</strong><span class="text-secondary small">Manzar Hussain</span></td>
                                    <td><strong class="text-success d-block">CIVIL-393</strong><span class="text-secondary small">Manzar Hussain</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">TUESDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-313</strong><span class="text-secondary small">Tahir Abbas</span></td>
                                    <td><strong class="text-success d-block">CIVIL-313</strong><span class="text-secondary small">Tahir Abbas</span></td>
                                    <td><strong class="text-success d-block">CIVIL-324</strong><span class="text-secondary small">Manzar Hussain</span></td>
                                    <td><strong class="text-success d-block">GEN-301</strong><span class="text-secondary small">Riaz Ahmad</span></td>
                                    <td><strong class="text-success d-block">CIVIL-304</strong><span class="text-secondary small">Khawaja Aman</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">WEDNESDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-374</strong><span class="text-secondary small">Tahir Abbas</span></td>
                                    <td><strong class="text-success d-block">CIVIL-374</strong><span class="text-secondary small">Tahir Abbas</span></td>
                                    <td><strong class="text-success d-block">CIVIL-333</strong><span class="text-secondary small">Mujahid Ali</span></td>
                                    <td><strong class="text-success d-block">CIVIL-393</strong><span class="text-secondary small">Manzar Hussain</span></td>
                                    <td><strong class="text-success d-block">CIVIL-304</strong><span class="text-secondary small">Khawaja Aman</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">THURSDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-374</strong><span class="text-secondary small">Tahir Abbas</span></td>
                                    <td><strong class="text-success d-block">CIVIL-333</strong><span class="text-secondary small">Mujahid Ali</span></td>
                                    <td><strong class="text-success d-block">CIVIL-333</strong><span class="text-secondary small">Mujahid Ali</span></td>
                                    <td><strong class="text-success d-block">CIVIL-304</strong><span class="text-secondary small">Khawaja Aman</span></td>
                                    <td><strong class="text-success d-block">CIVIL-393</strong><span class="text-secondary small">Manzar Hussain</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">FRIDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-313</strong><span class="text-secondary small">Tahir Abbas</span></td>
                                    <td><strong class="text-success d-block">CIVIL-304</strong><span class="text-secondary small">Khawaja Aman</span></td>
                                    <td><strong class="text-success d-block">CIVIL-393</strong><span class="text-secondary small">Manzar Hussain</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">SATURDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-313</strong><span class="text-secondary small">Tahir Abbas</span></td>
                                    <td><strong class="text-success d-block">CIVIL-324</strong><span class="text-secondary small">Manzar Hussain</span></td>
                                    <td><strong class="text-success d-block">CIVIL-324</strong><span class="text-secondary small">Manzar Hussain</span></td>
                                    <td><strong class="text-success d-block">CIVIL-333</strong><span class="text-secondary small">Mujahid Ali</span></td>
                                    <td><strong class="text-success d-block">CIVIL-324</strong><span class="text-secondary small">Manzar Hussain</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-light p-2 text-center text-muted small">
                        Assigned weekly periods: 28 &bull; Monday &ndash; Saturday &bull; Source: Final Weekly Timetable (4)
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- =========================================================
         4. GENERAL TEACHERS & APPLIED SCIENCES DEPARTMENT
         Teachers: Khanum, Riaz Ahmad, Arifa Zahra, Zamir,
                   Iqbal Haider, Khurram Abbas, Saqlain, Batool Zehra
         ========================================================= --}}
    <div class="tab-pane fade" id="tt-gen-pane" role="tabpanel">
        <!-- Sub-Nav: Teacher & Schedule Switcher -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="badge text-white rounded-pill px-3 py-1-5 fw-semibold" style="background-color: #6366f1;">General Department</span>
                <span class="text-muted small">Select Schedule View or Specific Teacher:</span>
            </div>
            <ul class="nav nav-pills gap-1 bg-white p-1 rounded-pill border shadow-2xs flex-wrap" id="genTeacherTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-pill px-3 py-1 small fw-semibold" id="gen-all-tab" data-bs-toggle="pill" data-bs-target="#gen-all" type="button">Master Overview</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1 small fw-semibold" id="gen-khanum-tab" data-bs-toggle="pill" data-bs-target="#gen-khanum" type="button">Khanum</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1 small fw-semibold" id="gen-riaz-tab" data-bs-toggle="pill" data-bs-target="#gen-riaz" type="button">Riaz Ahmad</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1 small fw-semibold" id="gen-arifa-tab" data-bs-toggle="pill" data-bs-target="#gen-arifa" type="button">Arifa Zahra</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1 small fw-semibold" id="gen-zameer-tab" data-bs-toggle="pill" data-bs-target="#gen-zameer" type="button">Zamir</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1 small fw-semibold" id="gen-iqbal-tab" data-bs-toggle="pill" data-bs-target="#gen-iqbal" type="button">Iqbal Haider</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1 small fw-semibold" id="gen-khurram-tab" data-bs-toggle="pill" data-bs-target="#gen-khurram" type="button">Khurram Abbas</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1 small fw-semibold" id="gen-saqlain-tab" data-bs-toggle="pill" data-bs-target="#gen-saqlain" type="button">Saqlain</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1 small fw-semibold" id="gen-batool-tab" data-bs-toggle="pill" data-bs-target="#gen-batool" type="button">Batool Zehra</button>
                </li>
            </ul>
        </div>

        <div class="tab-content" id="genTeacherContent">
            <!-- 1. Master Overview Table -->
            <div class="tab-pane fade show active" id="gen-all" role="tabpanel">
                <div class="card border rounded-4 shadow-xs bg-white overflow-hidden mb-3">
                    <div class="card-header bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-navy"><i class="bi bi-table me-2 text-primary"></i>GENERAL FACULTY WEEKLY TEACHING SCHEDULE (All Disciplines)</span>
                        <span class="badge rounded-pill px-3 py-1 text-white" style="background-color: #6366f1;">8 General Teachers</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle text-center mb-0 small">
                            <thead class="table-light text-navy fw-bold">
                                <tr>
                                    <th style="width: 14%;">DAY</th>
                                    <th style="width: 17%;">PERIOD 1<br><span class="fw-normal text-muted">9:20 - 10:05</span></th>
                                    <th style="width: 17%;">PERIOD 2<br><span class="fw-normal text-muted">10:05 - 10:50</span></th>
                                    <th style="width: 17%;">PERIOD 3<br><span class="fw-normal text-muted">10:50 - 11:35</span></th>
                                    <th style="width: 17%;">PERIOD 4<br><span class="fw-normal text-muted">12:00 - 12:45</span></th>
                                    <th style="width: 18%;">PERIOD 5<br><span class="fw-normal text-muted">12:45 - 1:30</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">MONDAY</td>
                                    <td><strong class="text-indigo d-block">CIT-334</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                    <td><strong class="text-indigo d-block">ENG-112 / CIT-235</strong><span class="text-secondary small">Khurram Abbas / Riaz Ahmad</span></td>
                                    <td><strong class="text-indigo d-block">CIT-103 / CIT-244 / PHY-122</strong><span class="text-secondary small">Batool Zehra / Arifa Zahra / Saqlain</span></td>
                                    <td><strong class="text-indigo d-block">CH-132</strong><span class="text-secondary small">Zamir</span></td>
                                    <td><strong class="text-indigo d-block">PHY-132 / MGT-211</strong><span class="text-secondary small">Khanum / Khurram Abbas</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">TUESDAY</td>
                                    <td><strong class="text-indigo d-block">CIT-334</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                    <td><strong class="text-indigo d-block">PHY-132 / CIT-235</strong><span class="text-secondary small">Khanum / Riaz Ahmad</span></td>
                                    <td><strong class="text-indigo d-block">CIT-124 / CIT-244 / PHY-122</strong><span class="text-secondary small">Iqbal Haider / Arifa Zahra / Saqlain</span></td>
                                    <td><strong class="text-indigo d-block">CIT-103 / GEN-301</strong><span class="text-secondary small">Batool Zehra / Riaz Ahmad</span></td>
                                    <td><strong class="text-indigo d-block">ENG-112 / MGT-211</strong><span class="text-secondary small">Khurram Abbas</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">WEDNESDAY</td>
                                    <td><strong class="text-indigo d-block">CIT-334</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                    <td><strong class="text-indigo d-block">ENG-112 / CIT-235</strong><span class="text-secondary small">Khurram Abbas / Riaz Ahmad</span></td>
                                    <td><strong class="text-indigo d-block">CIT-124 / CIT-244 / PHY-122</strong><span class="text-secondary small">Iqbal Haider / Arifa Zahra / Saqlain</span></td>
                                    <td><strong class="text-indigo d-block">TTQ-111</strong><span class="text-secondary small">Riaz Ahmad</span></td>
                                    <td><strong class="text-indigo d-block">MATH-123 / MGT-211</strong><span class="text-secondary small">Arifa Zahra / Khurram Abbas</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">THURSDAY</td>
                                    <td><strong class="text-indigo d-block">ENG-112 / CIT-334</strong><span class="text-secondary small">Khurram Abbas / Arifa Zahra</span></td>
                                    <td><strong class="text-indigo d-block">MATH-123 / CIT-235</strong><span class="text-secondary small">Arifa Zahra / Riaz Ahmad</span></td>
                                    <td><strong class="text-indigo d-block">CIT-101 / CIT-244 / PHY-122</strong><span class="text-secondary small">Khanum / Arifa Zahra / Saqlain</span></td>
                                    <td><strong class="text-indigo d-block">CH-132</strong><span class="text-secondary small">Zamir</span></td>
                                    <td><strong class="text-indigo d-block">GEN-111 / MGT-211</strong><span class="text-secondary small">Riaz Ahmad / Khurram Abbas</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">FRIDAY</td>
                                    <td><strong class="text-indigo d-block">CIT-124 / CIT-334</strong><span class="text-secondary small">Iqbal Haider / Arifa Zahra</span></td>
                                    <td><strong class="text-indigo d-block">PHY-132 / CIT-235</strong><span class="text-secondary small">Khanum / Riaz Ahmad</span></td>
                                    <td><strong class="text-indigo d-block">CIT-103 / CIT-244 / PHY-122</strong><span class="text-secondary small">Batool Zehra / Arifa Zahra / Saqlain</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">SATURDAY</td>
                                    <td><strong class="text-indigo d-block">CIT-334</strong><span class="text-secondary small">Arifa Zahra</span></td>
                                    <td><strong class="text-indigo d-block">MATH-123 / CIT-235</strong><span class="text-secondary small">Arifa Zahra / Riaz Ahmad</span></td>
                                    <td><strong class="text-indigo d-block">PHY-132 / CIT-244 / PHY-122</strong><span class="text-secondary small">Khanum / Arifa Zahra / Saqlain</span></td>
                                    <td><strong class="text-indigo d-block">CH-132</strong><span class="text-secondary small">Zamir</span></td>
                                    <td><strong class="text-indigo d-block">MGT-211 / GEN-311</strong><span class="text-secondary small">Khurram Abbas</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-light p-2 text-center text-muted small">
                        Weekly periods: General Department &bull; Applied Science, Humanities &amp; General Computing &bull; Source: Final Weekly Timetable (4)
                    </div>
                </div>
            </div>

            <!-- 2. Khanum's Personal Schedule -->
            <div class="tab-pane fade" id="gen-khanum" role="tabpanel">
                <div class="card border rounded-4 shadow-xs bg-white overflow-hidden mb-3">
                    <div class="card-header bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold text-navy"><i class="bi bi-person-workspace text-primary me-2"></i>Khanum</span>
                            <small class="text-muted d-block">Senior Instructor (English, Technical Writing &amp; Humanities)</small>
                        </div>
                        <span class="badge bg-primary rounded-pill px-3 py-1">Employee ID: GPI-GEN-403</span>
                    </div>
                    <div class="p-3">
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Teaching Subjects</small>
                                    <strong class="text-navy">Eng-112 (English), CIT-101, Phy-132</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Target Classes</small>
                                    <strong class="text-navy">CIT 1st, Electrical 1st, Civil 1st</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Faculty Office</small>
                                    <strong class="text-navy">Language Lab, 1st Floor</strong>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm text-center align-middle mb-0">
                                <thead class="table-light text-navy fw-bold">
                                    <tr>
                                        <th>DAY</th>
                                        <th>PERIOD</th>
                                        <th>TIME</th>
                                        <th>CLASS</th>
                                        <th>SUBJECT CODE</th>
                                        <th>TOPIC / VENUE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td>Monday</td><td>Period 5</td><td>12:45 - 1:30 PM</td><td>Computer-1st</td><td><span class="badge bg-primary">PHY-132</span></td><td>Applied Physics / Science Lab</td></tr>
                                    <tr><td>Tuesday</td><td>Period 2</td><td>10:05 - 10:50 AM</td><td>Computer-1st</td><td><span class="badge bg-primary">PHY-132</span></td><td>Applied Physics / Science Lab</td></tr>
                                    <tr><td>Thursday</td><td>Period 3</td><td>10:50 - 11:35 AM</td><td>Computer-1st</td><td><span class="badge bg-primary">CIT-101</span></td><td>Basic Electronics / Language Lab</td></tr>
                                    <tr><td>Friday</td><td>Period 2</td><td>10:05 - 10:50 AM</td><td>Computer-1st</td><td><span class="badge bg-primary">PHY-132</span></td><td>Applied Physics / Science Lab</td></tr>
                                    <tr><td>Saturday</td><td>Period 3</td><td>10:50 - 11:35 AM</td><td>Computer-1st</td><td><span class="badge bg-primary">PHY-132</span></td><td>Applied Physics / Science Lab</td></tr>
                                    <tr><td>Mon - Sat</td><td>Period 4</td><td>12:00 - 12:45 PM</td><td>ET &amp; CT 1st</td><td><span class="badge bg-primary">ENG-112</span></td><td>Technical English &amp; Report Writing</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Riaz Ahmad's Personal Schedule -->
            <div class="tab-pane fade" id="gen-riaz" role="tabpanel">
                <div class="card border rounded-4 shadow-xs bg-white overflow-hidden mb-3">
                    <div class="card-header bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold text-navy"><i class="bi bi-person-workspace text-primary me-2"></i>Riaz Ahmad</span>
                            <small class="text-muted d-block">Instructor (Islamiyat) &bull; All Technologies</small>
                        </div>
                        <span class="badge bg-primary rounded-pill px-3 py-1">Employee ID: GPI-GEN-111</span>
                    </div>
                    <div class="p-3">
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Teaching Subjects</small>
                                    <strong class="text-navy">GEN-111, TTQ-111 (All Technologies)</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Target Classes</small>
                                    <strong class="text-navy">CIT, Electrical &amp; Civil (All Technologies)</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Faculty Office</small>
                                    <strong class="text-navy">General Studies Block</strong>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm text-center align-middle mb-0">
                                <thead class="table-light text-navy fw-bold">
                                    <tr>
                                        <th>DAY</th>
                                        <th>PERIOD</th>
                                        <th>TIME</th>
                                        <th>CLASS</th>
                                        <th>SUBJECT CODE</th>
                                        <th>TOPIC / VENUE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td>Mon - Sat</td><td>Period 2</td><td>10:05 - 10:50 AM</td><td>Computer-2nd</td><td><span class="badge bg-primary">CIT-235</span></td><td>Computer Architecture &amp; Hardware Interfacing</td></tr>
                                    <tr><td>Wednesday</td><td>Period 4</td><td>12:00 - 12:45 PM</td><td>Computer-1st</td><td><span class="badge bg-primary">TTQ-111</span></td><td>Tarjuma-tul-Quran / Room 2</td></tr>
                                    <tr><td>Thursday</td><td>Period 5</td><td>12:45 - 1:30 PM</td><td>Computer-1st</td><td><span class="badge bg-primary">GEN-111</span></td><td>General Studies / Hall A</td></tr>
                                    <tr><td>Tuesday</td><td>Period 4</td><td>12:00 - 12:45 PM</td><td>Civil-3rd</td><td><span class="badge bg-primary">GEN-301</span></td><td>General Technical Studies / Civil Wing</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Arifa Zahra's Personal Schedule -->
            <div class="tab-pane fade" id="gen-arifa" role="tabpanel">
                <div class="card border rounded-4 shadow-xs bg-white overflow-hidden mb-3">
                    <div class="card-header bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold text-navy"><i class="bi bi-person-workspace text-primary me-2"></i>Arifa Zahra</span>
                            <small class="text-muted d-block">Instructor in Graphic Design, Office Automation &amp; Networks</small>
                        </div>
                        <span class="badge bg-primary rounded-pill px-3 py-1">Employee ID: GPI-GEN-407</span>
                    </div>
                    <div class="p-3">
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Teaching Subjects</small>
                                    <strong class="text-navy">CIT-244 (Graphics), CIT-334 (Networks), Math-123</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Target Classes</small>
                                    <strong class="text-navy">CIT 1st, CIT 2nd, CIT 3rd Year</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Faculty Office</small>
                                    <strong class="text-navy">Cisco Networking Center, 1st Floor</strong>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm text-center align-middle mb-0">
                                <thead class="table-light text-navy fw-bold">
                                    <tr>
                                        <th>DAY</th>
                                        <th>PERIOD</th>
                                        <th>TIME</th>
                                        <th>CLASS</th>
                                        <th>SUBJECT CODE</th>
                                        <th>TOPIC / VENUE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td>Mon - Sat</td><td>Period 1</td><td>9:20 - 10:05 AM</td><td>Computer-3rd</td><td><span class="badge bg-primary">CIT-334</span></td><td>Data Comm &amp; Computer Networks / Cisco Lab</td></tr>
                                    <tr><td>Mon - Sat</td><td>Period 3</td><td>10:50 - 11:35 AM</td><td>Computer-2nd</td><td><span class="badge bg-primary">CIT-244</span></td><td>Graphic Design &amp; Office Automation / Lab 1</td></tr>
                                    <tr><td>Wednesday</td><td>Period 5</td><td>12:45 - 1:30 PM</td><td>Computer-1st</td><td><span class="badge bg-primary">MATH-123</span></td><td>Applied Mathematics / Room 2</td></tr>
                                    <tr><td>Thursday</td><td>Period 2</td><td>10:05 - 10:50 AM</td><td>Computer-1st</td><td><span class="badge bg-primary">MATH-123</span></td><td>Applied Mathematics / Room 2</td></tr>
                                    <tr><td>Saturday</td><td>Period 2</td><td>10:05 - 10:50 AM</td><td>Computer-1st</td><td><span class="badge bg-primary">MATH-123</span></td><td>Applied Mathematics / Room 2</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 5. Zamir's Personal Schedule -->
            <div class="tab-pane fade" id="gen-zameer" role="tabpanel">
                <div class="card border rounded-4 shadow-xs bg-white overflow-hidden mb-3">
                    <div class="card-header bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold text-navy"><i class="bi bi-person-workspace text-primary me-2"></i>Zamir</span>
                            <small class="text-muted d-block">Instructor in Applied Chemistry &amp; Engineering Materials</small>
                        </div>
                        <span class="badge bg-primary rounded-pill px-3 py-1">Employee ID: GPI-GEN-402</span>
                    </div>
                    <div class="p-3">
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Teaching Subjects</small>
                                    <strong class="text-navy">CH-132 (Applied Chemistry &amp; Materials)</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Target Classes</small>
                                    <strong class="text-navy">CIT 1st, Electrical 1st, Civil 1st Year</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Faculty Office</small>
                                    <strong class="text-navy">Chemistry Testing Lab, Science Block</strong>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm text-center align-middle mb-0">
                                <thead class="table-light text-navy fw-bold">
                                    <tr>
                                        <th>DAY</th>
                                        <th>PERIOD</th>
                                        <th>TIME</th>
                                        <th>CLASS</th>
                                        <th>SUBJECT CODE</th>
                                        <th>TOPIC / VENUE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td>Monday</td><td>Period 4</td><td>12:00 - 12:45 PM</td><td>Computer-1st</td><td><span class="badge bg-primary">CH-132</span></td><td>Applied Chemistry / Chemistry Lab</td></tr>
                                    <tr><td>Thursday</td><td>Period 4</td><td>12:00 - 12:45 PM</td><td>Computer-1st</td><td><span class="badge bg-primary">CH-132</span></td><td>Applied Chemistry / Chemistry Lab</td></tr>
                                    <tr><td>Saturday</td><td>Period 4</td><td>12:00 - 12:45 PM</td><td>Computer-1st</td><td><span class="badge bg-primary">CH-132</span></td><td>Applied Chemistry / Chemistry Lab</td></tr>
                                    <tr><td>Mon - Sat</td><td>Period 4</td><td>12:00 - 12:45 PM</td><td>Electrical-1st</td><td><span class="badge bg-primary">CH-132</span></td><td>Applied Chemistry for Electrical Engg</td></tr>
                                    <tr><td>Mon - Sat</td><td>Period 4</td><td>12:00 - 12:45 PM</td><td>Civil-1st</td><td><span class="badge bg-primary">CH-132</span></td><td>Engineering Material Chemistry</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 6. Iqbal Haider's Personal Schedule -->
            <div class="tab-pane fade" id="gen-iqbal" role="tabpanel">
                <div class="card border rounded-4 shadow-xs bg-white overflow-hidden mb-3">
                    <div class="card-header bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold text-navy"><i class="bi bi-person-workspace text-primary me-2"></i>Iqbal Haider</span>
                            <small class="text-muted d-block">Instructor (Electrical Engineering Technology)</small>
                        </div>
                        <span class="badge bg-primary rounded-pill px-3 py-1">Employee ID: GPI-CT-109</span>
                    </div>
                    <div class="p-3">
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Teaching Subjects</small>
                                    <strong class="text-navy">CIT-124, ET-273, ET-345</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Target Classes</small>
                                    <strong class="text-navy">CIT 1st, Electrical 2nd &amp; 3rd Year</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Faculty Office</small>
                                    <strong class="text-navy">Electrical Engineering Technology Lab</strong>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm text-center align-middle mb-0">
                                <thead class="table-light text-navy fw-bold">
                                    <tr>
                                        <th>DAY</th>
                                        <th>PERIOD</th>
                                        <th>TIME</th>
                                        <th>CLASS</th>
                                        <th>SUBJECT CODE</th>
                                        <th>TOPIC / VENUE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td>Tuesday</td><td>Period 3</td><td>10:50 - 11:35 AM</td><td>Computer-1st</td><td><span class="badge bg-primary">CIT-124</span></td><td>Computing Principles / Room 3</td></tr>
                                    <tr><td>Wednesday</td><td>Period 3</td><td>10:50 - 11:35 AM</td><td>Computer-1st</td><td><span class="badge bg-primary">CIT-124</span></td><td>Computing Principles / Room 3</td></tr>
                                    <tr><td>Friday</td><td>Period 1</td><td>9:20 - 10:05 AM</td><td>Computer-1st</td><td><span class="badge bg-primary">CIT-124</span></td><td>Computing Principles / Room 3</td></tr>
                                    <tr><td>Mon - Sat</td><td>Period 4</td><td>12:00 - 12:45 PM</td><td>Computer-2nd</td><td><span class="badge bg-primary">MATH-233</span></td><td>Applied Mathematics II (Differential Equations)</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 7. Khurram Abbas's Personal Schedule -->
            <div class="tab-pane fade" id="gen-khurram" role="tabpanel">
                <div class="card border rounded-4 shadow-xs bg-white overflow-hidden mb-3">
                    <div class="card-header bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold text-navy"><i class="bi bi-person-workspace text-primary me-2"></i>Khurram Abbas</span>
                            <small class="text-muted d-block">Instructor (English) &bull; Civil Engineering Technology</small>
                        </div>
                        <span class="badge bg-success rounded-pill px-3 py-1">Employee ID: GPI-GEN-403</span>
                    </div>
                    <div class="p-3">
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Teaching Subjects</small>
                                    <strong class="text-navy">English (R-26), Gen (221), ENG-112, MGT-211</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Target Classes</small>
                                    <strong class="text-navy">Civil 1st &amp; 2nd Year, CIT &amp; Electrical</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Faculty Office</small>
                                    <strong class="text-navy">Civil Engineering Technology Block</strong>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm text-center align-middle mb-0">
                                <thead class="table-light text-navy fw-bold">
                                    <tr>
                                        <th>DAY</th>
                                        <th>PERIOD</th>
                                        <th>TIME</th>
                                        <th>CLASS</th>
                                        <th>SUBJECT CODE</th>
                                        <th>TOPIC / VENUE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td>Monday</td><td>Period 2</td><td>10:05 - 10:50 AM</td><td>Computer-1st</td><td><span class="badge bg-primary">ENG-112</span></td><td>English Communication / Room 1</td></tr>
                                    <tr><td>Tuesday</td><td>Period 5</td><td>12:45 - 1:30 PM</td><td>Computer-1st</td><td><span class="badge bg-primary">ENG-112</span></td><td>English Communication / Room 1</td></tr>
                                    <tr><td>Wednesday</td><td>Period 2</td><td>10:05 - 10:50 AM</td><td>Computer-1st</td><td><span class="badge bg-primary">ENG-112</span></td><td>English Communication / Room 1</td></tr>
                                    <tr><td>Thursday</td><td>Period 1</td><td>9:20 - 10:05 AM</td><td>Computer-1st</td><td><span class="badge bg-primary">ENG-112</span></td><td>English Communication / Room 1</td></tr>
                                    <tr><td>Mon - Sat</td><td>Period 5</td><td>12:45 - 1:30 PM</td><td>Computer-2nd</td><td><span class="badge bg-primary">MGT-211</span></td><td>Industrial Management &amp; Economics</td></tr>
                                    <tr><td>Mon - Sat</td><td>Period 4</td><td>12:00 - 12:45 PM</td><td>Computer-3rd</td><td><span class="badge bg-primary">GEN-311</span></td><td>Management &amp; Human Relations</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 8. Saqlain's Personal Schedule -->
            <div class="tab-pane fade" id="gen-saqlain" role="tabpanel">
                <div class="card border rounded-4 shadow-xs bg-white overflow-hidden mb-3">
                    <div class="card-header bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold text-navy"><i class="bi bi-person-workspace text-primary me-2"></i>Saqlain</span>
                            <small class="text-muted d-block">Instructor in Applied Physics for Engineers</small>
                        </div>
                        <span class="badge bg-primary rounded-pill px-3 py-1">Employee ID: GPI-GEN-404</span>
                    </div>
                    <div class="p-3">
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Teaching Subjects</small>
                                    <strong class="text-navy">PHY-122 (Applied Physics &amp; Mechanics)</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Target Classes</small>
                                    <strong class="text-navy">Electrical 1st, Civil 1st Year</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Faculty Office</small>
                                    <strong class="text-navy">Physics Lab, Science Block</strong>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm text-center align-middle mb-0">
                                <thead class="table-light text-navy fw-bold">
                                    <tr>
                                        <th>DAY</th>
                                        <th>PERIOD</th>
                                        <th>TIME</th>
                                        <th>CLASS</th>
                                        <th>SUBJECT CODE</th>
                                        <th>TOPIC / VENUE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td>Mon - Sat</td><td>Period 3</td><td>10:50 - 11:35 AM</td><td>Electrical-1st</td><td><span class="badge bg-primary">PHY-122</span></td><td>Applied Physics for Electrical Engineers / Physics Lab</td></tr>
                                    <tr><td>Mon - Sat</td><td>Period 3</td><td>10:50 - 11:35 AM</td><td>Civil-1st</td><td><span class="badge bg-primary">PHY-122</span></td><td>Applied Physics &amp; Engineering Mechanics / Physics Lab</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 9. Batool Zehra's Personal Schedule -->
            <div class="tab-pane fade" id="gen-batool" role="tabpanel">
                <div class="card border rounded-4 shadow-xs bg-white overflow-hidden mb-3">
                    <div class="card-header bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold text-navy"><i class="bi bi-person-workspace text-primary me-2"></i>Batool Zehra</span>
                            <small class="text-muted d-block">IT Faculty (CIT) &bull; Web &amp; ICT Instructor</small>
                        </div>
                        <span class="badge bg-primary rounded-pill px-3 py-1">Employee ID: GPI-CIT-104</span>
                    </div>
                    <div class="p-3">
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Teaching Subjects</small>
                                    <strong class="text-navy">CIT-103, PHY-132, CIT-314 (Web Dev)</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Target Classes</small>
                                    <strong class="text-navy">CIT 1st, CIT 3rd Year</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <small class="text-muted d-block mb-1">Faculty Office</small>
                                    <strong class="text-navy">Science Lab &amp; Room 3, Ground Floor</strong>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm text-center align-middle mb-0">
                                <thead class="table-light text-navy fw-bold">
                                    <tr>
                                        <th>DAY</th>
                                        <th>PERIOD</th>
                                        <th>TIME</th>
                                        <th>CLASS</th>
                                        <th>SUBJECT CODE</th>
                                        <th>TOPIC / VENUE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td>Monday</td><td>Period 3</td><td>10:50 - 11:35 AM</td><td>Computer-1st</td><td><span class="badge bg-primary">CIT-103</span></td><td>Electronics &amp; Computing / Room 3</td></tr>
                                    <tr><td>Tuesday</td><td>Period 4</td><td>12:00 - 12:45 PM</td><td>Computer-1st</td><td><span class="badge bg-primary">CIT-103</span></td><td>Electronics &amp; Computing / Room 3</td></tr>
                                    <tr><td>Friday</td><td>Period 3</td><td>10:50 - 11:35 AM</td><td>Computer-1st</td><td><span class="badge bg-primary">CIT-103</span></td><td>Electronics &amp; Computing / Room 3</td></tr>
                                    <tr><td>Mon - Sat</td><td>Period 2</td><td>10:05 - 10:50 AM</td><td>Computer-3rd</td><td><span class="badge bg-primary">CIT-314</span></td><td>Web Development &amp; Applications / Software Lab 1</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
