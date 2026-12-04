<!-- ========================================================
     GPI LMS Interactive Modals
     Timetable, Date Sheet, Events, Support, Video, Notices, FAQs
     ======================================================== -->

<!-- 1. Timetable Modal -->
<div class="modal fade" id="timetableModal" tabindex="-1" aria-labelledby="timetableModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 bg-primary text-white p-3 p-md-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white bg-opacity-20 rounded-circle p-2 fs-4 d-flex align-items-center justify-content-center text-white" style="width: 48px; height: 48px;">
                        <i class="bi bi-calendar3-week"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h5 class="modal-title fw-bold mb-0 text-white" id="timetableModalLabel">Class-Wise Weekly Timetable</h5>
                            <span class="badge bg-white text-primary rounded-pill px-2.5 py-1 small fw-bold">Official 2026</span>
                        </div>
                        <small class="text-white-50">Government Polytechnic Institute, Gilgit &bull; DAE Computer, Electrical &amp; Civil Technologies</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 p-md-4 bg-light-subtle">
                @include('sections.timetable-content')
            </div>
            <div class="modal-footer border-0 bg-white p-3 d-flex justify-content-between align-items-center">
                <small class="text-secondary d-none d-md-inline"><i class="bi bi-info-circle me-1"></i> Timings: 09:20 AM - 01:30 PM &bull; Friday Half Day (4th &amp; 5th Period)</small>
                <div class="d-flex gap-2 ms-auto">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i> Print Timetable
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. Date Sheet Modal -->
<div class="modal fade" id="dateSheetModal" tabindex="-1" aria-labelledby="dateSheetModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 bg-navy text-white p-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary text-white rounded-circle p-2 fs-4 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        <i class="bi bi-file-earmark-text-fill"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="dateSheetModalLabel">DAE Examination Date Sheet 2026</h5>
                        <small class="text-white-50">Board of Technical Education &bull; Exam Centre: GPI Gilgit</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-primary-subtle border-primary-subtle text-navy d-flex align-items-center gap-3 p-3 rounded-3 mb-4">
                    <i class="bi bi-info-circle-fill text-primary fs-3"></i>
                    <div>
                        <strong>Notice to all DAE Examinees:</strong>
                        <div class="small">Morning Shift begins at 09:00 AM sharp. Students must carry their Roll No Slips and GPI ID Cards.</div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle small mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Date &amp; Day</th>
                                <th>Paper Code</th>
                                <th>Subject Title</th>
                                <th>Department</th>
                                <th>Time / Shift</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold">15 Dec, 2026 (Mon)</td>
                                <td><span class="badge bg-primary">CIT-314</span></td>
                                <td>Web Development with PHP &amp; Laravel</td>
                                <td>CIT 3rd Year</td>
                                <td>09:00 AM - 12:00 PM</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">17 Dec, 2026 (Wed)</td>
                                <td><span class="badge bg-primary">CIT-324</span></td>
                                <td>Database Management Systems</td>
                                <td>CIT 3rd Year</td>
                                <td>09:00 AM - 12:00 PM</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">19 Dec, 2026 (Fri)</td>
                                <td><span class="badge bg-primary">CIT-334</span></td>
                                <td>Network Administration &amp; Security</td>
                                <td>CIT 3rd Year</td>
                                <td>08:30 AM - 11:30 AM</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">22 Dec, 2026 (Mon)</td>
                                <td><span class="badge bg-warning text-dark">ET-313</span></td>
                                <td>Power Generation, Transmission &amp; Dist.</td>
                                <td>Electrical 3rd Year</td>
                                <td>09:00 AM - 12:00 PM</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">24 Dec, 2026 (Wed)</td>
                                <td><span class="badge bg-success">CT-314</span></td>
                                <td>Reinforced Concrete Design &amp; Steel</td>
                                <td>Civil 3rd Year</td>
                                <td>09:00 AM - 12:00 PM</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">28 Dec, 2026 (Mon)</td>
                                <td><span class="badge bg-primary">CIT-344</span></td>
                                <td>Final Year Capstone Project Defense</td>
                                <td>All DAE Programs</td>
                                <td>09:00 AM - 04:00 PM</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light p-3">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary rounded-pill px-4" onclick="window.print()"><i class="bi bi-download me-1"></i> Download PDF</button>
            </div>
        </div>
    </div>
</div>

<!-- 3. Events Modal -->
<div class="modal fade" id="eventsModal" tabindex="-1" aria-labelledby="eventsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 bg-success text-white p-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white bg-opacity-20 rounded-circle p-2 fs-4 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        <i class="bi bi-calendar-event-fill"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="eventsModalLabel">Upcoming Campus Events &amp; Workshops</h5>
                        <small class="text-white-50">Government Polytechnic Institute, Gilgit</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex flex-column gap-3">
                    <div class="card p-3 border rounded-3 bg-light shadow-2xs">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-primary text-white rounded-pill px-3">Technical Symposium</span>
                            <small class="text-muted fw-bold">10 Dec, 2026</small>
                        </div>
                        <h5 class="fw-bold text-navy mb-1">Gilgit-Baltistan IT &amp; Engineering Innovation Fair</h5>
                        <p class="text-secondary small mb-2">Annual showcase of software, renewable micro-grids, and civil earthquake-resistant structures developed by GPI students.</p>
                        <small class="text-primary fw-semibold"><i class="bi bi-geo-alt me-1"></i> Main Auditorium &bull; 10:00 AM</small>
                    </div>

                    <div class="card p-3 border rounded-3 bg-light shadow-2xs">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-warning text-dark rounded-pill px-3">Industry Workshop</span>
                            <small class="text-muted fw-bold">18 Dec, 2026</small>
                        </div>
                        <h5 class="fw-bold text-navy mb-1">Industrial Automation &amp; PLC Hands-on Training</h5>
                        <p class="text-secondary small mb-2">Hands-on seminar conducted by visiting senior engineers from WAPDA and SCO Telecom.</p>
                        <small class="text-warning text-darken fw-semibold"><i class="bi bi-geo-alt me-1"></i> Electrical Workshop &bull; 02:00 PM</small>
                    </div>

                    <div class="card p-3 border rounded-3 bg-light shadow-2xs">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-success text-white rounded-pill px-3">Sports</span>
                            <small class="text-muted fw-bold">02 Jan, 2027</small>
                        </div>
                        <h5 class="fw-bold text-navy mb-1">Annual Sports Gala &amp; Karakoram Cup</h5>
                        <p class="text-secondary small mb-2">Cricket, football, badminton, and mountaineering races between CIT, Electrical, and Civil technologies.</p>
                        <small class="text-success fw-semibold"><i class="bi bi-geo-alt me-1"></i> GPI Sports Complex &bull; 09:00 AM</small>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light p-3">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- 4. Student Support Modal -->
<div class="modal fade" id="supportModal" tabindex="-1" aria-labelledby="supportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 bg-primary text-white p-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white bg-opacity-20 rounded-circle p-2 fs-4 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        <i class="bi bi-headset"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="supportModalLabel">Student Support &amp; Helpdesk</h5>
                        <small class="text-white-50">24/7 Academic &amp; Administrative Assistance</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex flex-column gap-3 mb-4">
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border">
                        <i class="bi bi-telephone-fill text-primary fs-3"></i>
                        <div>
                            <small class="text-muted d-block">Helpline (9 AM - 4 PM)</small>
                            <strong class="text-navy">05811-922317</strong>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border">
                        <i class="bi bi-envelope-fill text-primary fs-3"></i>
                        <div>
                            <small class="text-muted d-block">Support Email</small>
                            <strong class="text-navy">info@gpi.edu.pk / support@gpi.edu.pk</strong>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border">
                        <i class="bi bi-geo-alt-fill text-primary fs-3"></i>
                        <div>
                            <small class="text-muted d-block">Campus Location</small>
                            <strong class="text-navy">GPI Campus, Airport Road, Gilgit, Pakistan</strong>
                        </div>
                    </div>
                </div>

                <form onsubmit="event.preventDefault(); alert('Your query has been submitted! Our support team will get in touch with you shortly.'); bootstrap.Modal.getInstance(document.getElementById('supportModal')).hide();">
                    <h6 class="fw-bold text-navy mb-2">Send a Quick Message:</h6>
                    <div class="mb-2">
                        <input type="text" class="form-control form-control-sm rounded-3" placeholder="Your Name" required>
                    </div>
                    <div class="mb-2">
                        <input type="email" class="form-control form-control-sm rounded-3" placeholder="Your Email / Student ID" required>
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control form-control-sm rounded-3" rows="3" placeholder="Describe your question or issue..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">
                        <i class="bi bi-send-fill me-1"></i> Submit Query
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- 5. Watch & Upload LMS Video Modal (Full Screen Video + 4-Dots Options Menu) -->
@php
    $campusVideo = \App\Http\Controllers\CampusVideoController::currentVideo();
@endphp
<div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content bg-black border-0 rounded-0 position-relative">
            <!-- Top-Right Floating Controls: 4-Dots Options Button + Close Button -->
            <div class="position-absolute top-0 end-0 p-3 d-flex align-items-center gap-2" style="z-index: 20;">
                <button type="button"
                        id="videoOptionsToggleBtn"
                        class="btn btn-dark bg-dark bg-opacity-75 border border-secondary border-opacity-50 rounded-circle d-flex align-items-center justify-content-center shadow"
                        style="width: 44px; height: 44px;"
                        title="Video Options (Upload / Change / Remove)"
                        aria-label="Video Options">
                    <svg width="20" height="20" viewBox="0 0 16 16" fill="#ffffff" aria-hidden="true">
                        <circle cx="4.5" cy="4.5" r="2"/>
                        <circle cx="11.5" cy="4.5" r="2"/>
                        <circle cx="4.5" cy="11.5" r="2"/>
                        <circle cx="11.5" cy="11.5" r="2"/>
                    </svg>
                </button>
                <button type="button"
                        class="btn btn-dark bg-dark bg-opacity-75 border border-secondary border-opacity-50 rounded-circle d-flex align-items-center justify-content-center shadow text-white fs-5"
                        style="width: 44px; height: 44px;"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="modal-body p-0 bg-black d-flex align-items-center justify-content-center position-relative" style="min-height: 100vh;">
                @if($campusVideo)
                    <!-- Full-Screen Clean Video Player -->
                    <video id="lmsCampusVideoPlayer" controls playsinline preload="metadata" class="w-100 h-100 d-block" style="max-height: 100vh; object-fit: contain;">
                        <source src="{{ asset($campusVideo['path']) }}?v={{ filemtime(public_path($campusVideo['path'])) }}">
                        Your browser does not support HTML5 video playback.
                    </video>
                @else
                    <!-- Empty State Preview when no video uploaded yet -->
                    <div id="videoEmptyPreview" class="text-white text-center p-4" style="max-width: 560px;">
                        <div class="bg-primary text-white rounded-circle p-3 fs-2 d-inline-flex align-items-center justify-content-center shadow mb-3" style="width: 72px; height: 72px;">
                            <i class="bi bi-cloud-arrow-up-fill"></i>
                        </div>
                        <h4 class="fw-bold text-white mb-2" id="videoModalLabel">Upload Your GPI LMS Video</h4>
                        <p class="text-white-50 small mb-0">Select a video file from the panel to showcase full-screen on your LMS.</p>
                    </div>
                    <video id="videoDraftPreview" controls class="w-100 h-100 bg-black d-none" style="max-height: 100vh; object-fit: contain;"></video>
                @endif

                <!-- Hidden Options Drawer (Toggled by 4-Dots Icon; visible initially only if no video exists yet) -->
                <div id="videoManagePanel"
                     class="{{ ($campusVideo && !$errors->has('video_file')) ? 'd-none' : '' }} position-fixed p-3 shadow-lg rounded-4 bg-white border"
                     style="top: 72px; right: 20px; width: min(92vw, 460px); max-height: calc(100vh - 96px); overflow-y: auto; z-index: 30;">
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                        <h6 class="fw-bold text-navy mb-0">
                            <i class="bi bi-sliders text-primary me-2"></i>LMS Video Options
                        </h6>
                        @if($campusVideo)
                            <button type="button" id="videoManageCloseBtn" class="btn-close btn-sm" aria-label="Hide options"></button>
                        @endif
                    </div>

                    @if(session('video_success'))
                        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-2xs mb-2 small py-2" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('video_success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->has('video_file'))
                        <div class="alert alert-danger rounded-3 border-0 shadow-2xs mb-2 small py-2" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first('video_file') }}
                        </div>
                    @endif

                    @if($campusVideo)
                        <div class="d-flex justify-content-between align-items-center mb-3 p-2.5 rounded-3 bg-light border flex-wrap gap-2">
                            <div class="text-start" style="min-width: 0;">
                                <h6 class="fw-bold text-navy mb-0 small text-truncate">{{ $campusVideo['title'] }}</h6>
                                <small class="text-muted d-block text-truncate">{{ $campusVideo['description'] ?? 'Official GPI Gilgit LMS Video' }}</small>
                            </div>
                            <form action="{{ route('campus.video.destroy') }}" method="POST" onsubmit="return confirm('Remove current LMS video?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold">
                                    <i class="bi bi-trash me-1"></i> Remove Video
                                </button>
                            </form>
                        </div>
                    @endif

                    <div class="text-start">
                        <h6 class="fw-bold text-navy small mb-2">
                            <i class="bi bi-upload text-primary me-1"></i>{{ $campusVideo ? 'Change / Upload New Video File' : 'Select Video File to Upload' }}
                        </h6>
                        <div id="videoUploadAlert" class="alert d-none rounded-3 small py-2 px-3 mb-2"></div>
                        <form id="campusVideoUploadForm" action="{{ route('campus.video.upload') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-2">
                                <label for="campusVideoFileInput" class="form-label small fw-semibold text-navy mb-1">Choose Video File (MP4, WebM, MOV) <span class="text-danger">*</span></label>
                                <input type="file" name="video_file" id="campusVideoFileInput" class="form-control form-control-sm" accept="video/mp4,video/webm,video/ogg,video/quicktime,.mp4,.webm,.ogg,.mov,.m4v,.mkv" required>
                            </div>
                            <div class="mb-2">
                                <input type="text" name="title" id="campusVideoTitleInput" class="form-control form-control-sm" value="{{ $campusVideo['title'] ?? 'GPI Gilgit LMS Overview' }}" placeholder="Video Title">
                            </div>
                            <div class="mb-3">
                                <input type="text" name="description" id="campusVideoDescInput" class="form-control form-control-sm" value="{{ $campusVideo['description'] ?? '' }}" placeholder="Short description (optional)">
                            </div>

                            <div id="videoUploadProgressWrap" class="mb-3 d-none">
                                <div class="d-flex justify-content-between small fw-semibold text-navy mb-1">
                                    <span id="videoUploadStatusText">Uploading video...</span>
                                    <span id="videoUploadPercent">0%</span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div id="videoUploadProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 0%;"></div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <small class="text-muted" style="font-size: 0.72rem;"><i class="bi bi-folder2-open me-1"></i><code>public/uploads/videos/</code></small>
                                <button type="submit" id="campusVideoSaveBtn" class="btn btn-sm btn-primary rounded-pill px-4 fw-semibold">
                                    <i class="bi bi-cloud-upload me-1"></i> Upload &amp; Save Video
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const videoModalEl = document.getElementById('videoModal');
    const optionsToggleBtn = document.getElementById('videoOptionsToggleBtn');
    const managePanel = document.getElementById('videoManagePanel');
    const manageCloseBtn = document.getElementById('videoManageCloseBtn');
    const uploadForm = document.getElementById('campusVideoUploadForm');
    const fileInput = document.getElementById('campusVideoFileInput');
    const draftPreview = document.getElementById('videoDraftPreview');
    const emptyPreview = document.getElementById('videoEmptyPreview');
    const progressWrap = document.getElementById('videoUploadProgressWrap');
    const progressBar = document.getElementById('videoUploadProgressBar');
    const progressPercent = document.getElementById('videoUploadPercent');
    const statusText = document.getElementById('videoUploadStatusText');
    const alertBox = document.getElementById('videoUploadAlert');
    const saveBtn = document.getElementById('campusVideoSaveBtn');

    if (optionsToggleBtn && managePanel) {
        optionsToggleBtn.addEventListener('click', function () {
            managePanel.classList.toggle('d-none');
        });
    }

    if (manageCloseBtn && managePanel) {
        manageCloseBtn.addEventListener('click', function () {
            managePanel.classList.add('d-none');
        });
    }

    if (fileInput && draftPreview) {
        fileInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (file) {
                draftPreview.src = URL.createObjectURL(file);
                draftPreview.classList.remove('d-none');
                if (emptyPreview) emptyPreview.classList.add('d-none');
            }
        });
    }

    if (uploadForm) {
        uploadForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const file = fileInput && fileInput.files && fileInput.files[0];
            if (!file) {
                if (alertBox) {
                    alertBox.className = 'alert alert-danger rounded-3 small py-2 px-3 mb-2';
                    alertBox.textContent = 'Please select a video file first.';
                }
                return;
            }

            const csrfInput = uploadForm.querySelector('input[name="_token"]');
            const csrfToken = csrfInput ? csrfInput.value : '';
            const title = (document.getElementById('campusVideoTitleInput')?.value || '').trim();
            const description = (document.getElementById('campusVideoDescInput')?.value || '').trim();

            if (alertBox) alertBox.className = 'alert d-none rounded-3 small py-2 px-3 mb-2';
            if (progressWrap) progressWrap.classList.remove('d-none');
            if (saveBtn) {
                saveBtn.disabled = true;
                saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';
            }

            const chunkSize = 2 * 1024 * 1024; // 2MB chunks so even large WhatsApp/HD videos never hit PHP post limits
            const totalChunks = Math.max(1, Math.ceil(file.size / chunkSize));
            const uploadId = 'vid_' + Date.now() + '_' + Math.random().toString(36).slice(2, 8);

            try {
                for (let idx = 0; idx < totalChunks; idx++) {
                    const start = idx * chunkSize;
                    const end = Math.min(file.size, start + chunkSize);
                    const blob = file.slice(start, end);

                    const fd = new FormData();
                    fd.append('_token', csrfToken);
                    fd.append('upload_id', uploadId);
                    fd.append('chunk_index', String(idx));
                    fd.append('total_chunks', String(totalChunks));
                    fd.append('file_name', file.name);
                    fd.append('title', title);
                    fd.append('description', description);
                    fd.append('chunk', blob, file.name + '.part');

                    const resp = await fetch("{{ route('campus.video.chunk') }}", {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                        body: fd,
                        credentials: 'same-origin'
                    });

                    let data = {};
                    try { data = await resp.json(); } catch (_) {}

                    if (!resp.ok) {
                        throw new Error(data.message || ('Upload failed (HTTP ' + resp.status + ')'));
                    }

                    const pct = Math.round(((idx + 1) / totalChunks) * 100);
                    if (progressBar) progressBar.style.width = pct + '%';
                    if (progressPercent) progressPercent.textContent = pct + '%';
                    if (statusText) statusText.textContent = (idx + 1 < totalChunks) ? 'Uploading video...' : 'Saving to LMS...';
                }

                window.location.reload();
            } catch (err) {
                if (alertBox) {
                    alertBox.className = 'alert alert-danger rounded-3 small py-2 px-3 mb-2';
                    alertBox.textContent = err.message || 'Video upload failed. Please try again.';
                }
                if (saveBtn) {
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = '<i class="bi bi-cloud-upload me-1"></i> Upload & Save Video';
                }
            }
        });
    }

    if (videoModalEl) {
        videoModalEl.addEventListener('show.bs.modal', function () {
            const player = document.getElementById('lmsCampusVideoPlayer');
            if (player && managePanel) {
                managePanel.classList.add('d-none');
            }
        });

        videoModalEl.addEventListener('hidden.bs.modal', function () {
            const player = document.getElementById('lmsCampusVideoPlayer');
            if (player) player.pause();
            if (draftPreview) draftPreview.pause();
        });

        @if(session('open_video_modal') || $errors->has('video_file'))
            new bootstrap.Modal(videoModalEl).show();
        @endif
    }
});
</script>

<!-- 6. Notices Modal -->
<div class="modal fade" id="noticesModal" tabindex="-1" aria-labelledby="noticesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 bg-primary text-white p-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white bg-opacity-20 rounded-circle p-2 fs-4 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        <i class="bi bi-bell-fill"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="noticesModalLabel">Latest College Notices &amp; Circulars</h5>
                        <small class="text-white-50">Official Announcements &bull; Academic Year 2026</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex flex-column gap-3">
                    <div class="p-4 rounded-4 bg-light border-start border-primary border-4 shadow-2xs">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-primary text-white rounded-pill px-3 py-1">Important</span>
                            <span class="text-muted small">Nov 20, 2026</span>
                        </div>
                        <h5 class="fw-bold text-navy mb-1">DAE Mid-Term Examination 2026 Date Sheet Released</h5>
                        <p class="text-secondary small mb-2">Examinations for CIT, Electrical, and Civil technology classes will commence from 15th December 2026. All students must ensure their attendance is above 75%.</p>
                        <a href="#datesheet" class="btn btn-sm btn-outline-primary rounded-pill px-3" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#dateSheetModal">View Date Sheet &rarr;</a>
                    </div>

                    <div class="p-4 rounded-4 bg-light border-start border-warning border-4 shadow-2xs">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-1">Faculty Circular</span>
                            <span class="text-muted small">Nov 18, 2026</span>
                        </div>
                        <h5 class="fw-bold text-navy mb-1">CIT 3rd Year Final Year Project Prototype Submission</h5>
                        <p class="text-secondary small mb-0">Project Supervisor Chand Safi and Co-Supervisor Inzamam will conduct project reviews on Wednesday in Lab 1.</p>
                    </div>

                    <div class="p-4 rounded-4 bg-light border-start border-success border-4 shadow-2xs">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-success text-white rounded-pill px-3 py-1">Portal Update</span>
                            <span class="text-muted small">Nov 15, 2026</span>
                        </div>
                        <h5 class="fw-bold text-navy mb-1">Parent Portal Digital Monitoring Live</h5>
                        <p class="text-secondary small mb-0">Parents can now log in securely through the Parent Portal card on the homepage to inspect daily attendance rates and exam marks.</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light p-3">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- 7. FAQs Modal -->
<div class="modal fade" id="faqsModal" tabindex="-1" aria-labelledby="faqsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 bg-navy text-white p-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary text-white rounded-circle p-2 fs-4 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        <i class="bi bi-question-circle-fill"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="faqsModalLabel">Frequently Asked Questions (FAQs)</h5>
                        <small class="text-white-50">Government Polytechnic Institute, Gilgit</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="accordion accordion-flush" id="faqAccordion">
                    <div class="accordion-item mb-2 border rounded-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button rounded-3 fw-bold text-navy" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                What diploma programs (DAE) are offered at GPI Gilgit?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body small text-secondary">
                                GPI Gilgit offers 3-year Diploma of Associate Engineer (DAE) programs in:
                                <ul>
                                    <li>Computer Information Technology (CIT)</li>
                                    <li>Electrical Technology</li>
                                    <li>Civil Technology</li>
                                </ul>
                                All diplomas are recognized by the Board of Technical Education.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item mb-2 border rounded-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed rounded-3 fw-bold text-navy" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                How can I log in to the student or parent portal?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body small text-secondary">
                                Click on the <strong>Student Login</strong> or <strong>Parent Portal</strong> card on the homepage. Use your academic email and password provided by the GPI Gilgit administration office.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item mb-2 border rounded-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed rounded-3 fw-bold text-navy" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                What is the minimum attendance required for examinations?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body small text-secondary">
                                As per Board regulations, students must maintain at least <strong>75% attendance</strong> across all theory and practical classes to qualify for board examinations.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light p-3">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================
     8. Student Portal Interactive Hub Modal (#studentPortalModal)
     Houses Courses, Assignments, Attendance & Results together
     ======================================================== -->
<div class="modal fade" id="studentPortalModal" tabindex="-1" aria-labelledby="studentPortalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
            <!-- Modal Header -->
            <div class="modal-header border-0 bg-navy text-white p-4">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="GPI Emblem" class="rounded-circle bg-white p-1 shadow-sm" width="50" height="50">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-primary rounded-pill px-2-5 py-0-5 small fw-semibold">Student Portal</span>
                            <span class="badge bg-white bg-opacity-10 text-white-50 rounded-pill px-2 py-0-5 small">All Academic Modules</span>
                        </div>
                        <h4 class="modal-title fw-bold mb-0 text-white" id="studentPortalModalLabel">Student Academic Center</h4>
                        <small class="text-white-50">Government Polytechnic Institute, Gilgit &bull; DAE Program</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Sub-Navigation Pills (Courses, Assignments, Attendance, Results) -->
            <div class="bg-light border-bottom px-4 pt-3 pb-2">
                <ul class="nav nav-pills custom-portal-tabs gap-2 flex-nowrap overflow-x-auto pb-1" id="spModalTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-pill px-3 py-1-5 fw-semibold small" id="sp-courses-tab" data-bs-toggle="pill" data-bs-target="#sp-courses" type="button" role="tab">
                            <i class="bi bi-book-half me-1"></i> Courses &amp; Subjects
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-3 py-1-5 fw-semibold small" id="sp-assignments-tab" data-bs-toggle="pill" data-bs-target="#sp-assignments" type="button" role="tab">
                            <i class="bi bi-clipboard-check-fill me-1"></i> Assignments (3)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-3 py-1-5 fw-semibold small" id="sp-attendance-tab" data-bs-toggle="pill" data-bs-target="#sp-attendance" type="button" role="tab">
                            <i class="bi bi-calendar-check-fill me-1"></i> Attendance Log
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-3 py-1-5 fw-semibold small" id="sp-results-tab" data-bs-toggle="pill" data-bs-target="#sp-results" type="button" role="tab">
                            <i class="bi bi-award-fill me-1"></i> Examination Results
                        </button>
                    </li>
                </ul>
            </div>

            <!-- Modal Body Tab Content -->
            <div class="modal-body p-4 bg-light-subtle">
                <div class="tab-content" id="spModalTabsContent">

                    <!-- TAB 1: COURSES & SUBJECTS -->
                    <div class="tab-pane fade show active" id="sp-courses" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="fw-bold text-navy mb-0">Enrolled DAE Courses &amp; Curriculum</h5>
                                <small class="text-secondary">Official 3-Year Technical Board Syllabus &bull; CIT, Electrical &amp; Civil</small>
                            </div>
                            <span class="badge bg-primary rounded-pill px-3 py-1-5">Active Semester 2026</span>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="card h-100 border rounded-4 p-3 bg-white shadow-2xs">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary text-white fw-bold px-2-5 py-1 rounded-pill">CIT-314</span>
                                        <small class="text-muted fw-semibold">4 Cr. Hrs &bull; Th: 100 | Pr: 50</small>
                                    </div>
                                    <h6 class="fw-bold text-navy mb-1">Web Development (PHP &amp; Laravel)</h6>
                                    <p class="text-secondary small mb-3">Full-stack web architecture, Blade templating, REST APIs, and database migrations.</p>
                                    <div class="border-top pt-2 mt-auto d-flex justify-content-between align-items-center small text-muted">
                                        <span><i class="bi bi-person-fill text-primary"></i> Chand Safi</span>
                                        <span class="text-success"><i class="bi bi-check-circle-fill"></i> Lab 1 Center</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card h-100 border rounded-4 p-3 bg-white shadow-2xs">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary text-white fw-bold px-2-5 py-1 rounded-pill">CIT-324</span>
                                        <small class="text-muted fw-semibold">4 Cr. Hrs &bull; Th: 100 | Pr: 50</small>
                                    </div>
                                    <h6 class="fw-bold text-navy mb-1">Relational Database Management (RDBMS)</h6>
                                    <p class="text-secondary small mb-3">Advanced SQL queries, 3NF normalization, ACID properties, and relational schema modeling.</p>
                                    <div class="border-top pt-2 mt-auto d-flex justify-content-between align-items-center small text-muted">
                                        <span><i class="bi bi-person-fill text-primary"></i> Inzamam</span>
                                        <span class="text-success"><i class="bi bi-check-circle-fill"></i> Database Lab</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card h-100 border rounded-4 p-3 bg-white shadow-2xs">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary text-white fw-bold px-2-5 py-1 rounded-pill">CIT-334</span>
                                        <small class="text-muted fw-semibold">4 Cr. Hrs &bull; Th: 100 | Pr: 50</small>
                                    </div>
                                    <h6 class="fw-bold text-navy mb-1">Data Communication &amp; Computer Networks</h6>
                                    <p class="text-secondary small mb-3">OSI Model, IPv4/IPv6 subnetting, switch configurations, and Cisco Packet Tracer routing.</p>
                                    <div class="border-top pt-2 mt-auto d-flex justify-content-between align-items-center small text-muted">
                                        <span><i class="bi bi-person-fill text-primary"></i> Engr. Network Lab</span>
                                        <span class="text-success"><i class="bi bi-check-circle-fill"></i> Cisco Lab</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card h-100 border rounded-4 p-3 bg-white shadow-2xs">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-secondary text-white fw-bold px-2-5 py-1 rounded-pill">Gen-311</span>
                                        <small class="text-muted fw-semibold">1 Cr. Hr &bull; Th: 50</small>
                                    </div>
                                    <h6 class="fw-bold text-navy mb-1">Industrial Management &amp; Human Relations</h6>
                                    <p class="text-secondary small mb-3">Workplace safety standards, team leadership, ethics, and industrial project documentation.</p>
                                    <div class="border-top pt-2 mt-auto d-flex justify-content-between align-items-center small text-muted">
                                        <span><i class="bi bi-person-fill text-primary"></i> General Dept</span>
                                        <span class="text-success"><i class="bi bi-check-circle-fill"></i> Room 2</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: ASSIGNMENTS -->
                    <div class="tab-pane fade" id="sp-assignments" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="fw-bold text-navy mb-0">Active Course Assignments &amp; Projects</h5>
                                <small class="text-secondary">Submit solutions, view supervisor feedback, and check deadlines</small>
                            </div>
                            <span class="badge bg-warning-subtle text-dark border rounded-pill px-3 py-1-5">1 Pending &bull; 2 Graded</span>
                        </div>

                        <div class="table-responsive bg-white rounded-4 border shadow-2xs">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Code</th>
                                        <th>Assignment Title</th>
                                        <th>Instructor</th>
                                        <th>Deadline</th>
                                        <th class="text-center">Score</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="badge bg-primary-subtle text-primary fw-bold">CIT-314</span></td>
                                        <td>
                                            <strong class="text-navy">LMS Student Portal Prototype</strong>
                                            <div class="text-muted">Responsive Blade implementation &amp; navigation</div>
                                        </td>
                                        <td>Chand Safi</td>
                                        <td class="text-danger fw-semibold">30 Nov, 2026</td>
                                        <td class="text-center fw-bold text-success">24 / 25</td>
                                        <td class="text-center"><span class="badge bg-success rounded-pill px-2-5 py-1">Graded (A+)</span></td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-primary-subtle text-primary fw-bold">CIT-324</span></td>
                                        <td>
                                            <strong class="text-navy">3NF Relational Database Schema</strong>
                                            <div class="text-muted">Entity relationship diagram &amp; table DDL</div>
                                        </td>
                                        <td>Inzamam</td>
                                        <td class="text-warning-emphasis fw-semibold">05 Dec, 2026</td>
                                        <td class="text-center text-muted">-- / 20</td>
                                        <td class="text-center"><span class="badge bg-warning text-dark rounded-pill px-2-5 py-1">Pending</span></td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-primary-subtle text-primary fw-bold">CIT-334</span></td>
                                        <td>
                                            <strong class="text-navy">Cisco Subnetting &amp; RIP Setup</strong>
                                            <div class="text-muted">Packet Tracer configuration across 4 routers</div>
                                        </td>
                                        <td>Hardware Engr.</td>
                                        <td class="text-secondary fw-semibold">12 Dec, 2026</td>
                                        <td class="text-center text-muted">-- / 15</td>
                                        <td class="text-center"><span class="badge bg-info-subtle text-info rounded-pill px-2-5 py-1">In Progress</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 3: ATTENDANCE -->
                    <div class="tab-pane fade" id="sp-attendance" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="fw-bold text-navy mb-0">Daily Class Attendance Records</h5>
                                <small class="text-secondary">Mandatory minimum 75% attendance criteria for Board Examinations</small>
                            </div>
                            <span class="badge bg-success rounded-pill px-3 py-1-5">92% Overall Attendance</span>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-sm-4">
                                <div class="card border rounded-3 p-3 bg-white text-center">
                                    <h4 class="fw-bold text-success mb-0">46</h4>
                                    <small class="text-secondary">Present Days</small>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="card border rounded-3 p-3 bg-white text-center">
                                    <h4 class="fw-bold text-warning mb-0">3</h4>
                                    <small class="text-secondary">Authorized Leaves</small>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="card border rounded-3 p-3 bg-white text-center">
                                    <h4 class="fw-bold text-danger mb-0">1</h4>
                                    <small class="text-secondary">Absences</small>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive bg-white rounded-4 border shadow-2xs">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Subject</th>
                                        <th>Period / Lab</th>
                                        <th>Instructor</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="fw-semibold text-navy">24 Nov, 2026</td>
                                        <td>Web Development (CIT-314)</td>
                                        <td>08:30 - 09:45 AM</td>
                                        <td>Chand Safi</td>
                                        <td><span class="badge bg-success rounded-pill px-3 py-1">Present</span></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold text-navy">24 Nov, 2026</td>
                                        <td>Database Systems (CIT-324)</td>
                                        <td>09:45 - 11:00 AM</td>
                                        <td>Inzamam</td>
                                        <td><span class="badge bg-success rounded-pill px-3 py-1">Present</span></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold text-navy">23 Nov, 2026</td>
                                        <td>Computer Networks (CIT-334)</td>
                                        <td>11:15 - 12:30 PM</td>
                                        <td>Hardware Engr.</td>
                                        <td><span class="badge bg-success rounded-pill px-3 py-1">Present</span></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold text-navy">22 Nov, 2026</td>
                                        <td>Industrial Management (Gen-311)</td>
                                        <td>12:30 - 01:45 PM</td>
                                        <td>General Dept</td>
                                        <td><span class="badge bg-warning text-dark rounded-pill px-3 py-1">Leave</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 4: RESULTS -->
                    <div class="tab-pane fade" id="sp-results" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="fw-bold text-navy mb-0">Mid-Term Examination &amp; Term Results</h5>
                                <small class="text-secondary">Government Polytechnic Institute, Gilgit &bull; DAE Official Record</small>
                            </div>
                            <span class="badge bg-success rounded-pill px-3 py-1-5">Term Grade: A+</span>
                        </div>

                        <div class="table-responsive bg-white rounded-4 border shadow-2xs mb-3">
                            <table class="table table-bordered align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Course Code</th>
                                        <th>Subject Title</th>
                                        <th class="text-center">Total Marks</th>
                                        <th class="text-center">Obtained Marks</th>
                                        <th class="text-center">Percentage</th>
                                        <th class="text-center">Grade</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="badge bg-primary-subtle text-primary fw-bold">CIT-314</span></td>
                                        <td class="fw-semibold text-navy">Web Development</td>
                                        <td class="text-center">100</td>
                                        <td class="text-center fw-bold text-primary">88</td>
                                        <td class="text-center">88.0%</td>
                                        <td class="text-center"><span class="badge bg-success rounded-pill px-2-5">A+</span></td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-primary-subtle text-primary fw-bold">CIT-324</span></td>
                                        <td class="fw-semibold text-navy">Database Management Systems</td>
                                        <td class="text-center">100</td>
                                        <td class="text-center fw-bold text-primary">85</td>
                                        <td class="text-center">85.0%</td>
                                        <td class="text-center"><span class="badge bg-success rounded-pill px-2-5">A</span></td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-primary-subtle text-primary fw-bold">CIT-334</span></td>
                                        <td class="fw-semibold text-navy">Computer Networks</td>
                                        <td class="text-center">100</td>
                                        <td class="text-center fw-bold text-primary">82</td>
                                        <td class="text-center">82.0%</td>
                                        <td class="text-center"><span class="badge bg-success rounded-pill px-2-5">A</span></td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-secondary-subtle text-secondary fw-bold">Gen-311</span></td>
                                        <td class="fw-semibold text-navy">Industrial Management</td>
                                        <td class="text-center">50</td>
                                        <td class="text-center fw-bold text-primary">42</td>
                                        <td class="text-center">84.0%</td>
                                        <td class="text-center"><span class="badge bg-success rounded-pill px-2-5">A</span></td>
                                    </tr>
                                    <tr class="table-light fw-bold">
                                        <td colspan="2" class="text-end text-navy">Aggregate:</td>
                                        <td class="text-center">350</td>
                                        <td class="text-center text-primary">297</td>
                                        <td class="text-center">84.9%</td>
                                        <td class="text-center"><span class="badge bg-primary rounded-pill px-3">Pass (A+)</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Modal Footer with Fast Login Actions -->
            <div class="modal-footer border-top bg-white p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="text-muted small">
                    <i class="bi bi-info-circle-fill text-primary me-1"></i> Log in to download assignments, upload solutions, or view full transcripts.
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('quick.login.student') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm d-inline-flex align-items-center">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Log In as Shakeela (Roll No 03)
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-semibold">
                        Standard Sign In
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================
     9. Teacher Portal Interactive Hub Modal (#teacherPortalModal)
     Faculty Profiles, Teaching Timetables, Attendance & Classes
     ======================================================== -->
<div class="modal fade" id="teacherPortalModal" tabindex="-1" aria-labelledby="teacherPortalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
            <!-- Modal Header -->
            <div class="modal-header border-0 bg-navy text-white p-4">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="GPI Emblem" class="rounded-circle bg-white p-1 shadow-sm" width="50" height="50">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-warning text-dark rounded-pill px-2-5 py-0-5 small fw-semibold">Faculty Portal</span>
                            <span class="badge bg-white bg-opacity-10 text-white-50 rounded-pill px-2 py-0-5 small">All Academic Departments</span>
                        </div>
                        <h4 class="modal-title fw-bold mb-0 text-white" id="teacherPortalModalLabel">Teacher &amp; Faculty Academic Center</h4>
                        <small class="text-white-50">Government Polytechnic Institute, Gilgit &bull; Teaching &amp; Mentorship Hub</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Sub-Navigation Pills -->
            <div class="bg-light border-bottom px-4 pt-3 pb-2">
                <ul class="nav nav-pills custom-portal-tabs gap-2 flex-nowrap overflow-x-auto pb-1" id="tpModalTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-pill px-3 py-1-5 fw-semibold small" id="tp-faculty-tab" data-bs-toggle="pill" data-bs-target="#tp-faculty" type="button" role="tab">
                            <i class="bi bi-people-fill me-1"></i> Teacher Profiles (22)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-3 py-1-5 fw-semibold small" id="tp-classes-tab" data-bs-toggle="pill" data-bs-target="#tp-classes" type="button" role="tab">
                            <i class="bi bi-journal-bookmark-fill me-1"></i> Assigned Courses
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-3 py-1-5 fw-semibold small" id="tp-attendance-tab" data-bs-toggle="pill" data-bs-target="#tp-attendance" type="button" role="tab">
                            <i class="bi bi-calendar-check me-1"></i> Mark Attendance
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-3 py-1-5 fw-semibold small" id="tp-tasks-tab" data-bs-toggle="pill" data-bs-target="#tp-tasks" type="button" role="tab">
                            <i class="bi bi-clipboard2-check me-1"></i> Assignments &amp; Grading
                        </button>
                    </li>
                </ul>
            </div>

            <!-- Modal Body Tab Content -->
            <div class="modal-body p-4 bg-light-subtle">
                <div class="tab-content" id="tpModalTabsContent">

                    <!-- TAB 1: TEACHER PROFILES DIRECTORY PREVIEW -->
                    <div class="tab-pane fade show active" id="tp-faculty" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="fw-bold text-navy mb-0">Academic Faculty &amp; Teacher Profiles</h5>
                                <small class="text-secondary">Certified instructors from CIT, Electrical, Civil &amp; Applied Sciences</small>
                            </div>
                            <a href="{{ route('faculty') }}" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold">
                                View Full Directory <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>

                        <div class="row g-3">
                            <!-- Teacher 1: Chand Safi (HOD CIT) -->
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border border-primary border-opacity-25 rounded-4 p-3 bg-white shadow-2xs">
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <div class="rounded-circle overflow-hidden border border-2 border-primary flex-shrink-0 bg-white" style="width: 48px; height: 48px;">
                                            <img src="{{ asset('images/faculty/chand_avatar.jpg') }}?v=1" alt="Chand Safi" class="w-100 h-100 object-fit-cover bg-white" style="object-position: center top;">
                                        </div>
                                        <div>
                                            <span class="badge bg-warning text-dark small fw-bold">HOD CIT</span>
                                            <h6 class="fw-bold text-navy mb-0">Chand Safi</h6>
                                            <small class="text-muted">AI/ML Engineer &bull; 15 Yrs Exp</small>
                                        </div>
                                    </div>
                                    <p class="text-secondary small mb-2">Specialization in AI &amp; Data Science (CIT-204, CIT-314, CIT-372, CIT-392)</p>
                                    <div class="border-top pt-2 mt-auto d-flex justify-content-between align-items-center small text-muted">
                                        <span><i class="bi bi-person-badge text-primary"></i> GPI-CIT-101</span>
                                        <a href="{{ route('faculty') }}" class="text-primary fw-semibold text-decoration-none">Profile <i class="bi bi-chevron-right"></i></a>
                                    </div>
                                </div>
                            </div>

                            <!-- Teacher 2: Inzamam -->
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border rounded-4 p-3 bg-white shadow-2xs">
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <div class="rounded-circle overflow-hidden border border-2 border-primary flex-shrink-0" style="width: 48px; height: 48px;">
                                            <img src="{{ asset('images/faculty/inzamam_avatar.jpg') }}?v=1" alt="Inzamam" class="w-100 h-100 object-fit-cover" style="object-position: center top;">
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-navy mb-0">Inzamam</h6>
                                            <small class="text-muted">BS Information Technology</small>
                                        </div>
                                    </div>
                                    <p class="text-secondary small mb-2">Instructor in CIT (CIT-324 DBMS &amp; Programming Lab)</p>
                                    <div class="border-top pt-2 mt-auto d-flex justify-content-between align-items-center small text-muted">
                                        <span><i class="bi bi-person-badge text-primary"></i> GPI-CIT-107</span>
                                        <a href="{{ route('faculty') }}" class="text-primary fw-semibold text-decoration-none">Profile <i class="bi bi-chevron-right"></i></a>
                                    </div>
                                </div>
                            </div>

                            <!-- Teacher 3: Tasnia -->
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border rounded-4 p-3 bg-white shadow-2xs">
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <div class="rounded-circle overflow-hidden border border-2 border-primary flex-shrink-0" style="width: 48px; height: 48px;">
                                            <img src="{{ asset('images/faculty/tasnia_avatar.jpg') }}?v=1" alt="Tasnia" class="w-100 h-100 object-fit-cover" style="object-position: center top;">
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-navy mb-0">Tasnia</h6>
                                            <small class="text-muted">BS Information Technology</small>
                                        </div>
                                    </div>
                                    <p class="text-secondary small mb-2">Instructor &bull; Comp-122 Apps &amp; CIT-212 Programming</p>
                                    <div class="border-top pt-2 mt-auto d-flex justify-content-between align-items-center small text-muted">
                                        <span><i class="bi bi-person-badge text-primary"></i> GPI-CIT-103</span>
                                        <a href="{{ route('faculty') }}" class="text-primary fw-semibold text-decoration-none">Profile <i class="bi bi-chevron-right"></i></a>
                                    </div>
                                </div>
                            </div>

                            <!-- Teacher 4: Hassaan Ahmed -->
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border rounded-4 p-3 bg-white shadow-2xs">
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <div class="rounded-circle overflow-hidden border border-2 border-warning bg-white" style="width: 48px; height: 48px;">
                                            <img src="{{ asset('images/faculty/hassaan_avatar.jpg') }}?v=1" alt="Hassaan Ahmed" class="w-100 h-100 object-fit-cover bg-white" style="object-position: center top;">
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-navy mb-0">Hassaan Ahmed</h6>
                                            <small class="text-muted">Electrical Technology</small>
                                        </div>
                                    </div>
                                    <p class="text-secondary small mb-2">Instructor (Principles of Electrical Engg, DLD Electrical, DLD CIT, IoT)</p>
                                    <div class="border-top pt-2 mt-auto d-flex justify-content-between align-items-center small text-muted">
                                        <span><i class="bi bi-person-badge text-warning"></i> GPI-ET-2</span>
                                        <a href="{{ route('faculty') }}" class="text-primary fw-semibold text-decoration-none">Profile <i class="bi bi-chevron-right"></i></a>
                                    </div>
                                </div>
                            </div>

                            <!-- Teacher 5: Qurban -->
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border rounded-4 p-3 bg-white shadow-2xs">
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold" style="width: 48px; height: 48px; background-color: #6366f1;">
                                            QU
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-navy mb-0">Qurban</h6>
                                            <small class="text-muted">M.Sc Applied Sciences</small>
                                        </div>
                                    </div>
                                    <p class="text-secondary small mb-2">Senior Instructor (General Sciences &amp; Allied Subjects)</p>
                                    <div class="border-top pt-2 mt-auto d-flex justify-content-between align-items-center small text-muted">
                                        <span><i class="bi bi-person-badge text-primary"></i> GPI-GEN-401</span>
                                        <a href="{{ route('faculty') }}" class="text-primary fw-semibold text-decoration-none">Profile <i class="bi bi-chevron-right"></i></a>
                                    </div>
                                </div>
                            </div>

                            <!-- Teacher 6: Tahir Abbas (Civil Dept) -->
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border rounded-4 p-3 bg-white shadow-2xs">
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <div class="rounded-circle overflow-hidden border border-2 border-success" style="width: 48px; height: 48px;">
                                            <img src="{{ asset('images/faculty/tahir_avatar.jpg') }}?v=1" alt="Tahir Abbas" class="w-100 h-100 object-fit-cover">
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-navy mb-0">Tahir Abbas</h6>
                                            <small class="text-muted">Instructor Civil Engg</small>
                                        </div>
                                    </div>
                                    <p class="text-secondary small mb-2">Instructor Civil Technology (CT-263, CT-313, CT-374)</p>
                                    <div class="border-top pt-2 mt-auto d-flex justify-content-between align-items-center small text-muted">
                                        <span><i class="bi bi-person-badge text-success"></i> GPI-CT-303</span>
                                        <a href="{{ route('faculty') }}" class="text-primary fw-semibold text-decoration-none">Profile <i class="bi bi-chevron-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-3">
                            <a href="{{ route('faculty') }}" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                                <i class="bi bi-grid-fill me-1"></i> View All 21 Faculty Profiles in Directory
                            </a>
                        </div>
                    </div>

                    <!-- TAB 2: ASSIGNED COURSES & SYLLABUS -->
                    <div class="tab-pane fade" id="tp-classes" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold text-navy mb-0">Diploma Courses &amp; Teaching Modules</h5>
                            <span class="badge bg-primary rounded-pill px-3 py-1">Active Term 2026</span>
                        </div>
                        <div class="table-responsive bg-white rounded-4 border shadow-2xs">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Course Code</th>
                                        <th>Subject Name</th>
                                        <th>Department &amp; Year</th>
                                        <th>Instructor</th>
                                        <th>Weekly Periods</th>
                                        <th>Room / Lab</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="badge bg-primary text-white fw-bold">CIT-314</span></td>
                                        <td class="fw-semibold text-navy">Web Development with PHP &amp; Laravel</td>
                                        <td>CIT &bull; 3rd Year</td>
                                        <td>Chand Safi &bull; Batool Zehra</td>
                                        <td>5 Periods / Week</td>
                                        <td>Software Center &bull; Lab 1</td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-primary text-white fw-bold">CIT-324</span></td>
                                        <td class="fw-semibold text-navy">Relational Database Management Systems</td>
                                        <td>CIT &bull; 3rd Year</td>
                                        <td>Inzamam &bull; Tasnia</td>
                                        <td>5 Periods / Week</td>
                                        <td>Database Lab &bull; Room 4</td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-primary text-white fw-bold">CIT-334</span></td>
                                        <td class="fw-semibold text-navy">Data Communication &amp; Computer Networks</td>
                                        <td>CIT &bull; 3rd Year</td>
                                        <td>Arifa Riaz</td>
                                        <td>5 Periods / Week</td>
                                        <td>Cisco Networking Lab</td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-warning text-dark fw-bold">ET-115</span></td>
                                        <td class="fw-semibold text-navy">Principles of Electrical Engineering</td>
                                        <td>Electrical &bull; 1st Year</td>
                                        <td>Hassaan Ahmed &bull; Adnan</td>
                                        <td>6 Periods / Week</td>
                                        <td>Electrical Workshop Hall 1</td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-success text-white fw-bold">Civil-104</span></td>
                                        <td class="fw-semibold text-navy">Civil Drafting &amp; Engineering Materials</td>
                                        <td>Civil &bull; 1st Year</td>
                                        <td>Jamil Hussain</td>
                                        <td>6 Periods / Week</td>
                                        <td>Drafting Hall &bull; Concrete Lab</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 3: ATTENDANCE MANAGEMENT -->
                    <div class="tab-pane fade" id="tp-attendance" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="fw-bold text-navy mb-0">Class Attendance Register</h5>
                                <small class="text-secondary">Mark daily student attendance for your assigned class</small>
                            </div>
                            <span class="badge bg-success rounded-pill px-3 py-1">Class: CIT 3rd Year</span>
                        </div>

                        <div class="card border rounded-4 p-3 bg-white mb-3 shadow-2xs">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="fw-bold text-navy">Subject: CIT-314 Web Development</span>
                                    <span class="badge bg-light text-dark border">Date: {{ date('M d, Y') }}</span>
                                </div>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-outline-success rounded-pill" onclick="document.querySelectorAll('.att-radio-p').forEach(r => r.checked = true);">
                                        <i class="bi bi-check-all"></i> Mark All Present
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive bg-white rounded-4 border shadow-2xs">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Roll No</th>
                                        <th>Student Name</th>
                                        <th>Registration</th>
                                        <th>Status</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="fw-bold text-primary">03</td>
                                        <td class="fw-semibold text-navy">Shakeela</td>
                                        <td>GPI-CIT-2024-003</td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <input type="radio" class="btn-check att-radio-p" name="att_03" id="att_03_p" checked>
                                                <label class="btn btn-outline-success" for="att_03_p">Present</label>
                                                <input type="radio" class="btn-check" name="att_03" id="att_03_a">
                                                <label class="btn btn-outline-danger" for="att_03_a">Absent</label>
                                                <input type="radio" class="btn-check" name="att_03" id="att_03_l">
                                                <label class="btn btn-outline-warning" for="att_03_l">Leave</label>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control form-control-sm" placeholder="Regular attendance" value="Regular"></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-primary">05</td>
                                        <td class="fw-semibold text-navy">Ali Ahmed</td>
                                        <td>GPI-ET-2024-005</td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <input type="radio" class="btn-check att-radio-p" name="att_05" id="att_05_p" checked>
                                                <label class="btn btn-outline-success" for="att_05_p">Present</label>
                                                <input type="radio" class="btn-check" name="att_05" id="att_05_a">
                                                <label class="btn btn-outline-danger" for="att_05_a">Absent</label>
                                                <input type="radio" class="btn-check" name="att_05" id="att_05_l">
                                                <label class="btn btn-outline-warning" for="att_05_l">Leave</label>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control form-control-sm" placeholder="Regular attendance" value="Regular"></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-primary">07</td>
                                        <td class="fw-semibold text-navy">Fatima Zahra</td>
                                        <td>GPI-CT-2024-007</td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <input type="radio" class="btn-check att-radio-p" name="att_07" id="att_07_p" checked>
                                                <label class="btn btn-outline-success" for="att_07_p">Present</label>
                                                <input type="radio" class="btn-check" name="att_07" id="att_07_a">
                                                <label class="btn btn-outline-danger" for="att_07_a">Absent</label>
                                                <input type="radio" class="btn-check" name="att_07" id="att_07_l">
                                                <label class="btn btn-outline-warning" for="att_07_l">Leave</label>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control form-control-sm" placeholder="Regular attendance" value="Lab Practical"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 4: ASSIGNMENTS & TASKS -->
                    <div class="tab-pane fade" id="tp-tasks" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold text-navy mb-0">Manage Course Assignments</h5>
                            <button class="btn btn-sm btn-primary rounded-pill px-3" onclick="alert('Creating new assignment modal...')">
                                <i class="bi bi-plus-circle me-1"></i> Create New Assignment
                            </button>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="card p-3 rounded-4 border bg-white shadow-2xs h-100">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary text-white">CIT-314</span>
                                        <span class="badge bg-success-subtle text-success">Active Submissions</span>
                                    </div>
                                    <h6 class="fw-bold text-navy mb-1">Laravel REST APIs &amp; Blade Architecture</h6>
                                    <small class="text-muted d-block mb-2">Due Date: Dec 05, 2026 &bull; Total Submissions: 28/30</small>
                                    <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center small">
                                        <span class="text-primary fw-semibold">Pending Review: 3</span>
                                        <button class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="alert('Opening submission review...')">Grade Submissions</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card p-3 rounded-4 border bg-white shadow-2xs h-100">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary text-white">CIT-324</span>
                                        <span class="badge bg-success-subtle text-success">Active Submissions</span>
                                    </div>
                                    <h6 class="fw-bold text-navy mb-1">Database 3NF Normalization &amp; Queries</h6>
                                    <small class="text-muted d-block mb-2">Due Date: Dec 08, 2026 &bull; Total Submissions: 25/30</small>
                                    <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center small">
                                        <span class="text-primary fw-semibold">Pending Review: 5</span>
                                        <button class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="alert('Opening submission review...')">Grade Submissions</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Modal Footer with Fast Login Actions -->
            <div class="modal-footer border-top bg-white p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="text-muted small">
                    <i class="bi bi-person-workspace text-primary me-1"></i> Faculty members can manage attendance, update syllabus, and grade assignments.
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('quick.login.teacher') }}" class="btn btn-warning rounded-pill px-4 py-2 fw-semibold text-dark shadow-sm d-inline-flex align-items-center">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Log In as Chand Safi (Teacher)
                    </a>
                    <a href="{{ route('faculty') }}" class="btn btn-outline-primary rounded-pill px-3 py-2 fw-semibold">
                        View All Faculty
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-semibold">
                        Sign In
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
