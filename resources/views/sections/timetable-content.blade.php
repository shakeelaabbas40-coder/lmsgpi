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
                                    <td><strong class="text-primary d-block">CIT-114</strong><span class="text-secondary small">Maam Tasnia</span></td>
                                    <td><strong class="text-primary d-block">ENG-112</strong><span class="text-secondary small">Sir Khurram</span></td>
                                    <td><strong class="text-primary d-block">CIT-103</strong><span class="text-secondary small">Miss Batool</span></td>
                                    <td><strong class="text-primary d-block">CH-132</strong><span class="text-secondary small">Sir Zamir</span></td>
                                    <td><strong class="text-primary d-block">PHY-132</strong><span class="text-secondary small">Miss Khanum</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">TUESDAY</td>
                                    <td><strong class="text-primary d-block">CIT-114</strong><span class="text-secondary small">Maam Tasnia</span></td>
                                    <td><strong class="text-primary d-block">PHY-132</strong><span class="text-secondary small">Miss Khanum</span></td>
                                    <td><strong class="text-primary d-block">CIT-124</strong><span class="text-secondary small">Sir Iqbal</span></td>
                                    <td><strong class="text-primary d-block">CIT-103</strong><span class="text-secondary small">Miss Batool</span></td>
                                    <td><strong class="text-primary d-block">ENG-112</strong><span class="text-secondary small">Sir Khurram</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">WEDNESDAY</td>
                                    <td><strong class="text-primary d-block">CIT-114</strong><span class="text-secondary small">Maam Tasnia</span></td>
                                    <td><strong class="text-primary d-block">ENG-112</strong><span class="text-secondary small">Sir Khurram</span></td>
                                    <td><strong class="text-primary d-block">CIT-124</strong><span class="text-secondary small">Sir Iqbal</span></td>
                                    <td><strong class="text-primary d-block">TTQ-111</strong><span class="text-secondary small">Sir Riaz</span></td>
                                    <td><strong class="text-primary d-block">MATH-123</strong><span class="text-secondary small">Mam Arifa</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">THURSDAY</td>
                                    <td><strong class="text-primary d-block">ENG-112</strong><span class="text-secondary small">Sir Khurram</span></td>
                                    <td><strong class="text-primary d-block">MATH-123</strong><span class="text-secondary small">Mam Arifa</span></td>
                                    <td><strong class="text-primary d-block">CIT-101</strong><span class="text-secondary small">Miss Khanum</span></td>
                                    <td><strong class="text-primary d-block">CH-132</strong><span class="text-secondary small">Sir Zamir</span></td>
                                    <td><strong class="text-primary d-block">GEN-111</strong><span class="text-secondary small">Sir Riaz</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">FRIDAY</td>
                                    <td><strong class="text-primary d-block">CIT-124</strong><span class="text-secondary small">Sir Iqbal</span></td>
                                    <td><strong class="text-primary d-block">PHY-132</strong><span class="text-secondary small">Miss Khanum</span></td>
                                    <td><strong class="text-primary d-block">CIT-103</strong><span class="text-secondary small">Miss Batool</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">SATURDAY</td>
                                    <td><strong class="text-primary d-block">CIT-114</strong><span class="text-secondary small">Maam Tasnia</span></td>
                                    <td><strong class="text-primary d-block">MATH-123</strong><span class="text-secondary small">Mam Arifa</span></td>
                                    <td><strong class="text-primary d-block">PHY-132</strong><span class="text-secondary small">Miss Khanum</span></td>
                                    <td><strong class="text-primary d-block">CH-132</strong><span class="text-secondary small">Sir Zamir</span></td>
                                    <td><strong class="text-primary d-block">CIT-141</strong><span class="text-secondary small">Sir Inzimam</span></td>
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
                                    <td><strong class="text-primary d-block">CIT-222</strong><span class="text-secondary small">Miss Batool</span></td>
                                    <td><strong class="text-primary d-block">CIT-222</strong><span class="text-secondary small">Miss Batool</span></td>
                                    <td><strong class="text-primary d-block">CIT-273</strong><span class="text-secondary small">Sir Hassaan</span></td>
                                    <td><strong class="text-primary d-block">CIT-203</strong><span class="text-secondary small">Sir Inzimam</span></td>
                                    <td><strong class="text-primary d-block">CIT-203</strong><span class="text-secondary small">Sir Inzimam</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">TUESDAY</td>
                                    <td><strong class="text-primary d-block">CIT-293</strong><span class="text-secondary small">Miss Batool</span></td>
                                    <td><strong class="text-primary d-block">CIT-283</strong><span class="text-secondary small">Sir Inzimam</span></td>
                                    <td><strong class="text-primary d-block">CIT-204</strong><span class="text-secondary small">Miss Chand</span></td>
                                    <td><strong class="text-primary d-block">MATH-233</strong><span class="text-secondary small">Sir Zamir</span></td>
                                    <td><strong class="text-primary d-block">TIQ-211</strong><span class="text-secondary small">Sir Riaz</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">WEDNESDAY</td>
                                    <td><strong class="text-primary d-block">CIT-222</strong><span class="text-secondary small">Miss Batool</span></td>
                                    <td><strong class="text-primary d-block">MGM-211</strong><span class="text-secondary small">Sir Qurban</span></td>
                                    <td><strong class="text-primary d-block">MATH-233</strong><span class="text-secondary small">Sir Zamir</span></td>
                                    <td><strong class="text-primary d-block">CIT-273</strong><span class="text-secondary small">Sir Hassaan</span></td>
                                    <td><strong class="text-primary d-block">GEN-201</strong><span class="text-secondary small">Miss Khanum</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">THURSDAY</td>
                                    <td><strong class="text-primary d-block">CIT-293</strong><span class="text-secondary small">Miss Batool</span></td>
                                    <td><strong class="text-primary d-block">MATH-233</strong><span class="text-secondary small">Sir Zamir</span></td>
                                    <td><strong class="text-primary d-block">CIT-283</strong><span class="text-secondary small">Sir Inzimam</span></td>
                                    <td><strong class="text-primary d-block">CIT-283</strong><span class="text-secondary small">Sir Inzimam</span></td>
                                    <td><strong class="text-primary d-block">CIT-204</strong><span class="text-secondary small">Miss Chand</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">FRIDAY</td>
                                    <td><strong class="text-primary d-block">CIT-222</strong><span class="text-secondary small">Miss Batool</span></td>
                                    <td><strong class="text-primary d-block">CIT-283</strong><span class="text-secondary small">Sir Inzimam</span></td>
                                    <td><strong class="text-primary d-block">CIT-204</strong><span class="text-secondary small">Miss Chand</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">SATURDAY</td>
                                    <td><strong class="text-primary d-block">CIT-293</strong><span class="text-secondary small">Miss Batool</span></td>
                                    <td><strong class="text-primary d-block">CIT-273</strong><span class="text-secondary small">Sir Hassaan</span></td>
                                    <td><strong class="text-primary d-block">CIT-273</strong><span class="text-secondary small">Sir Hassaan</span></td>
                                    <td><strong class="text-primary d-block">CIT-203</strong><span class="text-secondary small">Sir Inzimam</span></td>
                                    <td><strong class="text-primary d-block">CIT-204</strong><span class="text-secondary small">Miss Chand</span></td>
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
                                    <td><strong class="text-primary d-block">CIT-392</strong><span class="text-secondary small">Miss Chand</span></td>
                                    <td><strong class="text-primary d-block">CIT-392</strong><span class="text-secondary small">Miss Chand</span></td>
                                    <td><strong class="text-primary d-block">CIT-313</strong><span class="text-secondary small">Sir Inzimam</span></td>
                                    <td><strong class="text-primary d-block">CIT-312</strong><span class="text-secondary small">Sir Hassaan</span></td>
                                    <td><strong class="text-primary d-block">CIT-322</strong><span class="text-secondary small">Maam Tasnia</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">TUESDAY</td>
                                    <td><strong class="text-primary d-block">CIT-372</strong><span class="text-secondary small">Miss Chand</span></td>
                                    <td><strong class="text-primary d-block">CIT-312</strong><span class="text-secondary small">Sir Hassaan</span></td>
                                    <td><strong class="text-primary d-block">CIT-381</strong><span class="text-secondary small">Miss Batool</span></td>
                                    <td><strong class="text-primary d-block">CIT-372</strong><span class="text-secondary small">Miss Chand</span></td>
                                    <td><strong class="text-primary d-block">CIT-313</strong><span class="text-secondary small">Sir Inzimam</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">WEDNESDAY</td>
                                    <td><strong class="text-primary d-block">CIT-372</strong><span class="text-secondary small">Miss Chand</span></td>
                                    <td><strong class="text-primary d-block">CIT-343</strong><span class="text-secondary small">Sir Hadi</span></td>
                                    <td><strong class="text-primary d-block">CIT-313</strong><span class="text-secondary small">Sir Inzimam</span></td>
                                    <td><strong class="text-primary d-block">CIT-392</strong><span class="text-secondary small">Miss Chand</span></td>
                                    <td><strong class="text-primary d-block">GEN-301</strong><span class="text-secondary small">Sir Riaz</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">THURSDAY</td>
                                    <td><strong class="text-primary d-block">CIT-314</strong><span class="text-secondary small">Miss Chand</span></td>
                                    <td><strong class="text-primary d-block">CIT-314</strong><span class="text-secondary small">Miss Chand</span></td>
                                    <td><strong class="text-primary d-block">CIT-312</strong><span class="text-secondary small">Sir Hassaan</span></td>
                                    <td><strong class="text-primary d-block">CIT-343</strong><span class="text-secondary small">Sir Hadi</span></td>
                                    <td><strong class="text-primary d-block">CIT-381</strong><span class="text-secondary small">Miss Batool</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">FRIDAY</td>
                                    <td><strong class="text-primary d-block">CIT-314</strong><span class="text-secondary small">Miss Chand</span></td>
                                    <td><strong class="text-primary d-block">CIT-314</strong><span class="text-secondary small">Miss Chand</span></td>
                                    <td><strong class="text-primary d-block">CIT-343</strong><span class="text-secondary small">Sir Hadi</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">SATURDAY</td>
                                    <td><strong class="text-primary d-block">CIT-314</strong><span class="text-secondary small">Miss Chand</span></td>
                                    <td><strong class="text-primary d-block">CIT-314</strong><span class="text-secondary small">Miss Chand</span></td>
                                    <td><strong class="text-primary d-block">CIT-313</strong><span class="text-secondary small">Sir Inzimam</span></td>
                                    <td><strong class="text-primary d-block">CIT-322</strong><span class="text-secondary small">Maam Tasnia</span></td>
                                    <td><strong class="text-primary d-block">CIT-343</strong><span class="text-secondary small">Sir Hadi</span></td>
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
                                    <td><strong class="text-warning-emphasis d-block">ET-125</strong><span class="text-secondary small">Sir Hassaan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-143</strong><span class="text-secondary small">Sir Saqlain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">CH-132</strong><span class="text-secondary small">Sir Zamir</span></td>
                                    <td><strong class="text-warning-emphasis d-block">COMP-162</strong><span class="text-secondary small">Maam Tasnia</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ENG-112</strong><span class="text-secondary small">Sir Khurram</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">TUESDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ENG-112</strong><span class="text-secondary small">Sir Khurram</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-143</strong><span class="text-secondary small">Sir Saqlain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">CH-132</strong><span class="text-secondary small">Sir Zamir</span></td>
                                    <td><strong class="text-warning-emphasis d-block">MATH-123</strong><span class="text-secondary small">Mam Arifa</span></td>
                                    <td><strong class="text-warning-emphasis d-block">MATH-123</strong><span class="text-secondary small">Mam Arifa</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">WEDNESDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-125</strong><span class="text-secondary small">Sir Hassaan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">TTQ-111</strong><span class="text-secondary small">Sir Riaz</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ENG-112</strong><span class="text-secondary small">Sir Khurram</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-252</strong><span class="text-secondary small">Sir Saqlain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">CH-132</strong><span class="text-secondary small">Sir Zamir</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">THURSDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-125</strong><span class="text-secondary small">Sir Hassaan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">COMP-162</strong><span class="text-secondary small">Maam Tasnia</span></td>
                                    <td><strong class="text-warning-emphasis d-block">MATH-123</strong><span class="text-secondary small">Mam Arifa</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-153</strong><span class="text-secondary small">Sir Iqbal</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-153</strong><span class="text-secondary small">Sir Iqbal</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">FRIDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-125</strong><span class="text-secondary small">Sir Hassaan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-143</strong><span class="text-secondary small">Sir Saqlain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">TTQ-111</strong><span class="text-secondary small">Sir Riaz</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">SATURDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">GEN-111</strong><span class="text-secondary small">Sir Riaz</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-153</strong><span class="text-secondary small">Sir Iqbal</span></td>
                                    <td><strong class="text-warning-emphasis d-block">CH-132</strong><span class="text-secondary small">Sir Zamir</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-131</strong><span class="text-secondary small">Sir Saqlain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">COMP-162</strong><span class="text-secondary small">Maam Tasnia</span></td>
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
                                    <td><strong class="text-warning-emphasis d-block">MATH-233</strong><span class="text-secondary small">Mam Arifa</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-203</strong><span class="text-secondary small">Sir Adnan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-252</strong><span class="text-secondary small">Sir Saqlain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">GEN-211</strong><span class="text-secondary small">Sir Riaz</span></td>
                                    <td><strong class="text-warning-emphasis d-block">MGM-221</strong><span class="text-secondary small">Sir Qurban</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">TUESDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">MATH-233</strong><span class="text-secondary small">Mam Arifa</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-273</strong><span class="text-secondary small">Sir Iqbal</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-283</strong><span class="text-secondary small">Sir Hadi</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-273</strong><span class="text-secondary small">Sir Iqbal</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-252</strong><span class="text-secondary small">Sir Saqlain</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">WEDNESDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">MATH-233</strong><span class="text-secondary small">Mam Arifa</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-282</strong><span class="text-secondary small">Sir Hassaan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-282</strong><span class="text-secondary small">Sir Hassaan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-283</strong><span class="text-secondary small">Sir Hadi</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-273</strong><span class="text-secondary small">Sir Iqbal</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">THURSDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">MATH-233</strong><span class="text-secondary small">Mam Arifa</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-253</strong><span class="text-secondary small">Sir Adnan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-283</strong><span class="text-secondary small">Sir Hadi</span></td>
                                    <td><strong class="text-warning-emphasis d-block">PHY-222</strong><span class="text-secondary small">Miss Khanum</span></td>
                                    <td><strong class="text-warning-emphasis d-block">PHY-222</strong><span class="text-secondary small">Miss Khanum</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">FRIDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-261</strong><span class="text-secondary small">Maam Tasnia</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-203</strong><span class="text-secondary small">Sir Adnan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-253</strong><span class="text-secondary small">Sir Adnan</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">SATURDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-282</strong><span class="text-secondary small">Sir Hassaan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-283</strong><span class="text-secondary small">Sir Hadi</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-253</strong><span class="text-secondary small">Sir Adnan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">PHY-222</strong><span class="text-secondary small">Miss Khanum</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-273</strong><span class="text-secondary small">Sir Iqbal</span></td>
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
                                    <td><strong class="text-warning-emphasis d-block">ET-326</strong><span class="text-secondary small">Sir Adnan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-303</strong><span class="text-secondary small">Sir Hadi</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-303</strong><span class="text-secondary small">Sir Hadi</span></td>
                                    <td><strong class="text-warning-emphasis d-block">MGM-311</strong><span class="text-secondary small">Sir Qurban</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-332</strong><span class="text-secondary small">Sir Adnan</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">TUESDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-332</strong><span class="text-secondary small">Sir Adnan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-332</strong><span class="text-secondary small">Sir Adnan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-363</strong><span class="text-secondary small">Sir Saqlain</span></td>
                                    <td><strong class="text-warning-emphasis d-block">MGM-321</strong><span class="text-secondary small">Sir Qurban</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-373</strong><span class="text-secondary small">Sir Hadi</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">WEDNESDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-326</strong><span class="text-secondary small">Sir Adnan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-345</strong><span class="text-secondary small">Sir Iqbal</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-303</strong><span class="text-secondary small">Sir Hadi</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-345</strong><span class="text-secondary small">Sir Iqbal</span></td>
                                    <td><strong class="text-warning-emphasis d-block">MGM-311</strong><span class="text-secondary small">Sir Qurban</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">THURSDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-326</strong><span class="text-secondary small">Sir Adnan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-373</strong><span class="text-secondary small">Sir Hadi</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-345</strong><span class="text-secondary small">Sir Iqbal</span></td>
                                    <td><strong class="text-warning-emphasis d-block">LIBRARY</strong><span class="text-secondary small">Sir Manzar</span></td>
                                    <td><strong class="text-warning-emphasis d-block">MGM-321</strong><span class="text-secondary small">Sir Qurban</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">FRIDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-326</strong><span class="text-secondary small">Sir Adnan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-345</strong><span class="text-secondary small">Sir Iqbal</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-363</strong><span class="text-secondary small">Sir Saqlain</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">SATURDAY</td>
                                    <td><strong class="text-warning-emphasis d-block">ET-326</strong><span class="text-secondary small">Sir Adnan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-326</strong><span class="text-secondary small">Sir Adnan</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-373</strong><span class="text-secondary small">Sir Hadi</span></td>
                                    <td><strong class="text-warning-emphasis d-block">ET-345</strong><span class="text-secondary small">Sir Iqbal</span></td>
                                    <td><strong class="text-warning-emphasis d-block">GEN-311</strong><span class="text-secondary small">Sir Riaz</span></td>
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
                                    <td><strong class="text-success d-block">CIVIL-124</strong><span class="text-secondary small">Sir Mujahid</span></td>
                                    <td><strong class="text-success d-block">MATH-113</strong><span class="text-secondary small">Mam Arifa</span></td>
                                    <td><strong class="text-success d-block">CIVIL-153</strong><span class="text-secondary small">Sir Khawaja</span></td>
                                    <td><strong class="text-success d-block">CIVIL-103</strong><span class="text-secondary small">Sir Jamil</span></td>
                                    <td><strong class="text-success d-block">CIVIL-103</strong><span class="text-secondary small">Sir Jamil</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">TUESDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-124</strong><span class="text-secondary small">Sir Mujahid</span></td>
                                    <td><strong class="text-success d-block">ENG-112</strong><span class="text-secondary small">Sir Khurram</span></td>
                                    <td><strong class="text-success d-block">CIVIL-153</strong><span class="text-secondary small">Sir Khawaja</span></td>
                                    <td><strong class="text-success d-block">CIVIL-103</strong><span class="text-secondary small">Sir Jamil</span></td>
                                    <td><strong class="text-success d-block">PHY-122</strong><span class="text-secondary small">Miss Khanum</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">WEDNESDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-124</strong><span class="text-secondary small">Sir Mujahid</span></td>
                                    <td><strong class="text-success d-block">CIVIL-124</strong><span class="text-secondary small">Sir Mujahid</span></td>
                                    <td><strong class="text-success d-block">CIVIL-103</strong><span class="text-secondary small">Sir Jamil</span></td>
                                    <td><strong class="text-success d-block">ENG-112</strong><span class="text-secondary small">Sir Khurram</span></td>
                                    <td><strong class="text-success d-block">COMP-121</strong><span class="text-secondary small">Miss Batool</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">THURSDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-153</strong><span class="text-secondary small">Sir Khawaja</span></td>
                                    <td><strong class="text-success d-block">TTQ-111 / CIVIC-111</strong><span class="text-secondary small">Sir Riaz</span></td>
                                    <td><strong class="text-success d-block">CIVIL-153</strong><span class="text-secondary small">Sir Khawaja</span></td>
                                    <td><strong class="text-success d-block">ENG-112</strong><span class="text-secondary small">Sir Khurram</span></td>
                                    <td><strong class="text-success d-block">SHOP-131</strong><span class="text-secondary small">Sir Jamil</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">FRIDAY</td>
                                    <td><strong class="text-success d-block">CH-112</strong><span class="text-secondary small">Sir Zamir</span></td>
                                    <td><strong class="text-success d-block">MATH-113</strong><span class="text-secondary small">Mam Arifa</span></td>
                                    <td><strong class="text-success d-block">MATH-113</strong><span class="text-secondary small">Mam Arifa</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">SATURDAY</td>
                                    <td><strong class="text-success d-block">CH-112</strong><span class="text-secondary small">Sir Zamir</span></td>
                                    <td><strong class="text-success d-block">PHY-122</strong><span class="text-secondary small">Miss Khanum</span></td>
                                    <td><strong class="text-success d-block">SHOP-131</strong><span class="text-secondary small">Sir Jamil</span></td>
                                    <td><strong class="text-success d-block">GEN-111</strong><span class="text-secondary small">Sir Riaz</span></td>
                                    <td><strong class="text-success d-block">PHY-122</strong><span class="text-secondary small">Miss Khanum</span></td>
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
                                    <td><strong class="text-success d-block">CIVIL-PHT-203</strong><span class="text-secondary small">Sir Jamil</span></td>
                                    <td><strong class="text-success d-block">CIVIL-PHT-203</strong><span class="text-secondary small">Sir Jamil</span></td>
                                    <td><strong class="text-success d-block">MATH-212</strong><span class="text-secondary small">Mam Arifa</span></td>
                                    <td><strong class="text-success d-block">CIVIL-283</strong><span class="text-secondary small">Sir Khawaja</span></td>
                                    <td><strong class="text-success d-block">CIVIL-204</strong><span class="text-secondary small">Sir Mujahid</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">TUESDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-292</strong><span class="text-secondary small">Sir Jamil</span></td>
                                    <td><strong class="text-success d-block">MATH-212</strong><span class="text-secondary small">Mam Arifa</span></td>
                                    <td><strong class="text-success d-block">TTQ-211 / CIVIC-211</strong><span class="text-secondary small">Sir Riaz</span></td>
                                    <td><strong class="text-success d-block">GEN-221</strong><span class="text-secondary small">Sir Khurram</span></td>
                                    <td><strong class="text-success d-block">CIVIL-204</strong><span class="text-secondary small">Sir Mujahid</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">WEDNESDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-273</strong><span class="text-secondary small">Sir Jamil</span></td>
                                    <td><strong class="text-success d-block">MATH-212</strong><span class="text-secondary small">Mam Arifa</span></td>
                                    <td><strong class="text-success d-block">CIVIL-283</strong><span class="text-secondary small">Sir Khawaja</span></td>
                                    <td><strong class="text-success d-block">CIVIL-204</strong><span class="text-secondary small">Sir Mujahid</span></td>
                                    <td><strong class="text-success d-block">CIVIL-204</strong><span class="text-secondary small">Sir Mujahid</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">THURSDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-PHT-203</strong><span class="text-secondary small">Sir Jamil</span></td>
                                    <td><strong class="text-success d-block">CIVIL-EM-263</strong><span class="text-secondary small">Sir Tahir</span></td>
                                    <td><strong class="text-success d-block">CIVIL-EM-263</strong><span class="text-secondary small">Sir Tahir</span></td>
                                    <td><strong class="text-success d-block">GEN-201</strong><span class="text-secondary small">Sir Riaz</span></td>
                                    <td><strong class="text-success d-block">CIVIL-283</strong><span class="text-secondary small">Sir Khawaja</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">FRIDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-273</strong><span class="text-secondary small">Sir Jamil</span></td>
                                    <td><strong class="text-success d-block">CIVIL-EM-263</strong><span class="text-secondary small">Sir Tahir</span></td>
                                    <td><strong class="text-success d-block">CIVIL-283</strong><span class="text-secondary small">Sir Khawaja</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">SATURDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-273</strong><span class="text-secondary small">Sir Jamil</span></td>
                                    <td><strong class="text-success d-block">CIVIL-EM-263</strong><span class="text-secondary small">Sir Tahir</span></td>
                                    <td><strong class="text-success d-block">CIVIL-EM-263</strong><span class="text-secondary small">Sir Tahir</span></td>
                                    <td><strong class="text-success d-block">CIVIL-212</strong><span class="text-secondary small">Sir Manzar</span></td>
                                    <td><strong class="text-success d-block">CIVIL-292</strong><span class="text-secondary small">Sir Jamil</span></td>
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
                                    <td><strong class="text-success d-block">CIVIL-374</strong><span class="text-secondary small">Sir Tahir</span></td>
                                    <td><strong class="text-success d-block">CIVIL-374</strong><span class="text-secondary small">Sir Tahir</span></td>
                                    <td><strong class="text-success d-block">MGM-341</strong><span class="text-secondary small">Sir Qurban</span></td>
                                    <td><strong class="text-success d-block">CIVIL-324</strong><span class="text-secondary small">Sir Manzar</span></td>
                                    <td><strong class="text-success d-block">CIVIL-393</strong><span class="text-secondary small">Sir Manzar</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">TUESDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-313</strong><span class="text-secondary small">Sir Tahir</span></td>
                                    <td><strong class="text-success d-block">CIVIL-313</strong><span class="text-secondary small">Sir Tahir</span></td>
                                    <td><strong class="text-success d-block">CIVIL-324</strong><span class="text-secondary small">Sir Manzar</span></td>
                                    <td><strong class="text-success d-block">GEN-301</strong><span class="text-secondary small">Sir Riaz</span></td>
                                    <td><strong class="text-success d-block">CIVIL-304</strong><span class="text-secondary small">Sir Khawaja</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">WEDNESDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-374</strong><span class="text-secondary small">Sir Tahir</span></td>
                                    <td><strong class="text-success d-block">CIVIL-374</strong><span class="text-secondary small">Sir Tahir</span></td>
                                    <td><strong class="text-success d-block">CIVIL-333</strong><span class="text-secondary small">Sir Mujahid</span></td>
                                    <td><strong class="text-success d-block">CIVIL-393</strong><span class="text-secondary small">Sir Manzar</span></td>
                                    <td><strong class="text-success d-block">CIVIL-304</strong><span class="text-secondary small">Sir Khawaja</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">THURSDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-374</strong><span class="text-secondary small">Sir Tahir</span></td>
                                    <td><strong class="text-success d-block">CIVIL-333</strong><span class="text-secondary small">Sir Mujahid</span></td>
                                    <td><strong class="text-success d-block">CIVIL-333</strong><span class="text-secondary small">Sir Mujahid</span></td>
                                    <td><strong class="text-success d-block">CIVIL-304</strong><span class="text-secondary small">Sir Khawaja</span></td>
                                    <td><strong class="text-success d-block">CIVIL-393</strong><span class="text-secondary small">Sir Manzar</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">FRIDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-313</strong><span class="text-secondary small">Sir Tahir</span></td>
                                    <td><strong class="text-success d-block">CIVIL-304</strong><span class="text-secondary small">Sir Khawaja</span></td>
                                    <td><strong class="text-success d-block">CIVIL-393</strong><span class="text-secondary small">Sir Manzar</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                    <td class="bg-light-subtle"><span class="badge bg-secondary-subtle text-secondary px-3 py-1">HALF DAY</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-navy bg-light">SATURDAY</td>
                                    <td><strong class="text-success d-block">CIVIL-313</strong><span class="text-secondary small">Sir Tahir</span></td>
                                    <td><strong class="text-success d-block">CIVIL-324</strong><span class="text-secondary small">Sir Manzar</span></td>
                                    <td><strong class="text-success d-block">CIVIL-324</strong><span class="text-secondary small">Sir Manzar</span></td>
                                    <td><strong class="text-success d-block">CIVIL-333</strong><span class="text-secondary small">Sir Mujahid</span></td>
                                    <td><strong class="text-success d-block">CIVIL-324</strong><span class="text-secondary small">Sir Manzar</span></td>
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

</div>
