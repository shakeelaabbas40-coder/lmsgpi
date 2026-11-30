<section class="quote-section position-relative py-4 overflow-hidden border-top border-bottom" style="background-color: #f1f6fe;">
    <!-- Clean Vector Mountain Background Graphic (No text artifacts) -->
    <div class="position-absolute end-0 bottom-0 h-100 pointer-events-none d-none d-md-block opacity-15" style="width: 45%;">
        <svg viewBox="0 0 500 120" fill="none" preserveAspectRatio="none" class="w-100 h-100" xmlns="http://www.w3.org/2000/svg">
            <polygon points="0,120 70,60 140,85 220,30 310,75 390,20 460,65 500,40 500,120" fill="#2563eb"/>
            <polygon points="40,120 110,75 190,95 270,45 350,80 430,35 500,70 500,120" fill="#60a5fa"/>
        </svg>
    </div>

    <div class="container-xl position-relative z-1">
        <div class="quote-card rounded-4 p-3 p-lg-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 bg-white shadow-xs border">
            <!-- Principal Avatar & Name -->
            <div class="d-flex align-items-center gap-3 flex-shrink-0">
                <div class="rounded-circle p-1 bg-white shadow-sm border border-2 border-primary overflow-hidden flex-shrink-0" style="width: 64px; height: 64px;">
                    <img src="{{ asset('images/principal.jpg') }}?v=2" alt="Engr. Syed Shabiaull Hassan - Principal GPI Gilgit" class="w-100 h-100 object-fit-cover rounded-circle" style="object-position: center top;">
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h6 class="fw-bold text-navy mb-0">Engr. Syed Shabiaull Hassan</h6>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-0-5 small fw-semibold">Principal</span>
                    </div>
                    <small class="text-secondary">Principal &bull; Government Polytechnic Institute Gilgit</small>
                </div>
            </div>

            <!-- Quote Text -->
            <div class="d-flex align-items-start gap-2 flex-grow-1 border-start-md ps-md-4">
                <div class="quote-icon-box text-primary fs-2 lh-1 flex-shrink-0">
                    <i class="bi bi-quote"></i>
                </div>
                <blockquote class="blockquote mb-0">
                    <p class="fs-6 fst-italic text-navy fw-medium mb-0">
                        &ldquo;GPI LMS is our commitment to smart digital education—equipping the vibrant youth of Gilgit-Baltistan with technical mastery, transparent learning, and future-ready engineering skills.&rdquo;
                    </p>
                </blockquote>
            </div>

            <!-- Read More Button -->
            <div class="flex-shrink-0">
                <a href="{{ route('about') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1-5 fw-semibold d-inline-flex align-items-center">
                    Message <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</section>
