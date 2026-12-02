<section class="hero-section position-relative overflow-hidden">
    <!-- Hero Main Canvas with Panorama Background (Original GPI Campus & Gilgit Mountains) -->
    <div class="hero-banner-wrap position-relative">
        <div class="container-xl position-relative z-2 py-5 py-lg-5">
            <div class="row align-items-center" style="min-height: 480px;">
                <!-- Left Content Area -->
                <div class="col-lg-7 col-xl-6 py-4 py-lg-5">
                    <!-- Top Tagline -->
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="hero-tagline-dash"></span>
                        <span class="hero-tagline-text text-secondary fw-semibold">Learn &bull; Grow &bull; Excel</span>
                    </div>

                    <!-- Main Heading -->
                    <h1 class="hero-main-title fw-bolder text-navy mb-2 lh-sm">
                        Welcome to<br>
                        <span class="text-primary">GPI LMS</span>
                    </h1>

                    <!-- Institute Subtitle -->
                    <h5 class="fw-bold text-dark mb-3">
                        Government Polytechnic Institute, Gilgit
                    </h5>

                    <!-- Description -->
                    <p class="lead text-secondary mb-4 hero-description">
                        Your Smart Learning Platform for Academic Excellence and a Brighter Future.
                    </p>

                    <!-- Action Buttons -->
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/home') }}" class="btn btn-primary btn-lg rounded-pill px-4 py-2-5 fw-semibold d-inline-flex align-items-center shadow-sm">
                                    <i class="bi bi-speedometer2 me-2"></i> Go to Dashboard <i class="bi bi-arrow-right ms-2"></i>
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary btn-lg rounded-pill px-4 py-2-5 fw-semibold d-inline-flex align-items-center shadow-sm">
                                    <i class="bi bi-mortarboard-fill me-2"></i> Get Started <i class="bi bi-arrow-right ms-2"></i>
                                </a>
                            @endauth
                        @endif

                        <!-- Watch / Upload Video Button -->
                        <button type="button" class="btn btn-outline-primary bg-white btn-lg rounded-pill px-4 py-2-5 fw-bold shadow-sm d-inline-flex align-items-center" style="color: #0d6efd;" data-bs-toggle="modal" data-bs-target="#videoModal">
                            <i class="bi bi-play-circle-fill fs-5 text-primary me-2"></i> Watch Video
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wave Shape Transition to Bottom Bar -->
        <div class="hero-wave-bottom position-relative w-100 overflow-hidden leading-none z-1">
            <svg viewBox="0 0 1440 90" fill="none" preserveAspectRatio="none" class="w-100" style="height: 60px; display: block;">
                <path d="M0,45 C280,95 450,15 720,50 C990,85 1180,25 1440,60 L1440,90 L0,90 Z" fill="#ffffff"></path>
            </svg>
        </div>
    </div>

    <!-- Bottom Highlights / 4 Features Bar (Directly matching the image) -->
    <div class="hero-features-bar bg-white position-relative pb-4 pt-1 z-2">
        <div class="container-xl position-relative">
            <!-- Decorative Mountain Icon on Left -->
            <div class="position-absolute start-0 bottom-0 pointer-events-none opacity-20 d-none d-xl-block" style="transform: translate(-30px, 10px);">
                <i class="bi bi-triangle-half fs-1 text-primary"></i>
            </div>

            <!-- 4 Cards Grid -->
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 align-items-stretch">
                <!-- Card 1: Quality Education -->
                <div class="col">
                    <div class="hero-feature-card card h-100 border rounded-4 p-3 shadow-xs bg-white transition-hover d-flex flex-row align-items-center gap-3">
                        <div class="feature-card-icon text-primary flex-shrink-0 fs-2 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-bank2"></i>
                        </div>
                        <div class="feature-card-text">
                            <h6 class="fw-bold text-navy mb-0 lh-sm">Quality Education</h6>
                            <small class="text-secondary">for a Better Tomorrow</small>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Smart Learning -->
                <div class="col">
                    <div class="hero-feature-card card h-100 border rounded-4 p-3 shadow-xs bg-white transition-hover d-flex flex-row align-items-center gap-3">
                        <div class="feature-card-icon text-primary flex-shrink-0 fs-2 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-laptop"></i>
                        </div>
                        <div class="feature-card-text">
                            <h6 class="fw-bold text-navy mb-0 lh-sm">Smart Learning</h6>
                            <small class="text-secondary">Anytime, Anywhere</small>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Supportive Community -->
                <div class="col">
                    <div class="hero-feature-card card h-100 border rounded-4 p-3 shadow-xs bg-white transition-hover d-flex flex-row align-items-center gap-3">
                        <div class="feature-card-icon text-primary flex-shrink-0 fs-2 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div class="feature-card-text">
                            <h6 class="fw-bold text-navy mb-0 lh-sm">Supportive Community</h6>
                            <small class="text-secondary">Together We Grow</small>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Academic Excellence -->
                <div class="col">
                    <div class="hero-feature-card card h-100 border rounded-4 p-3 shadow-xs bg-white transition-hover d-flex flex-row align-items-center gap-3">
                        <div class="feature-card-icon text-primary flex-shrink-0 fs-2 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                        <div class="feature-card-text">
                            <h6 class="fw-bold text-navy mb-0 lh-sm">Academic Excellence</h6>
                            <small class="text-secondary">Our Commitment</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Decorative Dots on Right -->
            <div class="position-absolute end-0 bottom-0 pointer-events-none opacity-25 d-none d-xl-block" style="transform: translate(25px, 15px);">
                <div class="d-flex flex-column gap-1 text-primary small">
                    <span>&bull; &bull; &bull; &bull;</span>
                    <span>&bull; &bull; &bull; &bull;</span>
                    <span>&bull; &bull; &bull; &bull;</span>
                </div>
            </div>
        </div>
    </div>
</section>
