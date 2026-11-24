<section id="departments" class="py-5 bg-white position-relative">
    <div class="container-xl py-3">
        <!-- Section Header with Lines -->
        <div class="text-center mb-5">
            <div class="d-flex align-items-center justify-content-center gap-3 mb-2">
                <span class="section-divider-line d-none d-sm-block"></span>
                <h2 class="fw-bold text-navy section-title mb-0">Our Technologies &amp; Departments</h2>
                <span class="section-divider-line d-none d-sm-block"></span>
            </div>
            <p class="text-secondary fs-6 mb-0">Explore our <strong class="text-dark">3-Year Diploma Programs (DAE)</strong> &bull; Click any technology to view its <strong>3 Year Classes</strong></p>
        </div>

        <!-- 3 Department Cards -->
        <div class="row g-4 justify-content-center mb-4">
            <!-- Card 1: CIT -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 department-card border rounded-4 p-4 position-relative shadow-xs transition-hover active-tech-card" 
                     id="techDeptCard_cit" 
                     onclick="switchTechnology('cit')" 
                     role="button" 
                     tabindex="0"
                     style="cursor: pointer;">
                    <div class="d-flex align-items-start gap-3">
                        <div class="dept-icon-box bg-primary-subtle text-primary rounded-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 58px; height: 58px;">
                            <i class="bi bi-laptop fs-3"></i>
                        </div>
                        <div class="dept-content flex-grow-1 pe-4">
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-2-5 py-1 small fw-semibold mb-2">3-Year DAE</span>
                            <h5 class="fw-bold text-navy dept-title mb-2">
                                Computer Information Technology (CIT)
                            </h5>
                            <p class="text-secondary small mb-3">Software engineering, relational databases, web development, and digital computing.</p>
                            <div class="d-flex align-items-center justify-content-between mt-auto">
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-2-5 py-1 small fw-semibold">
                                    <i class="bi bi-cursor-fill me-1"></i> View 3 Classes
                                </span>
                                <a href="{{ route('department.cit') }}" class="small fw-semibold text-primary text-decoration-none" onclick="event.stopPropagation();">
                                    Details &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="dept-arrow-btn position-absolute bottom-0 end-0 m-3">
                        <span class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center p-0 shadow-sm" style="width: 36px; height: 36px;" title="View CIT Classes">
                            <i class="bi bi-arrow-right fs-6"></i>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Card 2: Electrical Technology -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 department-card border rounded-4 p-4 position-relative shadow-xs transition-hover" 
                     id="techDeptCard_electrical" 
                     onclick="switchTechnology('electrical')" 
                     role="button" 
                     tabindex="0"
                     style="cursor: pointer;">
                    <div class="d-flex align-items-start gap-3">
                        <div class="dept-icon-box bg-warning-subtle text-warning rounded-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 58px; height: 58px;">
                            <i class="bi bi-lightning-charge-fill fs-3"></i>
                        </div>
                        <div class="dept-content flex-grow-1 pe-4">
                            <span class="badge bg-warning-subtle text-dark rounded-pill px-2-5 py-1 small fw-semibold mb-2">3-Year DAE</span>
                            <h5 class="fw-bold text-navy dept-title mb-2">
                                Electrical Technology
                            </h5>
                            <p class="text-secondary small mb-3">Power systems, industrial electronics, circuit automation, and power transmission engineering.</p>
                            <div class="d-flex align-items-center justify-content-between mt-auto">
                                <span class="badge bg-warning-subtle text-dark rounded-pill px-2-5 py-1 small fw-semibold">
                                    <i class="bi bi-cursor-fill me-1"></i> View 3 Classes
                                </span>
                                <a href="{{ route('department.electrical') }}" class="small fw-semibold text-warning text-decoration-none" onclick="event.stopPropagation();">
                                    Details &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="dept-arrow-btn position-absolute bottom-0 end-0 m-3">
                        <span class="btn btn-warning rounded-circle d-flex align-items-center justify-content-center p-0 shadow-sm text-dark" style="width: 36px; height: 36px;" title="View Electrical Classes">
                            <i class="bi bi-arrow-right fs-6"></i>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Card 3: Civil Technology -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 department-card border rounded-4 p-4 position-relative shadow-xs transition-hover" 
                     id="techDeptCard_civil" 
                     onclick="switchTechnology('civil')" 
                     role="button" 
                     tabindex="0"
                     style="cursor: pointer;">
                    <div class="d-flex align-items-start gap-3">
                        <div class="dept-icon-box bg-success-subtle text-success rounded-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 58px; height: 58px;">
                            <i class="bi bi-buildings-fill fs-3"></i>
                        </div>
                        <div class="dept-content flex-grow-1 pe-4">
                            <span class="badge bg-success-subtle text-success rounded-pill px-2-5 py-1 small fw-semibold mb-2">3-Year DAE</span>
                            <h5 class="fw-bold text-navy dept-title mb-2">
                                Civil Technology
                            </h5>
                            <p class="text-secondary small mb-3">Structural design, land surveying, highway construction, and geotechnical mechanics.</p>
                            <div class="d-flex align-items-center justify-content-between mt-auto">
                                <span class="badge bg-success-subtle text-success rounded-pill px-2-5 py-1 small fw-semibold">
                                    <i class="bi bi-cursor-fill me-1"></i> View 3 Classes
                                </span>
                                <a href="{{ route('department.civil') }}" class="small fw-semibold text-success text-decoration-none" onclick="event.stopPropagation();">
                                    Details &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="dept-arrow-btn position-absolute bottom-0 end-0 m-3">
                        <span class="btn btn-success rounded-circle d-flex align-items-center justify-content-center p-0 shadow-sm text-white" style="width: 36px; height: 36px;" title="View Civil Classes">
                            <i class="bi bi-arrow-right fs-6"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dynamic 3 Classes Box (Appears whenever user clicks on CIT, Civil, or Electrical) -->
        <div id="techClassesWrapper" class="mt-4 p-4 p-lg-5 rounded-4 bg-light-subtle border border-2 border-primary-subtle shadow-sm position-relative">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
                <div>
                    <span class="badge bg-primary text-white rounded-pill px-3 py-1-5 mb-2" id="techBadgeHeader">
                        <i class="bi bi-laptop me-1"></i> Computer Information Technology (CIT)
                    </span>
                    <h3 class="fw-bold text-navy mb-1" id="techHeadingTitle">
                        3 Classes in CIT Technology
                    </h3>
                    <p class="text-secondary small mb-0" id="techSubtitleDesc">
                        Select a class below to explore subjects or register directly into this academic year.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small fw-semibold">Switch Technology:</span>
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold active" id="btnSwitch_cit" onclick="switchTechnology('cit')">CIT</button>
                    <button type="button" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3 fw-semibold" id="btnSwitch_electrical" onclick="switchTechnology('electrical')">Electrical</button>
                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold" id="btnSwitch_civil" onclick="switchTechnology('civil')">Civil</button>
                </div>
            </div>

            <!-- The 3 Classes Cards (Dynamic injected via JS) -->
            <div class="row g-4" id="techClassesCardsGrid">
                <!-- Javascript will inject 3 class cards here -->
            </div>
        </div>
    </div>
</section>

<style>
    .active-tech-card {
        border-color: #0d6efd !important;
        box-shadow: 0 8px 24px -4px rgba(13, 110, 253, 0.22) !important;
        background-color: #f8fbff !important;
        transform: translateY(-4px);
    }
    .class-box-card {
        border-radius: 1.25rem;
        transition: all 0.25s ease;
        background: #ffffff;
    }
    .class-box-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px -6px rgba(13, 110, 253, 0.15) !important;
    }
</style>

<script>
    const technologiesData = {
        cit: {
            id: 1,
            name: 'Computer Information Technology (CIT)',
            icon: 'bi-laptop',
            theme: 'primary',
            badgeClass: 'bg-primary text-white',
            borderClass: 'border-primary',
            classes: [
                {
                    year: '1st Year',
                    stage: 'First Year DAE',
                    code: 'CIT-Year-1',
                    summary: 'Fundamental computing principles, structured problem solving, and electrical hardware concepts.',
                    subjects: ['Computer Applications & Office Automation', 'Programming in C / C++', 'Applied Physics & Mathematics-I', 'Basic Electronics & Logic Design'],
                    features: ['Beginner Friendly', 'Lab Practicals (50%)', 'Foundation Phase']
                },
                {
                    year: '2nd Year',
                    stage: 'Second Year DAE',
                    code: 'CIT-Year-2',
                    summary: 'Object-oriented programming paradigms, relational database architectures, and digital systems.',
                    subjects: ['Object Oriented Programming (OOP)', 'Data Structures & Algorithms', 'Relational Database Management (RDBMS)', 'Operating Systems & System Architecture'],
                    features: ['Core Coding Skills', 'Database Design', 'Intermediate Level']
                },
                {
                    year: '3rd Year',
                    stage: 'Final Year DAE',
                    code: 'CIT-Year-3',
                    summary: 'Advanced full-stack web applications, internet routing, cybersecurity, and final capstone project.',
                    subjects: ['Web Development with PHP & Laravel (CIT-314)', 'Database Management Systems (CIT-324)', 'Network Administration & Security (CIT-334)', 'Final Year Project - LMS Implementation (CIT-344)'],
                    features: ['Industry Ready', 'PHP & Laravel Project', 'Board Degree Certification']
                }
            ]
        },
        electrical: {
            id: 2,
            name: 'Electrical Technology',
            icon: 'bi-lightning-charge-fill',
            theme: 'warning',
            badgeClass: 'bg-warning text-dark',
            borderClass: 'border-warning',
            classes: [
                {
                    year: '1st Year',
                    stage: 'First Year DAE',
                    code: 'ET-Year-1',
                    summary: 'Fundamentals of direct current circuits, electrical wiring systems, and workshop measurements.',
                    subjects: ['Principles of Electrical Engineering (ET-115)', 'Basic Electronics (ET-125)', 'Electrical Wiring & Workshop Practice (ET-146)', 'Applied Mathematics & Chemistry (Gen-111)'],
                    features: ['Safety & Tool Handling', 'Circuits Lab', 'Fundamental Concepts']
                },
                {
                    year: '2nd Year',
                    stage: 'Second Year DAE',
                    code: 'ET-Year-2',
                    summary: 'Alternating current machines, transformers, electrical measuring instruments, and PCB electronics.',
                    subjects: ['AC Machines & Alternators (ET-213)', 'Electrical Instruments & Measurements (ET-223)', 'Industrial Electronics (ET-233)', 'Circuit Analysis & Line Networks (ET-242)'],
                    features: ['Motor Lab Training', 'Transformer Testing', 'Intermediate Specialization']
                },
                {
                    year: '3rd Year',
                    stage: 'Final Year DAE',
                    code: 'ET-Year-3',
                    summary: 'Power generation plants, high voltage switchgear protection, automation with PLCs, and capstone project.',
                    subjects: ['Power Generation, Transmission & Distribution (ET-313)', 'Switchgear & Protective Relays (ET-323)', 'Industrial Automation & PLC Control (ET-332)', 'Final Year Electrical Engineering Project (ET-364)'],
                    features: ['Industrial Grids', 'PLC Automation', 'High Voltage Certification']
                }
            ]
        },
        civil: {
            id: 3,
            name: 'Civil Technology',
            icon: 'bi-buildings-fill',
            theme: 'success',
            badgeClass: 'bg-success text-white',
            borderClass: 'border-success',
            classes: [
                {
                    year: '1st Year',
                    stage: 'First Year DAE',
                    code: 'CT-Year-1',
                    summary: 'Introduction to civil drafting, land topography surveying with optical chains, and building materials.',
                    subjects: ['Civil Engineering Drawing (CT-114)', 'Elementary Land Surveying (CT-123)', 'Building Construction & Materials (CT-133)', 'Applied Mechanics & Mathematics (Gen-111)'],
                    features: ['Drafting Studio', 'Chain Surveying Fieldwork', 'Materials Testing']
                },
                {
                    year: '2nd Year',
                    stage: 'Second Year DAE',
                    code: 'CT-Year-2',
                    summary: 'Digital total station surveying, quantity take-offs, concrete mix designs, and public health piping.',
                    subjects: ['Advanced Theodolite & Total Station Surveying (CT-214)', 'Quantity Surveying & Cost Estimation (CT-223)', 'Concrete Technology & Masonry (CT-233)', 'Water Supply & Public Health Engineering (CT-242)'],
                    features: ['Total Station Lab', 'Cost Estimation', 'Concrete Stress Tests']
                },
                {
                    year: '3rd Year',
                    stage: 'Final Year DAE',
                    code: 'CT-Year-3',
                    summary: 'Structural reinforced concrete design, transportation highways, fluid hydraulics, and structural FYP.',
                    subjects: ['Reinforced Concrete Design & Steel Structures (CT-314)', 'Highways & Transportation Engineering (CT-323)', 'Hydraulics & Irrigation Engineering (CT-333)', 'Civil Project & Structural Modeling (CT-354)'],
                    features: ['CAD Structural Modeling', 'Highway Design', 'Final Board Diploma']
                }
            ]
        }
    };

    function switchTechnology(techKey) {
        const data = technologiesData[techKey];
        if (!data) return;

        // 1. Highlight clicked card
        document.querySelectorAll('.department-card').forEach(el => el.classList.remove('active-tech-card'));
        const activeCard = document.getElementById('techDeptCard_' + techKey);
        if (activeCard) activeCard.classList.add('active-tech-card');

        // 2. Update switch buttons
        ['cit', 'electrical', 'civil'].forEach(k => {
            const btn = document.getElementById('btnSwitch_' + k);
            if (btn) {
                if (k === techKey) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            }
        });

        // 3. Update header
        const badgeHeader = document.getElementById('techBadgeHeader');
        const headingTitle = document.getElementById('techHeadingTitle');
        const subtitleDesc = document.getElementById('techSubtitleDesc');

        if (badgeHeader) {
            badgeHeader.className = `badge ${data.badgeClass} rounded-pill px-3 py-1-5 mb-2`;
            badgeHeader.innerHTML = `<i class="bi ${data.icon} me-1"></i> ${data.name}`;
        }
        if (headingTitle) {
            headingTitle.textContent = `3 Classes in ${data.name}`;
        }
        if (subtitleDesc) {
            subtitleDesc.innerHTML = `Explore curriculum, core subjects, and enrol directly in <strong>1st Year, 2nd Year, or 3rd Year</strong> for ${data.name}.`;
        }

        // 4. Render 3 Classes
        const container = document.getElementById('techClassesCardsGrid');
        if (!container) return;

        let html = '';
        data.classes.forEach(c => {
            const registerUrl = `{{ route('register') }}?dept=${data.id}&year=${encodeURIComponent(c.year)}`;
            html += `
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 class-box-card border border-2 shadow-sm p-4 position-relative d-flex flex-column">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge ${data.badgeClass} rounded-pill px-3 py-1 small fw-semibold">
                                ${c.stage}
                            </span>
                            <span class="badge bg-light text-secondary border small">
                                3 Terms
                            </span>
                        </div>

                        <h4 class="fw-bold text-navy mb-1">${c.year}</h4>
                        <small class="text-primary fw-semibold mb-3 d-block">${data.name}</small>

                        <p class="text-secondary small mb-3 leading-relaxed">
                            ${c.summary}
                        </p>

                        <div class="mb-3">
                            <h6 class="fw-bold text-navy small mb-2"><i class="bi bi-book-half text-primary me-1"></i> Key Subjects:</h6>
                            <ul class="list-unstyled small text-secondary mb-0">
                                ${c.subjects.map(s => `<li class="mb-1 d-flex align-items-start"><i class="bi bi-check2-circle text-primary me-2 mt-1"></i><span>${s}</span></li>`).join('')}
                            </ul>
                        </div>

                        <div class="d-flex flex-wrap gap-1 mb-4">
                            ${c.features.map(f => `<span class="badge bg-light text-dark border rounded-pill px-2 py-1" style="font-size: 0.68rem;">${f}</span>`).join('')}
                        </div>

                        <div class="mt-auto pt-3 border-top">
                            <a href="${registerUrl}" class="btn btn-${data.theme === 'warning' ? 'warning text-dark' : 'primary'} w-100 rounded-pill py-2 fw-semibold d-flex align-items-center justify-content-center shadow-xs">
                                <span>Register in ${c.year}</span>
                                <i class="bi bi-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
    }

    // Auto load CIT 3 classes on page load
    document.addEventListener('DOMContentLoaded', function () {
        switchTechnology('cit');
    });
</script>

