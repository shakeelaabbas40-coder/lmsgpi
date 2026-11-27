<!-- ========================================================
     Section 5: Footer Design - Dark Navy Blue (#0b1a30)
     4 Distinct Sections: GPI LMS, Quick Links, Useful Links, Follow Us
     ======================================================== -->
<footer id="contact" class="gpi-footer text-white position-relative pt-5 pb-4 overflow-hidden" style="background-color: #0b1a30;">
    <!-- Subtle Gilgit Mountain Artwork Silhouette at Bottom of Footer -->
    <div class="footer-mountains-bg position-absolute bottom-0 start-0 end-0 pointer-events-none overflow-hidden" style="height: 140px; z-index: 0; opacity: 0.15;">
        <svg viewBox="0 0 1440 180" fill="none" preserveAspectRatio="none" class="w-100 h-100" xmlns="http://www.w3.org/2000/svg">
            <!-- Background Mountain Ridge -->
            <polygon points="0,180 90,110 200,145 320,85 450,135 580,75 700,125 820,65 950,115 1080,55 1220,125 1350,80 1440,135 1440,180" fill="#3b82f6"/>
            <!-- Foreground Mountain Ridge -->
            <polygon points="0,180 130,135 250,160 380,105 510,150 640,100 770,145 900,90 1030,140 1160,85 1290,135 1400,105 1440,130 1440,180" fill="#60a5fa"/>
        </svg>
    </div>

    <div class="container-xl position-relative mb-4" style="z-index: 1;">
        <div class="row g-4 g-lg-5 justify-content-between">
            
            <!-- Section 1: GPI LMS -->
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center mb-3">
                    <img src="{{ asset('images/logo.png') }}" alt="GPI College Logo" class="rounded-circle bg-white p-1 shadow-sm me-3" width="56" height="56">
                    <div>
                        <h4 class="fw-bold mb-0 text-white lh-1">GPI LMS</h4>
                        <small class="text-white-50 mt-1 d-block fw-medium">Government Polytechnic Institute, Gilgit</small>
                    </div>
                </div>
                <div class="p-3 rounded-3 bg-white bg-opacity-5 border border-white border-opacity-10 mt-3">
                    <p class="fst-italic text-white fw-semibold mb-0" style="color: #93c5fd !important; font-size: 1.05rem;">
                        <i class="bi bi-quote me-1"></i> Learn Today... Lead Tomorrow...
                    </p>
                </div>
                <p class="text-white-50 small mt-3 leading-relaxed mb-0">
                    Empowering technical education in Gilgit-Baltistan through modern digital infrastructure, state-of-the-art labs, and accredited 3-year DAE programs.
                </p>
            </div>

            <!-- Section 2: Quick Links -->
            <div class="col-lg-2 col-md-3 col-6">
                <h5 class="fw-bold text-white mb-3 footer-col-title pb-2 border-bottom border-primary border-2 d-inline-block">Quick Links</h5>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0 footer-links">
                    <li>
                        <a href="{{ url('/') }}" class="text-white-50 text-decoration-none d-inline-flex align-items-center transition-link">
                            <i class="bi bi-chevron-right text-primary me-2 small"></i> Home
                        </a>
                    </li>
                    <li>
                        <a href="#departments" class="text-white-50 text-decoration-none d-inline-flex align-items-center transition-link">
                            <i class="bi bi-chevron-right text-primary me-2 small"></i> Courses
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-white-50 text-decoration-none d-inline-flex align-items-center transition-link" data-bs-toggle="modal" data-bs-target="#noticesModal">
                            <i class="bi bi-chevron-right text-primary me-2 small"></i> Notices
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Section 3: Useful Links -->
            <div class="col-lg-2 col-md-3 col-6">
                <h5 class="fw-bold text-white mb-3 footer-col-title pb-2 border-bottom border-primary border-2 d-inline-block">Useful Links</h5>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0 footer-links">
                    <li>
                        <a href="{{ route('about') }}" class="text-white-50 text-decoration-none d-inline-flex align-items-center transition-link">
                            <i class="bi bi-chevron-right text-primary me-2 small"></i> About Us
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('faculty') }}" class="text-white-50 text-decoration-none d-inline-flex align-items-center transition-link">
                            <i class="bi bi-chevron-right text-primary me-2 small"></i> Faculty Profiles
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-white-50 text-decoration-none d-inline-flex align-items-center transition-link" data-bs-toggle="modal" data-bs-target="#supportModal">
                            <i class="bi bi-chevron-right text-primary me-2 small"></i> Contact
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-white-50 text-decoration-none d-inline-flex align-items-center transition-link" data-bs-toggle="modal" data-bs-target="#faqsModal">
                            <i class="bi bi-chevron-right text-primary me-2 small"></i> FAQs
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Section 4: Follow Us -->
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold text-white mb-3 footer-col-title pb-2 border-bottom border-primary border-2 d-inline-block">Follow Us</h5>
                <p class="text-white-50 small mb-3">Connect with our official institute handles for live updates and student activities:</p>
                
                <div class="d-flex flex-column gap-2">
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-sm text-start rounded-pill px-3 py-2 text-white border-white border-opacity-25 d-inline-flex align-items-center gap-2 bg-white bg-opacity-5 transition-hover">
                        <i class="bi bi-facebook fs-6 text-primary"></i>
                        <span class="small fw-semibold">Facebook</span>
                    </a>
                    <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-sm text-start rounded-pill px-3 py-2 text-white border-white border-opacity-25 d-inline-flex align-items-center gap-2 bg-white bg-opacity-5 transition-hover">
                        <i class="bi bi-youtube fs-6 text-danger"></i>
                        <span class="small fw-semibold">YouTube</span>
                    </a>
                    <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-sm text-start rounded-pill px-3 py-2 text-white border-white border-opacity-25 d-inline-flex align-items-center gap-2 bg-white bg-opacity-5 transition-hover">
                        <i class="bi bi-linkedin fs-6 text-info"></i>
                        <span class="small fw-semibold">LinkedIn</span>
                    </a>
                </div>
            </div>

        </div>
    </div>

    <!-- Copyright Divider & Line -->
    <div class="border-top border-white border-opacity-10 pt-3 mt-3 position-relative" style="z-index: 1;">
        <div class="container-xl d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-center text-md-start">
            <p class="text-white-50 small mb-0">
                &copy; 2026 Government Polytechnic Institute, Gilgit. All Rights Reserved.
            </p>
            <div class="text-white-50 small d-flex align-items-center gap-3">
                <span>Affiliated with SBTE &bull; BTE KP</span>
                <span>&bull;</span>
                <a href="#services" class="text-white-50 text-decoration-none">Back to Top <i class="bi bi-arrow-up-short"></i></a>
            </div>
        </div>
    </div>
</footer>
