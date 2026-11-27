<!-- ========================================================
     Section 4: Main Dashboard Service Cards (12 Clickable Cards)
     4-Column Desktop Responsive Grid
     ======================================================== -->
<section id="services" class="py-5 bg-light-subtle position-relative overflow-hidden" style="background: linear-gradient(180deg, #f0f7ff 0%, #ffffff 100%);">
    <div class="container-xl py-3 position-relative z-1">
        <!-- Section Header -->
        <div class="text-center mb-5">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1-5 rounded-pill bg-primary-subtle text-primary small fw-bold mb-2 shadow-2xs">
                <i class="bi bi-grid-3x3-gap-fill"></i> Centralized Academic Services
            </div>
            <div class="d-flex align-items-center justify-content-center gap-3 mb-2">
                <span class="section-divider-line d-none d-sm-block"></span>
                <h2 class="fw-bold text-navy section-title mb-0">Main Academic Services &amp; Portals</h2>
                <span class="section-divider-line d-none d-sm-block"></span>
            </div>
            <p class="text-secondary fs-6 mb-0" style="max-width: 600px; margin: 0 auto;">
                Quickly access all student, faculty, and administrative portals, examination dates, attendance logs, and college resources.
            </p>
        </div>

        <!-- 8 Main Academic Services & Portal Cards Grid (Responsive: 4 columns on desktop) -->
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
            
            <!-- Card 1: Student Login -->
            <div class="col">
                <a href="{{ Auth::check() ? route('home') : '#' }}" 
                   class="card service-card h-100 shadow-xs" 
                   @if(!Auth::check()) data-bs-toggle="modal" data-bs-target="#studentPortalModal" data-sp-tab="sp-courses" @endif>
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="service-icon-box">
                            <i class="bi bi-mortarboard-fill fs-4"></i>
                        </div>
                        <span class="badge bg-primary text-white rounded-pill px-2-5 py-1 small fw-semibold">Student Portal</span>
                    </div>
                    <h5 class="fw-bold text-navy mb-1">Student Login</h5>
                    <p class="text-secondary small mb-3">Courses, Assignments, Attendance &amp; Results.</p>
                    <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold text-primary">Open Student Hub</span>
                        <div class="service-arrow-btn">
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Card 2: Teacher Login -->
            <div class="col">
                <a href="{{ Auth::check() && Auth::user()->isTeacher() ? route('home') : '#teacher-portal' }}" 
                   class="card service-card h-100 shadow-xs" 
                   @if(!Auth::check() || !Auth::user()->isTeacher()) data-bs-toggle="modal" data-bs-target="#teacherPortalModal" @endif>
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="service-icon-box">
                            <i class="bi bi-person-workspace fs-4"></i>
                        </div>
                        <span class="badge bg-success-subtle text-success rounded-pill px-2-5 py-1 small fw-semibold">Faculty Portal</span>
                    </div>
                    <h5 class="fw-bold text-navy mb-1">Teacher Login</h5>
                    <p class="text-secondary small mb-3">Faculty Profiles, Attendance &amp; Classes.</p>
                    <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold text-primary">Open Teacher Hub</span>
                        <div class="service-arrow-btn">
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Card 3: Parent Portal -->
            <div class="col">
                <a href="{{ route('login') }}" class="card service-card h-100 shadow-xs">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="service-icon-box">
                            <i class="bi bi-people-fill fs-4"></i>
                        </div>
                        <span class="badge bg-warning-subtle text-dark rounded-pill px-2-5 py-1 small fw-semibold">Parent</span>
                    </div>
                    <h5 class="fw-bold text-navy mb-1">Parent Portal</h5>
                    <p class="text-secondary small mb-3">Track your child's progress.</p>
                    <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold text-primary">Open Portal</span>
                        <div class="service-arrow-btn">
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Card 4: Student Support -->
            <div class="col">
                <a href="#support" class="card service-card h-100 shadow-xs" data-bs-toggle="modal" data-bs-target="#supportModal">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="service-icon-box">
                            <i class="bi bi-headset fs-4"></i>
                        </div>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-2-5 py-1 small fw-semibold">24/7 Help</span>
                    </div>
                    <h5 class="fw-bold text-navy mb-1">Student Support</h5>
                    <p class="text-secondary small mb-3">Get help whenever you need.</p>
                    <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold text-primary">Get Support</span>
                        <div class="service-arrow-btn">
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Card 5: Notices -->
            <div class="col">
                <a href="#features" class="card service-card h-100 shadow-xs" data-bs-toggle="modal" data-bs-target="#noticesModal">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="service-icon-box">
                            <i class="bi bi-bell-fill fs-4"></i>
                        </div>
                        <span class="badge bg-danger-subtle text-danger rounded-pill px-2-5 py-1 small fw-semibold">Announcements</span>
                    </div>
                    <h5 class="fw-bold text-navy mb-1">Notices</h5>
                    <p class="text-secondary small mb-3">Stay updated with latest news.</p>
                    <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold text-primary">Read Notices</span>
                        <div class="service-arrow-btn">
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Card 6: Timetable -->
            <div class="col">
                <a href="#timetable" class="card service-card h-100 shadow-xs" data-bs-toggle="modal" data-bs-target="#timetableModal">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="service-icon-box">
                            <i class="bi bi-clock-history fs-4"></i>
                        </div>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-2-5 py-1 small fw-semibold">Weekly</span>
                    </div>
                    <h5 class="fw-bold text-navy mb-1">Timetable</h5>
                    <p class="text-secondary small mb-3">View class timetable.</p>
                    <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold text-primary">Open Schedule</span>
                        <div class="service-arrow-btn">
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Card 7: Date Sheet -->
            <div class="col">
                <a href="#datesheet" class="card service-card h-100 shadow-xs" data-bs-toggle="modal" data-bs-target="#dateSheetModal">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="service-icon-box">
                            <i class="bi bi-file-earmark-text-fill fs-4"></i>
                        </div>
                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2-5 py-1 small fw-semibold">Exams 2026</span>
                    </div>
                    <h5 class="fw-bold text-navy mb-1">Date Sheet</h5>
                    <p class="text-secondary small mb-3">Check examination dates.</p>
                    <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold text-primary">View Dates</span>
                        <div class="service-arrow-btn">
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Card 8: Events -->
            <div class="col">
                <a href="#events" class="card service-card h-100 shadow-xs" data-bs-toggle="modal" data-bs-target="#eventsModal">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="service-icon-box">
                            <i class="bi bi-calendar-event-fill fs-4"></i>
                        </div>
                        <span class="badge bg-success-subtle text-success rounded-pill px-2-5 py-1 small fw-semibold">Campus</span>
                    </div>
                    <h5 class="fw-bold text-navy mb-1">Events</h5>
                    <p class="text-secondary small mb-3">Explore upcoming events.</p>
                    <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold text-primary">See Calendar</span>
                        <div class="service-arrow-btn">
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>
</section>

<!-- Automatic Tab Switcher for Student Portal Modal -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const studentModal = document.getElementById('studentPortalModal');
        if (studentModal) {
            studentModal.addEventListener('show.bs.modal', function (event) {
                const triggerBtn = event.relatedTarget;
                if (triggerBtn) {
                    const tabId = triggerBtn.getAttribute('data-sp-tab');
                    if (tabId) {
                        const targetTabBtn = document.getElementById(tabId + '-tab');
                        if (targetTabBtn) {
                            targetTabBtn.click();
                        }
                    }
                }
            });
        }
    });
</script>
