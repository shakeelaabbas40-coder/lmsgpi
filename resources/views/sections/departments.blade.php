<section id="departments" class="py-5 bg-white position-relative">
    <div class="container-xl py-3">
        <!-- Section Header with Lines -->
        <div class="text-center mb-5">
            <div class="d-flex align-items-center justify-content-center gap-3 mb-2">
                <span class="section-divider-line d-none d-sm-block"></span>
                <h2 class="fw-bold text-navy section-title mb-0">Our Departments</h2>
                <span class="section-divider-line d-none d-sm-block"></span>
            </div>
            <p class="text-secondary fs-6 mb-0">Explore our <strong class="text-dark">3-Year Diploma Programs (DAE)</strong></p>
        </div>

        <!-- 3 Department Cards -->
        <div class="row g-4 justify-content-center">
            <!-- Card 1: CIT -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 department-card border rounded-4 p-4 position-relative shadow-xs transition-hover">
                    <div class="d-flex align-items-start gap-3">
                        <div class="dept-icon-box bg-primary-subtle text-primary rounded-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 58px; height: 58px;">
                            <i class="bi bi-laptop fs-3"></i>
                        </div>
                        <div class="dept-content flex-grow-1 pe-4">
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-2-5 py-1 small fw-semibold mb-2">3-Year DAE</span>
                            <h5 class="fw-bold text-navy dept-title mb-2">
                                <a href="{{ route('department.cit') }}" class="text-decoration-none text-navy hover-primary">Computer Information Technology (CIT)</a>
                            </h5>
                            <p class="text-secondary small mb-3">Build your skills in software engineering, database management, and modern IT systems.</p>
                        </div>
                    </div>
                    <div class="dept-arrow-btn position-absolute bottom-0 end-0 m-3">
                        <a href="{{ route('department.cit') }}" class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center p-0 shadow-sm" style="width: 36px; height: 36px;" title="View CIT Department Details">
                            <i class="bi bi-arrow-right fs-6"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card 2: Electrical Technology (Computer removed!) -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 department-card border rounded-4 p-4 position-relative shadow-xs transition-hover">
                    <div class="d-flex align-items-start gap-3">
                        <div class="dept-icon-box bg-primary-subtle text-primary rounded-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 58px; height: 58px;">
                            <i class="bi bi-lightning-charge-fill fs-3"></i>
                        </div>
                        <div class="dept-content flex-grow-1 pe-4">
                            <span class="badge bg-warning-subtle text-dark rounded-pill px-2-5 py-1 small fw-semibold mb-2">3-Year DAE</span>
                            <h5 class="fw-bold text-navy dept-title mb-2">Electrical Technology</h5>
                            <p class="text-secondary small mb-3">Power generation, circuit electronics, industrial automation, and power transmission engineering.</p>
                        </div>
                    </div>
                    <div class="dept-arrow-btn position-absolute bottom-0 end-0 m-3">
                        <a href="{{ route('login') }}" class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center p-0 shadow-sm" style="width: 36px; height: 36px;" title="View Electrical Details">
                            <i class="bi bi-arrow-right fs-6"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card 3: Civil Technology (Computer removed!) -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 department-card border rounded-4 p-4 position-relative shadow-xs transition-hover">
                    <div class="d-flex align-items-start gap-3">
                        <div class="dept-icon-box bg-primary-subtle text-primary rounded-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 58px; height: 58px;">
                            <i class="bi bi-buildings-fill fs-3"></i>
                        </div>
                        <div class="dept-content flex-grow-1 pe-4">
                            <span class="badge bg-success-subtle text-success rounded-pill px-2-5 py-1 small fw-semibold mb-2">3-Year DAE</span>
                            <h5 class="fw-bold text-navy dept-title mb-2">Civil Technology</h5>
                            <p class="text-secondary small mb-3">Structural design, survey engineering, highway construction, and geotechnical mechanics.</p>
                        </div>
                    </div>
                    <div class="dept-arrow-btn position-absolute bottom-0 end-0 m-3">
                        <a href="{{ route('login') }}" class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center p-0 shadow-sm" style="width: 36px; height: 36px;" title="View Civil Details">
                            <i class="bi bi-arrow-right fs-6"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
