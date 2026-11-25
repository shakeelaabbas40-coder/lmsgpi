<!-- ========================================================
     GPI LMS Interactive Modals
     Timetable, Date Sheet, Events, Support, Video, Notices, FAQs
     ======================================================== -->

<!-- 1. Timetable Modal -->
<div class="modal fade" id="timetableModal" tabindex="-1" aria-labelledby="timetableModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 bg-primary text-white p-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white bg-opacity-20 rounded-circle p-2 fs-4 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="timetableModalLabel">Weekly Academic Timetable</h5>
                        <small class="text-white-50">DAE Session 2024-2026 &bull; Government Polytechnic Institute, Gilgit</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <ul class="nav nav-pills mb-3 gap-2" id="ttTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active rounded-pill px-3 py-1-5 fw-semibold" id="tt-cit-tab" data-bs-toggle="pill" data-bs-target="#tt-cit" type="button">CIT Department</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link rounded-pill px-3 py-1-5 fw-semibold" id="tt-et-tab" data-bs-toggle="pill" data-bs-target="#tt-et" type="button">Electrical Dept</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link rounded-pill px-3 py-1-5 fw-semibold" id="tt-ct-tab" data-bs-toggle="pill" data-bs-target="#tt-ct" type="button">Civil Dept</button>
                    </li>
                </ul>
                <div class="tab-content" id="ttTabsContent">
                    <div class="tab-pane fade show active" id="tt-cit">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle small mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Day</th>
                                        <th>08:30 - 09:45 AM</th>
                                        <th>09:45 - 11:00 AM</th>
                                        <th>11:15 - 12:30 PM</th>
                                        <th>12:30 - 01:45 PM</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="fw-bold text-navy">Monday</td>
                                        <td><strong>CIT-314:</strong> Web Dev<br><small class="text-muted">Lab 1 (Ms. Chand Safi)</small></td>
                                        <td><strong>CIT-324:</strong> DBMS<br><small class="text-muted">Room 4 (Hasan Dar)</small></td>
                                        <td><strong>CIT-334:</strong> Networks<br><small class="text-muted">Hardware Lab</small></td>
                                        <td><strong>CIT-344:</strong> FYP Project Lab<br><small class="text-muted">Software Center</small></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-navy">Tuesday</td>
                                        <td><strong>CIT-324:</strong> SQL Lab<br><small class="text-muted">Computer Lab 2</small></td>
                                        <td><strong>CIT-314:</strong> PHP &amp; Laravel<br><small class="text-muted">Room 4</small></td>
                                        <td><strong>Gen-311:</strong> Management<br><small class="text-muted">Room 2</small></td>
                                        <td><strong>CIT-334:</strong> Routing Practical<br><small class="text-muted">Cisco Lab</small></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-navy">Wednesday</td>
                                        <td><strong>CIT-334:</strong> Cyber Security<br><small class="text-muted">Room 4</small></td>
                                        <td><strong>CIT-314:</strong> Web Lab<br><small class="text-muted">Lab 1</small></td>
                                        <td><strong>CIT-344:</strong> Project Review<br><small class="text-muted">Seminar Hall</small></td>
                                        <td><strong>Lib:</strong> Library Study<br><small class="text-muted">Digital Library</small></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-navy">Thursday</td>
                                        <td><strong>CIT-314:</strong> REST APIs<br><small class="text-muted">Lab 1</small></td>
                                        <td><strong>CIT-324:</strong> Database Tuning<br><small class="text-muted">Room 4</small></td>
                                        <td><strong>CIT-334:</strong> Network Security<br><small class="text-muted">Room 4</small></td>
                                        <td><strong>Sports:</strong> Physical Training<br><small class="text-muted">Grounds</small></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-navy">Friday</td>
                                        <td colspan="2"><strong>CIT-344:</strong> Capstone Prototype Lab (08:30 - 11:30 AM)<br><small class="text-muted">Supervisors: Ms. Chand Safi &amp; Hasan Dar</small></td>
                                        <td colspan="2"><strong>Juma Prayer Break &amp; Technical Seminar</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tt-et">
                        <div class="alert alert-warning-subtle text-dark border small p-3 rounded-3 mb-0">
                            <strong><i class="bi bi-lightning-charge-fill text-warning me-1"></i> Electrical Technology Timetable:</strong>
                            Daily power lab practicals, AC Machines (08:30 AM), Switchgear Testing (10:00 AM) and Industrial PLC Automation (11:30 AM) in Electrical Workshop Hall 1.
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tt-ct">
                        <div class="alert alert-success-subtle text-dark border small p-3 rounded-3 mb-0">
                            <strong><i class="bi bi-buildings-fill text-success me-1"></i> Civil Technology Timetable:</strong>
                            Field Survey Total Station (08:30 AM Outdoor Campus), Concrete Compression Lab (10:30 AM), CAD Structural Drafting (12:00 PM).
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light p-3">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary rounded-pill px-4" onclick="window.print()"><i class="bi bi-printer me-1"></i> Print Timetable</button>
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

<!-- 5. Watch Video Modal -->
<div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg bg-navy text-white overflow-hidden">
            <div class="modal-header border-0 p-3 pb-0">
                <h6 class="modal-title fw-bold text-white" id="videoModalLabel">
                    <i class="bi bi-play-circle-fill text-primary me-2"></i> Campus Video Tour &bull; GPI Gilgit
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="position-relative rounded-4 overflow-hidden shadow-sm mb-3 bg-black" style="min-height: 340px; display: flex; align-items: center; justify-content: center; background: url('{{ asset('images/gpi-campus-panorama.jpg') }}') center/cover no-repeat;">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-black bg-opacity-50"></div>
                    <div class="position-relative z-1 text-center p-4">
                        <div class="bg-primary text-white rounded-circle p-4 fs-1 d-inline-flex align-items-center justify-content-center shadow-lg mb-3" style="width: 80px; height: 80px; cursor: pointer;" onclick="alert('Playing campus documentary video...')">
                            <i class="bi bi-play-fill"></i>
                        </div>
                        <h4 class="fw-bold text-white mb-1">Government Polytechnic Institute, Gilgit</h4>
                        <p class="text-white-50 small mb-0">Empowering Gilgit-Baltistan with Technical Skills, Modern Computer Labs, and Industry Certifications.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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
                        <p class="text-secondary small mb-0">Project Supervisor Ms. Chand Safi and Co-Supervisor Hasan Dar will conduct project reviews on Wednesday in Lab 1.</p>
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
