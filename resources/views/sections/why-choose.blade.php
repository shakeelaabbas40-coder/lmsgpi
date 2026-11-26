<section id="about" class="py-5 bg-white position-relative overflow-hidden">
    <div class="container-xl py-3">
        <div class="row align-items-center g-4 g-lg-5">
            <!-- Left Column: Books with Graduation Cap & Mug -->
            <div class="col-lg-4 text-center">
                <div class="why-choose-img-wrapper position-relative mx-auto rounded-4 overflow-hidden shadow-xs border bg-light p-2">
                    <img src="{{ asset('images/books-cap.png') }}" alt="Academic Excellence at GPI" class="img-fluid rounded-3 w-100 object-fit-contain">
                </div>
            </div>

            <!-- Middle Column: Why Choose Description & List -->
            <div class="col-lg-5">
                <h3 class="fw-bold text-navy mb-4 section-subheading">Why Choose GPI LMS?</h3>
                
                <ul class="list-unstyled mb-4 d-flex flex-col gap-3">
                    <li class="d-flex align-items-center gap-3">
                        <i class="bi bi-check-circle-fill text-primary fs-5 flex-shrink-0"></i>
                        <span class="text-secondary fw-medium">Centralized platform for students and teachers</span>
                    </li>
                    <li class="d-flex align-items-center gap-3">
                        <i class="bi bi-check-circle-fill text-primary fs-5 flex-shrink-0"></i>
                        <span class="text-secondary fw-medium">Easy access to academic information</span>
                    </li>
                    <li class="d-flex align-items-center gap-3">
                        <i class="bi bi-check-circle-fill text-primary fs-5 flex-shrink-0"></i>
                        <span class="text-secondary fw-medium">Timely updates and notifications</span>
                    </li>
                    <li class="d-flex align-items-center gap-3">
                        <i class="bi bi-check-circle-fill text-primary fs-5 flex-shrink-0"></i>
                        <span class="text-secondary fw-medium">Better communication and learning management</span>
                    </li>
                </ul>

                <a href="{{ route('about') }}" class="btn btn-primary rounded-pill px-4 py-2-5 fw-semibold d-inline-flex align-items-center shadow-sm">
                    Learn More About Institute <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>

            <!-- Right Column: Stats (Departments, Students, Faculty) -->
            <div class="col-lg-3 border-start-lg ps-lg-4">
                <div class="stats-wrapper d-flex flex-column gap-4 py-2">
                    <!-- Stat 1: Departments -->
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon-box text-primary fs-1 flex-shrink-0">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold text-navy mb-0 lh-1">3+</h3>
                            <span class="text-secondary small fw-medium">Departments</span>
                        </div>
                    </div>

                    <!-- Stat 2: Students -->
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon-box text-primary fs-1 flex-shrink-0">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold text-navy mb-0 lh-1">1000+</h3>
                            <span class="text-secondary small fw-medium">Students</span>
                        </div>
                    </div>

                    <!-- Stat 3: Faculty Members -->
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon-box text-primary fs-1 flex-shrink-0">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold text-navy mb-0 lh-1">100+</h3>
                            <span class="text-secondary small fw-medium">Faculty Members</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

