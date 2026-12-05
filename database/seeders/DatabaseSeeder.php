<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Exam;
use App\Models\Mark;
use App\Models\Notice;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherCertification;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with complete GPI Gilgit data.
     * All 3 Technologies (CIT, Electrical, Civil) & 3 Classes (1st, 2nd, 3rd Year).
     */
    public function run(): void
    {
        // =========================================================
        // 1. DEPARTMENTS (3 Technologies: CIT, Electrical, Civil)
        // =========================================================
        $citDept = Department::updateOrCreate(
            ['code' => 'CIT'],
            [
                'name' => 'Computer Information Technology (CIT)',
                'description' => 'Software engineering, database architecture, web development, networking, and digital computing.',
                'duration_years' => 3,
            ]
        );

        $etDept = Department::updateOrCreate(
            ['code' => 'ET'],
            [
                'name' => 'Electrical Technology',
                'description' => 'Power systems, electrical circuits, electronics, PLC automation, and power transmission.',
                'duration_years' => 3,
            ]
        );

        $ctDept = Department::updateOrCreate(
            ['code' => 'CT'],
            [
                'name' => 'Civil Technology',
                'description' => 'Surveying, concrete design, structural analysis, construction management, and highway engineering.',
                'duration_years' => 3,
            ]
        );

        $genDept = Department::updateOrCreate(
            ['code' => 'GEN'],
            [
                'name' => 'General Studies & Applied Sciences',
                'description' => 'Applied Mathematics, Applied Physics, Chemistry, English Communication, Islamiat, and General Computing.',
                'duration_years' => 3,
            ]
        );

        // =========================================================
        // 2. ADMINISTRATOR & PRINCIPAL USERS
        // =========================================================
        $admin = User::updateOrCreate(
            ['email' => 'admin@gpi.edu.pk'],
            [
                'name' => 'admin',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
                'phone' => '05811-922317',
                'status' => 'active',
            ]
        );

        $principalUser = User::updateOrCreate(
            ['email' => 'principal@gpi.edu.pk'],
            [
                'name' => 'Engr. Syed Shabi Hassan',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '05811-922317',
                'status' => 'active',
            ]
        );

        $principalTeacher = Teacher::updateOrCreate(
            ['user_id' => $principalUser->id],
            [
                'department_id' => null,
                'employee_id' => 'GPI-PRIN-001',
                'designation' => 'Principal / Head of Institute',
                'qualification' => 'Engineering & Institutional Management',
            ]
        );

        // =========================================================
        // 3. FACULTY & TEACHERS (Department-Separated Rosters)
        // =========================================================
        // CIT Teachers (ONLY 4: Chand Safi, Batool Zahra, Tasnia, Inzamam)
        $teacherUser1 = User::updateOrCreate(
            ['email' => 'chand.safi@gpi.edu.pk'],
            [
                'name' => 'Chand Safi',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '+92 335 0058063',
                'status' => 'active',
            ]
        );
        $teacher1 = Teacher::updateOrCreate(
            ['user_id' => $teacherUser1->id],
            [
                'department_id' => $citDept->id,
                'employee_id' => 'GPI-CIT-101',
                'designation' => 'HOD CIT • AI/ML Engineer',
                'qualification' => 'MS Computer Science (KIU, 2022–2026) • BS-Hons Telecommunication & Networking (COMSATS, 2005–2009)',
                'specialization' => 'AI & Data Science',
                'experience' => '15 years of experience in teaching & training (Data Mining Principles at KIU; AI & Data Science at NUST)',
                'office' => 'HOD Office, Software Center & Lab 1',
                'bio' => 'Dedicated to leveraging expertise in machine learning, data analysis, and deep learning to drive academic innovation and excellence across CIT.',
                'skills' => 'Python, SQL, Web Development, Tableau, Pandas, Power BI, Transformers, TabNet, CNNs, YOLOv5, YOLOv8, RNN, LSTM, ANN, Google Colab, Jupyter Notebook, Roboflow, VS Code',
                'projects' => '1. Road Detection in Gilgit-Baltistan Using YOLOv5 & YOLOv8 | 2. Expression Classification from Facial Images (CNN) | 3. Landslide Susceptibility Mapping Using Deep Learning (Hunza) | 4. NLP Chatbot for Doctor Appointments (RAG)',
                'linkedin_url' => 'https://www.linkedin.com/in/chand-safi',
                'github_url' => 'https://github.com/chandsafi',
                'photo_path' => 'images/faculty/chand_avatar.jpg',
            ]
        );

        foreach ([
            ['title' => 'AI and Machine Learning Boot Camp', 'issuing_organization' => 'KIUIPD', 'issue_year' => '2024'],
            ['title' => 'Data Science and AI', 'issuing_organization' => 'NUST', 'issue_year' => '2024'],
            ['title' => 'Google Data Analytics', 'issuing_organization' => 'Coursera', 'issue_year' => '2024'],
            ['title' => 'Deep Learning and AI', 'issuing_organization' => 'Coursera', 'issue_year' => '2024'],
            ['title' => 'Foundations of Project Management', 'issuing_organization' => 'Coursera', 'issue_year' => '2024'],
        ] as $certItem) {
            TeacherCertification::updateOrCreate(
                ['teacher_id' => $teacher1->id, 'title' => $certItem['title']],
                ['issuing_organization' => $certItem['issuing_organization'], 'issue_year' => $certItem['issue_year']]
            );
        }

        $teacherUserTasnia = User::updateOrCreate(
            ['email' => 'tasnia@gpi.edu.pk'],
            [
                'name' => 'Syeda Tasnia Zahra',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0345-2233441',
                'status' => 'active',
            ]
        );
        $teacherTasnia = Teacher::updateOrCreate(
            ['user_id' => $teacherUserTasnia->id],
            [
                'department_id' => $citDept->id,
                'employee_id' => 'GPI-CIT-103',
                'designation' => 'Instructor in Computer Science',
                'qualification' => 'BS Information Technology',
                'photo_path' => 'images/faculty/tasnia_avatar.jpg',
            ]
        );

        $teacherUserBatool = User::updateOrCreate(
            ['email' => 'batoolzehra1322@gmail.com'],
            [
                'name' => 'Batool Zehra',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0316-48990342',
                'status' => 'active',
            ]
        );
        $teacherBatool = Teacher::updateOrCreate(
            ['user_id' => $teacherUserBatool->id],
            [
                'department_id' => $citDept->id,
                'employee_id' => 'GPI-CIT-104',
                'designation' => 'IT Faculty (CIT) • Web & ICT Instructor',
                'qualification' => 'BS Software Engineering (KIU, 2019–2023, CGPA 3.68) • F.Sc Pre-Engineering (76%)',
                'specialization' => 'Software Engineering, Web Development, E-Commerce & ICT',
                'experience' => 'IT Faculty (Contractual), GPI Gilgit (Oct 2024–Present) • E-Commerce Assistant (2023) • Junior Web Developer, KIU (2022) • Primary School Teacher, The City Grammar School (2016–2017)',
                'office' => 'Software Center & Room 3',
                'bio' => 'Highly motivated Software Engineering graduate (KIU, CGPA 3.68) and IT Faculty instructor at GPI Gilgit-Baltistan with strong skills in programming, web development, Software Applications, ICT, MS Office, databases, and e-commerce platform management. Languages: Urdu (Fluent), Brushaski (Native), English (Basic).',
                'skills' => 'Web Development, E-Commerce, Digital Marketing, Programming, Software Applications & ICT, MS Office, Databases, Payment Gateway Integration, Inventory & Sales Analysis, Software Testing / QA (British Council)',
                'projects' => '1. DAE-IT Lectures & Practical Labs (Software Applications, ICT, MS Office, Coding & Databases) at GPI Gilgit | 2. E-Commerce Platform Setup, Product Listing & Payment Gateway Integration (2023) | 3. Web Development Projects at KIU (2022)',
                'subjects_text' => 'CIT-103 (Computing & ICT), CIT-222 & CIT-293 (2nd Year), CIT-314 & CIT-381 (Web Dev & Apps), Software Applications, Coding & Databases',
                'schedule_text' => 'Computer-1st, 2nd & 3rd Year (Mon-Sat)',
            ]
        );

        $teacherUserInzimam = User::updateOrCreate(
            ['email' => 'inzimam@gpi.edu.pk'],
            [
                'name' => 'Inzamam',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0345-6677885',
                'status' => 'active',
            ]
        );
        $teacherInzimam = Teacher::updateOrCreate(
            ['user_id' => $teacherUserInzimam->id],
            [
                'department_id' => $citDept->id,
                'employee_id' => 'GPI-CIT-107',
                'designation' => 'Instructor in CIT',
                'qualification' => 'BS Information Technology',
                'photo_path' => 'images/faculty/inzamam_avatar.jpg',
            ]
        );

        // Electrical Technology Teachers (ONLY 5: Hassaan Ahmed, Adnan Hussain, Abdul Hadi, Iqbal Haider, Saqlain)
        $teacherUser2 = User::updateOrCreate(
            ['email' => 'hassaan.et@gpi.edu.pk'],
            [
                'name' => 'Hassaan Ahmed',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0346-7654321',
                'status' => 'active',
            ]
        );
        $teacher2 = Teacher::updateOrCreate(
            ['user_id' => $teacherUser2->id],
            [
                'department_id' => $etDept->id,
                'employee_id' => 'GPI-ET-2',
                'designation' => 'Instructor in Electrical Technology',
                'qualification' => 'Electrical Technology',
                'specialization' => 'Electrical Engineering, Digital Logic Design (DLD) & IoT',
                'office' => 'Electrical Block & DLD / IoT Lab',
                'bio' => 'Electrical Technology Instructor at GPI Gilgit teaching Principles of Electrical Engineering, Digital Logic Design (DLD) for Electrical & CIT, and Internet of Things (IoT).',
                'skills' => 'Principles of Electrical Engineering, Digital Logic Design (DLD), Internet of Things (IoT), Electrical Circuits & Embedded Systems',
                'subjects_text' => 'Principles of Electrical Engineering, DLD (Electrical), DLD (CIT), IoT (Internet of Things)',
                'schedule_text' => 'Electrical & CIT Classes (Mon–Sat)',
                'photo_path' => 'images/faculty/hassaan.jpg',
            ]
        );

        $teacherUserAdnan = User::updateOrCreate(
            ['email' => 'adnan@gpi.edu.pk'],
            [
                'name' => 'Adnan Hussain',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0345-5544332',
                'status' => 'active',
            ]
        );
        $teacherAdnan = Teacher::updateOrCreate(
            ['user_id' => $teacherUserAdnan->id],
            [
                'department_id' => $etDept->id,
                'employee_id' => 'GPI-ET-202',
                'designation' => 'Instructor Electrical Technology',
                'qualification' => 'B.Tech Electrical Engineering',
                'specialization' => 'DC Machines & Batteries, Utilization of EE, AC Machines, Power Plant & Energy Conservation',
                'office' => 'Electrical Block Building',
                'bio' => 'Instructor Electrical Technology at GPI Gilgit teaching ET-203 DC Machines and Batteries, ET-253 Utilization of EE, ET-326 AC Machines, and ET-332 Power Plant and Energy Conservation.',
                'skills' => 'DC Machines & Batteries, Utilization of Electrical Energy, AC Machines, Power Plant & Energy Conservation',
                'subjects_text' => 'DC Machines & Batteries (ET-203, ET 2nd Year), Utilization of EE (ET-253), AC Machines (ET-326, 3rd Year), Power Plant & Energy Conservation (ET-332, 3rd Year)',
                'schedule_text' => 'Electrical 2nd & 3rd Year (Mon–Sat)',
                'photo_path' => 'images/faculty/adnan.jpg',
            ]
        );

        $teacherUserHadi = User::updateOrCreate(
            ['email' => 'hadi@gpi.edu.pk'],
            [
                'name' => 'Abdul Hadi',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0345-1122339',
                'status' => 'active',
            ]
        );
        $teacherHadi = Teacher::updateOrCreate(
            ['user_id' => $teacherUserHadi->id],
            [
                'department_id' => $etDept->id,
                'employee_id' => 'GPI-ET-203',
                'designation' => 'Instructor in Electrical Engineering Technology',
                'qualification' => 'B.Tech Electrical / Electronics',
                'specialization' => 'Telecommunication, Industrial Electronics, Basic Electronics & Microprocessor',
                'office' => 'Electrical Engineering Technology Lab',
                'bio' => 'Instructor in Electrical Engineering Technology at GPI Gilgit teaching ET-303 Telecommunication, ET-373 Industrial Electronics, ET-283 Basic Electronics, and CIT-343 Microprocessor.',
                'skills' => 'Telecommunication, Industrial Electronics, Basic Electronics, Microprocessor Systems',
                'subjects_text' => 'ET-303 Telecommunication, ET-373 Industrial Electronics, ET-283 Basic Electronics, CIT-343 Microprocessor',
                'schedule_text' => 'Electrical & CIT Classes (Mon–Sat)',
                'photo_path' => 'images/faculty/hadi.jpg',
            ]
        );

        $teacherUserManzar = User::updateOrCreate(
            ['email' => 'manzar.ct@gpi.edu.pk'],
            [
                'name' => 'Manzar Hussain Changezi',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0345-2233440',
                'status' => 'active',
            ]
        );
        $teacherManzar = Teacher::updateOrCreate(
            ['user_id' => $teacherUserManzar->id],
            [
                'department_id' => $ctDept->id,
                'employee_id' => 'GPI-CT-107',
                'designation' => 'Instructor in Civil Engineering Technology',
                'qualification' => 'B.Tech Civil Engineering Technology',
            ]
        );

        $teacherUserMujahid = User::updateOrCreate(
            ['email' => 'mujahid.ct@gpi.edu.pk'],
            [
                'name' => 'Mujahid Ali',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0345-3344551',
                'status' => 'active',
            ]
        );
        $teacherMujahid = Teacher::updateOrCreate(
            ['user_id' => $teacherUserMujahid->id],
            [
                'department_id' => $ctDept->id,
                'employee_id' => 'GPI-CT-105',
                'designation' => 'Instructor in Civil Engineering Technology',
                'qualification' => 'B.Tech Civil Engineering Technology',
            ]
        );

        $teacherUserKhawaja = User::updateOrCreate(
            ['email' => 'khawaja.ct@gpi.edu.pk'],
            [
                'name' => 'Khawaja Muhammad Aman',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0345-4455662',
                'status' => 'active',
            ]
        );
        $teacherKhawaja = Teacher::updateOrCreate(
            ['user_id' => $teacherUserKhawaja->id],
            [
                'department_id' => $ctDept->id,
                'employee_id' => 'GPI-CT-108',
                'designation' => 'Instructor in Civil Technology',
                'qualification' => 'B.Sc Civil Engineering Technology',
            ]
        );

        // Civil Teachers (5 Faculty Members)
        $teacherUserJamil = User::updateOrCreate(
            ['email' => 'jamil.ct@gpi.edu.pk'],
            [
                'name' => 'Jamil Hussain',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0344-6655443',
                'status' => 'active',
            ]
        );
        $teacherJamil = Teacher::updateOrCreate(
            ['user_id' => $teacherUserJamil->id],
            [
                'department_id' => $ctDept->id,
                'employee_id' => 'GPI-CT-106',
                'designation' => 'HOD Civil • Senior Instructor in Civil Engineering Technology',
                'office' => 'HOD Civil Office & Engineering Lab',
                'qualification' => 'B.Tech Civil Engineering Technology',
            ]
        );

        $teacherUserTahir = User::updateOrCreate(
            ['email' => 'tahir@gpi.edu.pk'],
            [
                'name' => 'Tahir Abbas',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0344-7766554',
                'status' => 'active',
            ]
        );
        $teacherTahir = Teacher::updateOrCreate(
            ['user_id' => $teacherUserTahir->id],
            [
                'department_id' => $ctDept->id,
                'employee_id' => 'GPI-CT-303',
                'designation' => 'Instructor Civil Engineering Technology',
                'qualification' => 'B.Tech Civil Engineering Technology',
            ]
        );

        // Remaining Electrical Teachers (Iqbal Haider & Saqlain)
        $teacherUserIqbal = User::updateOrCreate(
            ['email' => 'iqbal@gpi.edu.pk'],
            [
                'name' => 'Iqbal Haider',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0344-8877665',
                'status' => 'active',
            ]
        );
        $teacherIqbal = Teacher::updateOrCreate(
            ['user_id' => $teacherUserIqbal->id],
            [
                'department_id' => $etDept->id,
                'employee_id' => 'GPI-CT-109',
                'designation' => 'Instructor in Electrical Engineering Technology',
                'qualification' => 'B.Sc Electrical Engineering',
                'specialization' => 'Basic Electronics, Measurements & Instrumentation, Transmission, Distribution & Protection',
                'office' => 'Electrical Engineering Technology Lab',
                'bio' => 'Instructor in Electrical Engineering Technology at GPI Gilgit teaching CIT-124 Basic Electronics, ET-273 Measurements and Instrumentation, and ET-345 Transmission, Distribution and Protection.',
                'skills' => 'Basic Electronics, Measurements & Instrumentation, Power Transmission, Distribution & Protection',
                'subjects_text' => 'CIT-124 Basic Electronics, ET-273 Measurements & Instrumentation, ET-345 Transmission, Distribution & Protection',
                'schedule_text' => 'CIT 1st Year & Electrical 2nd & 3rd Year (Mon–Sat)',
                'photo_path' => 'images/faculty/iqbal.jpg',
            ]
        );

        $teacherUserSaqlain = User::updateOrCreate(
            ['email' => 'saqlain@gpi.edu.pk'],
            [
                'name' => 'Saqlain',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0344-2233445',
                'status' => 'active',
            ]
        );
        $teacherSaqlain = Teacher::updateOrCreate(
            ['user_id' => $teacherUserSaqlain->id],
            [
                'department_id' => $etDept->id,
                'employee_id' => 'GPI-ET-205',
                'designation' => 'Instructor (Electrical & Physics Lab)',
                'qualification' => 'M.Sc Applied Physics',
            ]
        );

        // General Faculty Teachers (Qurban, Zamir, Khurram Abbas, Arifa Zahra, Khanum, Riaz Ahmad)
        $teacherUserQurban = User::updateOrCreate(
            ['email' => 'qurban@gpi.edu.pk'],
            [
                'name' => 'Qurban',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0345-9900118',
                'status' => 'active',
            ]
        );
        $teacherQurban = Teacher::updateOrCreate(
            ['user_id' => $teacherUserQurban->id],
            [
                'department_id' => $genDept->id,
                'employee_id' => 'GPI-GEN-401',
                'designation' => 'Senior Instructor (General Sciences)',
                'qualification' => 'M.Sc Applied Sciences',
            ]
        );

        $teacherUserZamir = User::updateOrCreate(
            ['email' => 'zamir@gpi.edu.pk'],
            [
                'name' => 'Zamir Hussain',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0344-9988776',
                'status' => 'active',
            ]
        );
        $teacherZamir = Teacher::updateOrCreate(
            ['user_id' => $teacherUserZamir->id],
            [
                'department_id' => $genDept->id,
                'employee_id' => 'GPI-GEN-402',
                'designation' => 'Instructor (Applied Mathematics & Applied Chemistry)',
                'qualification' => 'BS Mathematics + B.Ed',
                'specialization' => 'Mathematics',
                'experience' => 'Teaching Experience at Jinnah Academy Bargo Bala (Aug 2022 – Nov 2024) & GPI Gilgit',
                'office' => 'Science & Mathematics Block',
                'bio' => 'Dedicated instructor in Applied Mathematics and Applied Chemistry holding a BS in Mathematics and B.Ed, with certifications in Microsoft Azure AI Fundamentals and NAVTTC.',
                'skills' => 'Applied Mathematics, Calculus, Applied Chemistry, Analytical Problem Solving, Microsoft Azure AI Fundamentals',
                'subjects_text' => 'MATH-233 (Applied Mathematics), CH-132 (Applied Chemistry), CH-112 (Applied Chemistry)',
                'schedule_text' => '1st Year CIT, ET & CT (CH-132 / CH-112) • 2nd Year (MATH-233)',
                'photo_path' => 'images/faculty/zamir_avatar.jpg',
            ]
        );

        foreach ([
            ['title' => 'Microsoft Certified: Azure AI Fundamentals', 'issuing_organization' => 'Microsoft', 'issue_year' => '2024', 'credential_id' => null, 'certificate_file' => 'uploads/certifications/zamir_azure_ai.jpg'],
            ['title' => 'NAVTTC National Certificate (PM Youth Skills Development Program)', 'issuing_organization' => 'NAVTTC – Government of Pakistan', 'issue_year' => '2024', 'credential_id' => '0003573', 'certificate_file' => 'uploads/certifications/zamir_navttc.jpg'],
            ['title' => 'Teaching Experience Certificate (Aug 2022 – Nov 2024)', 'issuing_organization' => 'Jinnah Academy Bargo Bala', 'issue_year' => '2022–2024', 'credential_id' => null, 'certificate_file' => 'uploads/certifications/zamir_jinnah_experience.jpg'],
        ] as $zCert) {
            TeacherCertification::updateOrCreate(
                ['teacher_id' => $teacherZamir->id, 'title' => $zCert['title']],
                [
                    'issuing_organization' => $zCert['issuing_organization'],
                    'issue_year' => $zCert['issue_year'],
                    'credential_id' => $zCert['credential_id'],
                    'certificate_file' => $zCert['certificate_file'],
                ]
            );
        }

        $teacherUserKhurram = User::updateOrCreate(
            ['email' => 'khurram@gpi.edu.pk'],
            [
                'name' => 'Khurram Abbas',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0345-3344552',
                'status' => 'active',
            ]
        );
        $teacherKhurram = Teacher::updateOrCreate(
            ['user_id' => $teacherUserKhurram->id],
            [
                'department_id' => $ctDept->id,
                'employee_id' => 'GPI-GEN-403',
                'designation' => 'Instructor (English)',
                'qualification' => 'MA / BS English',
                'specialization' => 'English (R-26), Gen (221) & Technical Communication',
                'office' => 'Civil Engineering Technology Block',
                'bio' => 'Instructor in English in Civil Engineering Technology at GPI Gilgit teaching English (R-26), Gen (221), ENG-112, and Technical Communication.',
                'skills' => 'English (R-26), Gen (221), ENG-112 Technical English, Communication Skills',
                'subjects_text' => 'English (R-26), Gen (221), ENG-112, MGT-211',
                'schedule_text' => 'Civil 1st & 2nd Year, CIT & Electrical Classes (Mon–Sat)',
                'photo_path' => 'images/faculty/khurram.jpg',
            ]
        );

        $teacherUserArifa = User::updateOrCreate(
            ['email' => 'arifa@gpi.edu.pk'],
            [
                'name' => 'Arifa Zahra',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0345-5566774',
                'status' => 'active',
            ]
        );
        $teacherArifa = Teacher::updateOrCreate(
            ['user_id' => $teacherUserArifa->id],
            [
                'department_id' => $genDept->id,
                'employee_id' => 'GPI-GEN-404',
                'designation' => 'Instructor (General Computing & Mathematics)',
                'qualification' => 'MS Information Security',
            ]
        );

        $teacherUserRiaz = User::updateOrCreate(
            ['email' => 'riaz@gpi.edu.pk'],
            [
                'name' => 'Riaz Ahmad',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0345-7788991',
                'status' => 'active',
            ]
        );
        $teacherRiaz = Teacher::updateOrCreate(
            ['user_id' => $teacherUserRiaz->id],
            [
                'department_id' => $genDept->id,
                'employee_id' => 'GPI-GEN-111',
                'designation' => 'Instructor (Islamiyat)',
                'qualification' => 'MA Islamiyat / General Studies',
                'specialization' => 'Islamiyat, Tarjuma-tul-Quran & General Studies (All Technologies)',
                'office' => 'General Studies Block',
                'bio' => 'Instructor in Islamiyat at GPI Gilgit teaching GEN-111 and TTQ-111 across All Technologies.',
                'skills' => 'GEN-111 Islamiyat, TTQ-111 Tarjuma-tul-Quran, Islamic & General Studies',
                'subjects_text' => 'GEN-111, TTQ-111 (All Technologies)',
                'schedule_text' => 'All Technologies: CIT, Electrical & Civil (Mon-Sat)',
                'photo_path' => 'images/faculty/riaz.jpg',
            ]
        );

        $teacherUserKhanum = User::updateOrCreate(
            ['email' => 'khanum@gpi.edu.pk'],
            [
                'name' => 'Khanum',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0344-1122334',
                'status' => 'active',
            ]
        );
        $teacherKhanum = Teacher::updateOrCreate(
            ['user_id' => $teacherUserKhanum->id],
            [
                'department_id' => $genDept->id,
                'employee_id' => 'GPI-GEN-405',
                'designation' => 'Physics Instructor (General Faculty)',
                'qualification' => 'M.Sc Physics',
                'specialization' => 'Applied Physics',
                'office' => 'Physics Lab & General Faculty Block',
                'subjects_text' => 'PHY-132 (Applied Physics – CIT 1st), PHY-222 (Applied Physics – ET 2nd), PHY-122 (Applied Physics – CT 1st)',
                'schedule_text' => 'Computer-1st (PHY-132) • Electrical-2nd (PHY-222) • Civil-1st (PHY-122)',
                'photo_path' => 'images/faculty/khanum_avatar.jpg',
            ]
        );

        // =========================================================
        // 4. PARENT USER
        // =========================================================
        $parentUser = User::updateOrCreate(
            ['email' => 'parent@gpi.edu.pk'],
            [
                'name' => 'Parent of Shakeela',
                'password' => Hash::make('password'),
                'role' => 'parent',
                'phone' => '0312-9876543',
                'status' => 'active',
            ]
        );

        // =========================================================
        // 5. STUDENTS (Primary Demo: Shakeela - Roll No 03, CIT 3rd Year)
        // =========================================================
        $studentUser = User::updateOrCreate(
            ['email' => 'shakeela@gpi.edu.pk'],
            [
                'name' => 'Shakeela',
                'password' => Hash::make('password'),
                'role' => 'student',
                'phone' => '0344-5551234',
                'status' => 'active',
            ]
        );
        $student = Student::updateOrCreate(
            ['user_id' => $studentUser->id],
            [
                'parent_id' => $parentUser->id,
                'department_id' => $citDept->id,
                'roll_number' => '03',
                'registration_number' => 'GPI-CIT-2024-003',
                'year' => '3rd Year',
                'session' => '2024-2026',
            ]
        );

        // Additional Demo Students for Electrical & Civil
        $studentUserET = User::updateOrCreate(
            ['email' => 'bilal.et@gpi.edu.pk'],
            [
                'name' => 'Bilal Ahmed',
                'password' => Hash::make('password'),
                'role' => 'student',
                'phone' => '0342-1122334',
                'status' => 'active',
            ]
        );
        Student::updateOrCreate(
            ['user_id' => $studentUserET->id],
            [
                'department_id' => $etDept->id,
                'roll_number' => '12',
                'registration_number' => 'GPI-ET-2024-012',
                'year' => '3rd Year',
                'session' => '2024-2026',
            ]
        );

        $studentUserCT = User::updateOrCreate(
            ['email' => 'zain.ct@gpi.edu.pk'],
            [
                'name' => 'Zain Ali',
                'password' => Hash::make('password'),
                'role' => 'student',
                'phone' => '0341-9988776',
                'status' => 'active',
            ]
        );
        Student::updateOrCreate(
            ['user_id' => $studentUserCT->id],
            [
                'department_id' => $ctDept->id,
                'roll_number' => '07',
                'registration_number' => 'GPI-CT-2024-007',
                'year' => '2nd Year',
                'session' => '2024-2026',
            ]
        );

        // =========================================================
        // 6. SUBJECTS (CIT, Electrical, Civil across 3 Years)
        // =========================================================
        
        // --- A. CIT Subjects ---
        // CIT 1st Year
        Subject::updateOrCreate(
            ['code' => 'CIT-113'],
            [
                'department_id' => $citDept->id,
                'name' => 'Introduction to Computer Programming & C++',
                'year' => '1st Year',
                'credit_hours' => 3,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Fundamental programming concepts, loops, arrays, algorithms, and logic building.',
            ]
        );
        Subject::updateOrCreate(
            ['code' => 'CIT-123'],
            [
                'department_id' => $citDept->id,
                'name' => 'Computer Application Software',
                'year' => '1st Year',
                'credit_hours' => 3,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Office automation, presentation software, spreadsheet calculation, and basic OS commands.',
            ]
        );

        // CIT 2nd Year
        Subject::updateOrCreate(
            ['code' => 'CIT-214'],
            [
                'department_id' => $citDept->id,
                'name' => 'Object Oriented Programming (Java/OOP)',
                'year' => '2nd Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Classes, inheritance, polymorphism, encapsulation, and event-driven interfaces.',
            ]
        );
        Subject::updateOrCreate(
            ['code' => 'CIT-223'],
            [
                'department_id' => $citDept->id,
                'name' => 'Data Structures & Algorithms',
                'year' => '2nd Year',
                'credit_hours' => 3,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Stacks, queues, linked lists, trees, graphs, and sorting performance analysis.',
            ]
        );

        // CIT 3rd Year (Shakeela's Enrolled Subjects)
        $subCit314 = Subject::updateOrCreate(
            ['code' => 'CIT-314'],
            [
                'department_id' => $citDept->id,
                'name' => 'Web Development with PHP & Laravel',
                'year' => '3rd Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Modern backend MVC engineering, database routing, Blade templates, and REST APIs.',
            ]
        );
        $subCit324 = Subject::updateOrCreate(
            ['code' => 'CIT-324'],
            [
                'department_id' => $citDept->id,
                'name' => 'Database Management Systems (RDBMS)',
                'year' => '3rd Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Relational database design, SQL querying, indexing, and 3NF normalization.',
            ]
        );
        $subCit334 = Subject::updateOrCreate(
            ['code' => 'CIT-334'],
            [
                'department_id' => $citDept->id,
                'name' => 'Network Administration & Cisco Routing',
                'year' => '3rd Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Routing protocols, network infrastructure, IP subnetting, and server configuration.',
            ]
        );
        $subCit344 = Subject::updateOrCreate(
            ['code' => 'CIT-344'],
            [
                'department_id' => $citDept->id,
                'name' => 'Final Year Project (LMS Implementation)',
                'year' => '3rd Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 100,
                'description' => 'Web-Based College Learning Management System for Government Polytechnic Institute, Gilgit.',
            ]
        );

        // Assign CIT Teachers
        $teacher1->subjects()->syncWithoutDetaching([$subCit314->id, $subCit344->id]);
        $teacherInzimam->subjects()->syncWithoutDetaching([$subCit324->id, $subCit334->id]);
        $teacherTasnia->subjects()->syncWithoutDetaching([$subCit314->id]);
        $teacherBatool->subjects()->syncWithoutDetaching([$subCit334->id]);

        // --- B. Electrical Technology Subjects ---
        // Electrical 1st Year
        Subject::updateOrCreate(
            ['code' => 'ET-115'],
            [
                'department_id' => $etDept->id,
                'name' => 'Principles of Electrical Engineering',
                'year' => '1st Year',
                'credit_hours' => 5,
                'theory_marks' => 100,
                'practical_marks' => 50,
                'description' => 'DC circuits, Ohm\'s and Kirchhoff\'s laws, magnetic fields, and fundamental electrical measuring instruments.',
            ]
        );
        // Electrical 2nd Year
        Subject::updateOrCreate(
            ['code' => 'ET-213'],
            [
                'department_id' => $etDept->id,
                'name' => 'AC Machines & Power Transformers',
                'year' => '2nd Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Single phase and polyphase transformers, alternators, induction motors, and windings.',
            ]
        );
        // Electrical 3rd Year
        $subEt316 = Subject::updateOrCreate(
            ['code' => 'ET-316'],
            [
                'department_id' => $etDept->id,
                'name' => 'Power Plant, Transmission & Distribution',
                'year' => '3rd Year',
                'credit_hours' => 5,
                'theory_marks' => 100,
                'practical_marks' => 50,
                'description' => 'Hydroelectric power generation, grid substations, high voltage transmission lines, and protective relays.',
            ]
        );
        $subEt324 = Subject::updateOrCreate(
            ['code' => 'ET-324'],
            [
                'department_id' => $etDept->id,
                'name' => 'Industrial Automation & PLC Programming',
                'year' => '3rd Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Programmable Logic Controllers (PLCs), ladder diagrams, SCADA sensors, and industrial motor drives.',
            ]
        );
        $teacher2->subjects()->syncWithoutDetaching([$subEt316->id, $subEt324->id]);
        $teacherHadi->subjects()->syncWithoutDetaching([$subEt324->id]);

        // --- C. Civil Technology Subjects ---
        // Civil 1st Year
        Subject::updateOrCreate(
            ['code' => 'CT-114'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Basic Land Surveying & Leveling',
                'year' => '1st Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Chain surveying, compass surveying, dumpy level operations, and contour mapping.',
            ]
        );
        // Civil 2nd Year
        Subject::updateOrCreate(
            ['code' => 'CT-213'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Concrete Technology & Construction Materials',
                'year' => '2nd Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Aggregates, cement testing, slump test, compressive strength, and mix design standards.',
            ]
        );
        // Civil 3rd Year
        $subCt314 = Subject::updateOrCreate(
            ['code' => 'CT-314'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Advanced Surveying & Total Station / GPS',
                'year' => '3rd Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Total Station, electronic distance measurement (EDM), GPS triangulation, and geographic surveying.',
            ]
        );
        $subCt324 = Subject::updateOrCreate(
            ['code' => 'CT-324'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Hydraulics and Irrigation',
                'year' => '3rd Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Hydraulics and irrigation engineering, open channel flow, fluid mechanics, and irrigation systems.',
            ]
        );
        $subCt393 = Subject::updateOrCreate(
            ['code' => 'CT-393'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Soil Mechanics and Foundation Engineering',
                'year' => '3rd Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Soil classification, shear strength, bearing capacity, and foundation engineering design.',
            ]
        );
        $subCt212 = Subject::updateOrCreate(
            ['code' => 'CT-212'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Health Safety & Environment',
                'year' => '2nd Year',
                'credit_hours' => 2,
                'theory_marks' => 50,
                'practical_marks' => 0,
                'description' => 'Industrial occupational safety, hazard identification, PPE, and environmental regulations.',
            ]
        );
        $subCt124 = Subject::updateOrCreate(
            ['code' => 'CT-124'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Civil Engineering Surveying',
                'year' => '1st Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Civil engineering surveying, chain survey, compass, leveling and mapping.',
            ]
        );
        $subCt204 = Subject::updateOrCreate(
            ['code' => 'CT-204'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Advance Civil Engineering Surveying',
                'year' => '2nd Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Advanced civil surveying, theodolite, total station, and curve setting.',
            ]
        );
        $subCt333 = Subject::updateOrCreate(
            ['code' => 'CT-333'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Transportation Engineering',
                'year' => '3rd Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Transportation engineering, highway alignments, pavement structures and traffic management.',
            ]
        );
        $subCt103 = Subject::updateOrCreate(
            ['code' => 'CT-103'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Civil Engineering Drawing 1',
                'year' => '1st Year',
                'credit_hours' => 3,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Civil engineering drawing 1, drafting conventions, scales, plans and architectural symbols.',
            ]
        );
        $subCt131 = Subject::updateOrCreate(
            ['code' => 'CT-131'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Wood Work Shop',
                'year' => '1st Year',
                'credit_hours' => 2,
                'theory_marks' => 0,
                'practical_marks' => 50,
                'description' => 'Wood working tools, timber joints, carpentry practice and construction shop safety.',
            ]
        );
        $subCt273 = Subject::updateOrCreate(
            ['code' => 'CT-273'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Advance Construction Technique',
                'year' => '2nd Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Advanced construction methods, formwork, scaffolding, precast concrete, and high-rise techniques.',
            ]
        );
        $subCt203 = Subject::updateOrCreate(
            ['code' => 'CT-203'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Public Health Engineering',
                'year' => '2nd Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Water supply systems, sanitary drainage, sewerage, wastewater treatment, and pipe networks.',
            ]
        );
        $subCt292 = Subject::updateOrCreate(
            ['code' => 'CT-292'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Engineering Drawing and AutoCAD',
                'year' => '2nd Year',
                'credit_hours' => 3,
                'theory_marks' => 0,
                'practical_marks' => 100,
                'description' => 'Computer-aided drafting (CAD), 2D/3D building plans, sections, elevations and structural modeling.',
            ]
        );
        $subCivil153 = Subject::updateOrCreate(
            ['code' => 'Civil-153'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Civil Engineering Materials and Building Construction',
                'year' => '1st Year',
                'credit_hours' => 3,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Civil engineering materials, bricks, stones, cement, mortar, timber, and building construction techniques.',
            ]
        );
        $subCivil283 = Subject::updateOrCreate(
            ['code' => 'Civil-283'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Quantity Survey',
                'year' => '2nd Year',
                'credit_hours' => 3,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Quantity survey, cost estimation, bills of quantities (BOQ), rate analysis and measurements.',
            ]
        );
        $subCivil304 = Subject::updateOrCreate(
            ['code' => 'Civil-304'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Construction Project Planning and Management',
                'year' => '3rd Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Construction planning, CPM/PERT network scheduling, contract administration, and project quality control.',
            ]
        );
        $subCt263 = Subject::updateOrCreate(
            ['code' => 'CT-263'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Engineering Mechanics',
                'year' => '2nd Year',
                'credit_hours' => 3,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Engineering mechanics, statics, dynamics, force systems, moments, equilibrium, friction, and centroid analysis.',
            ]
        );
        $subCt313 = Subject::updateOrCreate(
            ['code' => 'CT-313'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Advance Quantity Surveyor',
                'year' => '3rd Year',
                'credit_hours' => 3,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Advanced quantity surveying, rate analysis, bill of quantities (BOQ), material estimation, and cost accounting.',
            ]
        );
        $subCt374 = Subject::updateOrCreate(
            ['code' => 'CT-374'],
            [
                'department_id' => $ctDept->id,
                'name' => 'Concrete Technology and RCC Design',
                'year' => '3rd Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Concrete technology, mix design, reinforced cement concrete (RCC) structural design, beams, slabs, and columns.',
            ]
        );
        $teacherTahir->subjects()->syncWithoutDetaching([$subCt263->id, $subCt313->id, $subCt374->id]);
        $teacherMujahid->subjects()->syncWithoutDetaching([$subCt124->id, $subCt204->id, $subCt333->id]);
        $teacherManzar->subjects()->syncWithoutDetaching([$subCt324->id, $subCt393->id, $subCt212->id]);
        $teacherJamil->subjects()->syncWithoutDetaching([$subCt103->id, $subCt131->id, $subCt273->id, $subCt203->id, $subCt292->id]);
        $teacherKhawaja->subjects()->syncWithoutDetaching([$subCivil153->id, $subCivil283->id, $subCivil304->id]);

        // =========================================================
        // 7. ATTENDANCE RECORDS (For Shakeela - CIT 3rd Year)
        // =========================================================
        $dates = [
            now()->subDays(12)->toDateString(),
            now()->subDays(10)->toDateString(),
            now()->subDays(8)->toDateString(),
            now()->subDays(6)->toDateString(),
            now()->subDays(4)->toDateString(),
            now()->subDays(2)->toDateString(),
            now()->toDateString(),
        ];

        foreach ($dates as $index => $date) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'subject_id' => $subCit314->id,
                    'date' => $date,
                ],
                [
                    'teacher_id' => $teacher1->id,
                    'status' => ($index === 2) ? 'leave' : 'present',
                    'remarks' => ($index === 2) ? 'Approved Medical Leave' : 'Present in class',
                ]
            );

            Attendance::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'subject_id' => $subCit324->id,
                    'date' => $date,
                ],
                [
                    'teacher_id' => $teacherInzimam->id,
                    'status' => 'present',
                    'remarks' => 'Regular attendance',
                ]
            );
        }

        // =========================================================
        // 8. EXAMINATION & RESULTS (Mid-Term 2026 for Shakeela)
        // =========================================================
        $exam = Exam::updateOrCreate(
            ['title' => 'DAE Mid Term Examination 2026'],
            [
                'term' => 'Mid Term',
                'year' => '3rd Year',
                'start_date' => now()->subMonth()->toDateString(),
                'end_date' => now()->subMonth()->addDays(7)->toDateString(),
                'is_published' => true,
            ]
        );

        Mark::updateOrCreate(
            [
                'exam_id' => $exam->id,
                'student_id' => $student->id,
                'subject_id' => $subCit314->id,
            ],
            [
                'total_marks' => 100,
                'obtained_marks' => 88.0,
                'grade' => 'A+',
                'remarks' => 'Outstanding implementation of web project & Blade layouts',
            ]
        );

        Mark::updateOrCreate(
            [
                'exam_id' => $exam->id,
                'student_id' => $student->id,
                'subject_id' => $subCit324->id,
            ],
            [
                'total_marks' => 100,
                'obtained_marks' => 85.0,
                'grade' => 'A',
                'remarks' => 'Solid understanding of relational schema & normalization',
            ]
        );

        Mark::updateOrCreate(
            [
                'exam_id' => $exam->id,
                'student_id' => $student->id,
                'subject_id' => $subCit334->id,
            ],
            [
                'total_marks' => 100,
                'obtained_marks' => 82.0,
                'grade' => 'A',
                'remarks' => 'Good networking lab configurations and subnetting',
            ]
        );

        Mark::updateOrCreate(
            [
                'exam_id' => $exam->id,
                'student_id' => $student->id,
                'subject_id' => $subCit344->id,
            ],
            [
                'total_marks' => 150,
                'obtained_marks' => 142.0,
                'grade' => 'A+',
                'remarks' => 'Proposal approved and initial working prototype demonstrated successfully',
            ]
        );

        // =========================================================
        // 9. COLLEGE NOTICES & CIRCULARS
        // =========================================================
        Notice::updateOrCreate(
            ['title' => 'Welcome to the New Academic Session 2024-2026'],
            [
                'user_id' => $admin->id,
                'content' => 'Classes for DAE 1st, 2nd & 3rd Year across Computer Information Technology (CIT), Electrical Technology, and Civil Technology are in full session. Students are instructed to maintain at least 75% attendance.',
                'target_audience' => 'all',
                'published_date' => now()->subDays(15)->toDateString(),
                'is_pinned' => true,
            ]
        );

        Notice::updateOrCreate(
            ['title' => 'Parent Portal Access Announcement'],
            [
                'user_id' => $admin->id,
                'content' => 'Parents can now securely log in to monitor their child\'s daily attendance, mid-term marks, and final examination results directly through the GPI LMS Parent Module.',
                'target_audience' => 'parents',
                'published_date' => now()->subDays(5)->toDateString(),
                'is_pinned' => false,
            ]
        );

        Notice::updateOrCreate(
            ['title' => 'CIT 3rd Year Final Year Project Submission'],
            [
                'user_id' => $teacherUser1->id,
                'content' => 'All CIT 3rd Year students must submit their initial software prototype and proposal document to HOD CIT Chand Safi and Co-Supervisor Inzamam.',
                'target_audience' => 'students',
                'published_date' => now()->toDateString(),
                'is_pinned' => true,
            ]
        );
    }
}
