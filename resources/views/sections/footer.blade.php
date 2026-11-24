<footer id="contact" class="gpi-footer text-white position-relative pt-5 pb-3 overflow-hidden" style="background-color: #0b1a30;">
    <!-- Clean Vector Mountain Silhouette at Bottom of Footer (No ghost text or image artifacts) -->
    <div class="footer-mountains-bg position-absolute bottom-0 start-0 end-0 pointer-events-none overflow-hidden" style="height: 120px; z-index: 0; opacity: 0.18;">
        <svg viewBox="0 0 1440 180" fill="none" preserveAspectRatio="none" class="w-100 h-100" xmlns="http://www.w3.org/2000/svg">
            <!-- Background Mountain Ridge -->
            <polygon points="0,180 90,110 200,145 320,85 450,135 580,75 700,125 820,65 950,115 1080,55 1220,125 1350,80 1440,135 1440,180" fill="#3b82f6"/>
            <!-- Foreground Mountain Ridge -->
            <polygon points="0,180 130,135 250,160 380,105 510,150 640,100 770,145 900,90 1030,140 1160,85 1290,135 1400,105 1440,130 1440,180" fill="#60a5fa"/>
        </svg>
    </div>

    <div class="container-xl position-relative mb-4" style="z-index: 1;">
        <div class="row g-4 g-lg-5">
            <!-- Column 1: Brand & Slogan -->
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center mb-3">
                    <img src="{{ asset('images/logo.png') }}" alt="GPI Emblem" class="rounded-circle bg-white p-1 shadow-sm me-3" width="54" height="54">
                    <div>
                        <h4 class="fw-bold mb-0 text-white lh-1">GPI LMS</h4>
                        <small class="text-white-50 mt-1 d-block">Government Polytechnic Institute, Gilgit</small>
                    </div>
                </div>
                <p class="fst-italic text-white-50 mt-3 ps-2 border-start border-primary border-3">
                    Education for a Brighter Future
                </p>
                <div class="mt-3 text-white-50 small leading-relaxed">
                    Empowering technical education in Gilgit-Baltistan through modern digital infrastructure and skilled learning.
                </div>
            </div>

            <!-- Column 2: Quick Links -->
            <div class="col-lg-2 col-md-6 col-6">
                <h5 class="fw-bold text-white mb-3 footer-col-title">Quick Links</h5>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0 footer-links">
                    <li>
                        <a href="{{ url('/') }}" class="text-white-50 text-decoration-none d-inline-flex align-items-center">
                            <i class="bi bi-house-door-fill text-primary me-2"></i> Home
                        </a>
                    </li>
                    <li>
                        <a href="#about" class="text-white-50 text-decoration-none d-inline-flex align-items-center">
                            <i class="bi bi-journal-text text-primary me-2"></i> About GPI
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('department.cit') }}" class="text-white-50 text-decoration-none d-inline-flex align-items-center">
                            <i class="bi bi-laptop text-primary me-2"></i> CIT Department
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('department.electrical') }}" class="text-white-50 text-decoration-none d-inline-flex align-items-center">
                            <i class="bi bi-lightning-charge text-warning me-2"></i> Electrical Dept
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('department.civil') }}" class="text-white-50 text-decoration-none d-inline-flex align-items-center">
                            <i class="bi bi-buildings text-success me-2"></i> Civil Dept
                        </a>
                    </li>
                    <li>
                        <a href="#contact" class="text-white-50 text-decoration-none d-inline-flex align-items-center">
                            <i class="bi bi-envelope-fill text-primary me-2"></i> Contact
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Column 3: Contact Us -->
            <div class="col-lg-3 col-md-6 col-6">
                <h5 class="fw-bold text-white mb-3 footer-col-title">Contact Us</h5>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-3 footer-links">
                    <li class="d-flex align-items-center text-white-50">
                        <i class="bi bi-telephone-fill text-primary me-2"></i> 05811-922317
                    </li>
                    <li class="d-flex align-items-center text-white-50">
                        <i class="bi bi-envelope-fill text-primary me-2"></i> info@gpi.edu.pk
                    </li>
                    <li class="d-flex align-items-start text-white-50">
                        <i class="bi bi-geo-alt-fill text-primary me-2 mt-1"></i> GPI Campus, Gilgit
                    </li>
                </ul>

                <!-- Social Media Icons -->
                <div class="d-flex align-items-center gap-2 mt-3">
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="social-btn d-flex align-items-center justify-content-center rounded-circle text-white bg-white bg-opacity-10 text-decoration-none" style="width: 36px; height: 36px;" title="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" class="social-btn d-flex align-items-center justify-content-center rounded-circle text-white bg-white bg-opacity-10 text-decoration-none" style="width: 36px; height: 36px;" title="YouTube">
                        <i class="bi bi-youtube"></i>
                    </a>
                    <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="social-btn d-flex align-items-center justify-content-center rounded-circle text-white bg-white bg-opacity-10 text-decoration-none" style="width: 36px; height: 36px;" title="LinkedIn">
                        <i class="bi bi-linkedin"></i>
                    </a>
                </div>
            </div>

            <!-- Column 4: Stay Connected -->
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold text-white mb-3 footer-col-title">Stay Connected</h5>
                <p class="text-white-50 small mb-3">Get the latest updates and announcements.</p>

                <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Thank you for subscribing to GPI updates!');">
                    <div class="input-group newsletter-input-group bg-white rounded-pill p-1 shadow-sm">
                        <input type="email" class="form-control border-0 rounded-pill px-3 shadow-none text-dark small" placeholder="Enter your email" required aria-label="Enter your email">
                        <button class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center p-0 m-0" type="submit" style="width: 38px; height: 38px;" title="Subscribe">
                            <i class="bi bi-send-fill fs-6"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Copyright Divider & Single Clean Line -->
    <div class="container-xl position-relative pt-3 mt-4 border-top border-white border-opacity-10 text-center" style="z-index: 1;">
        <p class="text-white-50 small mb-0">
            &copy; {{ date('Y') }} Government Polytechnic Institute, Gilgit. All Rights Reserved.
        </p>
    </div>
</footer>
