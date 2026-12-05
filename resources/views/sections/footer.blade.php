<!-- ========================================================
     Footer Design - Clean KIU-LMS Style Dark Navy (#0f2438)
     ======================================================== -->
<footer id="contact" class="text-white pt-5 pb-3 mt-auto" style="background: linear-gradient(90deg, #0b1f3a 0%, #102a4c 100%);">
    <div class="container-xl">
        <div class="row g-4 pb-4">
            <!-- Column 1: Extra Info -->
            <div class="col-md-4">
                <h6 class="fw-bold text-white mb-3">Extra Info</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
                    <li><a href="#" class="text-white-50 text-decoration-none" data-bs-toggle="modal" data-bs-target="#noticesModal">Noticeboard</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none" data-bs-toggle="modal" data-bs-target="#eventsModal">Academic Calendar</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none" data-bs-toggle="modal" data-bs-target="#dateSheetModal">Exam Date Sheet</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none" data-bs-toggle="modal" data-bs-target="#videoModal">Campus Video Showcase</a></li>
                </ul>
            </div>

            <!-- Column 2: Institute Guidelines -->
            <div class="col-md-4">
                <h6 class="fw-bold text-white mb-3">GPI Guidelines</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
                    <li><a href="{{ route('portal.policies') }}" class="text-white-50 text-decoration-none">Attendance &amp; Exam Policies</a></li>
                    <li><a href="{{ route('portal.tutorials') }}" class="text-white-50 text-decoration-none">Student &amp; Faculty Tutorials</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none" data-bs-toggle="modal" data-bs-target="#faqsModal">Frequently Asked Questions</a></li>
                    <li><a href="{{ route('portal.contact') }}" class="text-white-50 text-decoration-none">System Access &amp; Contact</a></li>
                </ul>
            </div>

            <!-- Column 3: Useful Links -->
            <div class="col-md-4">
                <h6 class="fw-bold text-white mb-3">Useful Links</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
                    <li><a href="{{ route('departments.index') }}" class="text-white-50 text-decoration-none">DAE Departments (CIT, ET, CT)</a></li>
                    <li><a href="{{ route('faculty') }}" class="text-white-50 text-decoration-none">Faculty Directory &amp; Profiles</a></li>
                    <li><a href="{{ route('portal.challan') }}" class="text-white-50 text-decoration-none">Generate Online Fee Challan</a></li>
                    <li><a href="{{ route('portal.complaints') }}" class="text-white-50 text-decoration-none">Student Complaint &amp; Tracking</a></li>
                </ul>
            </div>
        </div>

        <div class="border-top border-white border-opacity-10 pt-3 text-center">
            <small class="text-white-50">
                Copyright &copy; {{ date('Y') }} Government Polytechnic Institute, Gilgit &bull; Learn Today... Lead Tomorrow...
            </small>
        </div>
    </div>
</footer>
