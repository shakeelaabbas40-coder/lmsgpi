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
                'name' => 'GPI Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '05811-922317',
                'status' => 'active',
            ]
        );

        $principalUser = User::updateOrCreate(
            ['email' => 'principal@gpi.edu.pk'],
            [
                'name' => 'Engr. Syed Shabiaull Hassan',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '05811-922317',
                'status' => 'active',
            ]
        );

        $principalTeacher = Teacher::updateOrCreate(
            ['user_id' => $principalUser->id],
            [
                'department_id' => $ctDept->id,
                'employee_id' => 'GPI-PRIN-001',
                'designation' => 'Principal / Head of Institute',
                'qualification' => 'Engineering & Institutional Management',
            ]
        );

        // =========================================================
        // 3. FACULTY & TEACHERS (Across All 3 Technologies)
        // =========================================================
        // CIT Teachers
        $teacherUser1 = User::updateOrCreate(
            ['email' => 'chand.safi@gpi.edu.pk'],
            [
                'name' => 'Ms. Chand Safi',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0345-1234567',
                'status' => 'active',
            ]
        );
        $teacher1 = Teacher::updateOrCreate(
            ['user_id' => $teacherUser1->id],
            [
                'department_id' => $citDept->id,
                'employee_id' => 'GPI-CIT-101',
                'designation' => 'Senior Instructor / Project Supervisor',
                'qualification' => 'MS Computer Science',
            ]
        );

        $teacherUser2 = User::updateOrCreate(
            ['email' => 'hasan.dar@gpi.edu.pk'],
            [
                'name' => 'Hasan Dar',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0346-7654321',
                'status' => 'active',
            ]
        );
        $teacher2 = Teacher::updateOrCreate(
            ['user_id' => $teacherUser2->id],
            [
                'department_id' => $citDept->id,
                'employee_id' => 'GPI-CIT-102',
                'designation' => 'Instructor / Co-Supervisor',
                'qualification' => 'BS Information Technology',
            ]
        );

        $teacherUserTasnia = User::updateOrCreate(
            ['email' => 'tasnia@gpi.edu.pk'],
            [
                'name' => 'Maam Tasnia',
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
            ]
        );

        $teacherUserKhurram = User::updateOrCreate(
            ['email' => 'khurram@gpi.edu.pk'],
            [
                'name' => 'Sir Khurram',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0345-3344552',
                'status' => 'active',
            ]
        );
        $teacherKhurram = Teacher::updateOrCreate(
            ['user_id' => $teacherUserKhurram->id],
            [
                'department_id' => $genDept->id,
                'employee_id' => 'GPI-GEN-405',
                'designation' => 'Senior Instructor (General & Management)',
                'qualification' => 'MBA / M.Sc Management',
            ]
        );

        $teacherUserBatool = User::updateOrCreate(
            ['email' => 'batool@gpi.edu.pk'],
            [
                'name' => 'Miss Batool',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0345-4455663',
                'status' => 'active',
            ]
        );
        $teacherBatool = Teacher::updateOrCreate(
            ['user_id' => $teacherUserBatool->id],
            [
                'department_id' => $genDept->id,
                'employee_id' => 'GPI-GEN-406',
                'designation' => 'Instructor in Computing & Physics',
                'qualification' => 'M.Sc Applied Physics / BS CS',
            ]
        );

        $teacherUserArifa = User::updateOrCreate(
            ['email' => 'arifa@gpi.edu.pk'],
            [
                'name' => 'Mam Arifa',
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
                'employee_id' => 'GPI-GEN-407',
                'designation' => 'Instructor in Computer Networks',
                'qualification' => 'MS Information Security',
            ]
        );

        $teacherUserInzimam = User::updateOrCreate(
            ['email' => 'inzimam@gpi.edu.pk'],
            [
                'name' => 'Sir Inzamam',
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
            ]
        );

        $teacherUserHassaan = User::updateOrCreate(
            ['email' => 'hassaan@gpi.edu.pk'],
            [
                'name' => 'Sir Hassaan',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0345-7788996',
                'status' => 'active',
            ]
        );
        $teacherHassaan = Teacher::updateOrCreate(
            ['user_id' => $teacherUserHassaan->id],
            [
                'department_id' => $citDept->id,
                'employee_id' => 'GPI-CIT-108',
                'designation' => 'Instructor in Database Systems',
                'qualification' => 'MS Database & Information Systems',
            ]
        );

        $teacherUserRiaz = User::updateOrCreate(
            ['email' => 'riaz@gpi.edu.pk'],
            [
                'name' => 'Sir Riaz',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0345-8899007',
                'status' => 'active',
            ]
        );
        $teacherRiaz = Teacher::updateOrCreate(
            ['user_id' => $teacherUserRiaz->id],
            [
                'department_id' => $genDept->id,
                'employee_id' => 'GPI-GEN-408',
                'designation' => 'Instructor in Computer Hardware & Graphics',
                'qualification' => 'BS Computer Engineering',
            ]
        );

        // Electrical Teachers
        $teacherUser3 = User::updateOrCreate(
            ['email' => 'tariq.et@gpi.edu.pk'],
            [
                'name' => 'Engr. Tariq Mehmood',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0345-9871122',
                'status' => 'active',
            ]
        );
        $teacher3 = Teacher::updateOrCreate(
            ['user_id' => $teacherUser3->id],
            [
                'department_id' => $etDept->id,
                'employee_id' => 'GPI-ET-201',
                'designation' => 'Senior Instructor / Head of Electrical',
                'qualification' => 'B.Sc Electrical Engineering',
            ]
        );

        $teacherUserQurban = User::updateOrCreate(
            ['email' => 'qurban@gpi.edu.pk'],
            [
                'name' => 'Sir Qurban',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0345-9900118',
                'status' => 'active',
            ]
        );
        $teacherQurban = Teacher::updateOrCreate(
            ['user_id' => $teacherUserQurban->id],
            [
                'department_id' => $etDept->id,
                'employee_id' => 'GPI-ET-202',
                'designation' => 'Senior Instructor (Power Machines)',
                'qualification' => 'B.Sc Electrical Engineering',
            ]
        );

        $teacherUserHadi = User::updateOrCreate(
            ['email' => 'hadi@gpi.edu.pk'],
            [
                'name' => 'Sir Hadi',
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
                'designation' => 'Instructor (Circuits & Instrumentation)',
                'qualification' => 'B.Tech Electrical / Electronics',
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
                'designation' => 'Instructor in Civil Engineering Technology',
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

        // General Sciences Teachers
        $teacherUserIqbal = User::updateOrCreate(
            ['email' => 'iqbal@gpi.edu.pk'],
            [
                'name' => 'Sir Iqbal',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0344-8877665',
                'status' => 'active',
            ]
        );
        $teacherIqbal = Teacher::updateOrCreate(
            ['user_id' => $teacherUserIqbal->id],
            [
                'department_id' => $genDept->id,
                'employee_id' => 'GPI-GEN-401',
                'designation' => 'Senior Instructor (Applied Mathematics)',
                'qualification' => 'M.Phil Applied Mathematics',
            ]
        );

        $teacherUserZamir = User::updateOrCreate(
            ['email' => 'zamir@gpi.edu.pk'],
            [
                'name' => 'Sir Zameer',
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
                'designation' => 'Instructor (Applied Chemistry)',
                'qualification' => 'M.Sc Chemistry',
            ]
        );

        $teacherUserKhanum = User::updateOrCreate(
            ['email' => 'khanum@gpi.edu.pk'],
            [
                'name' => 'Mam Khanum',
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
                'employee_id' => 'GPI-GEN-403',
                'designation' => 'Instructor (English & Communication)',
                'qualification' => 'MA English Linguistics',
            ]
        );

        $teacherUserSaqlain = User::updateOrCreate(
            ['email' => 'saqlain@gpi.edu.pk'],
            [
                'name' => 'Sir Saqlain',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0344-2233445',
                'status' => 'active',
            ]
        );
        $teacherSaqlain = Teacher::updateOrCreate(
            ['user_id' => $teacherUserSaqlain->id],
            [
                'department_id' => $genDept->id,
                'employee_id' => 'GPI-GEN-404',
                'designation' => 'Instructor (Applied Physics)',
                'qualification' => 'M.Sc Applied Physics',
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
        $teacher2->subjects()->syncWithoutDetaching([$subCit324->id, $subCit334->id]);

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
        $teacher3->subjects()->syncWithoutDetaching([$subEt316->id, $subEt324->id]);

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
                    'teacher_id' => $teacher2->id,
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
                'content' => 'All CIT 3rd Year students must submit their initial software prototype and proposal document to Project Supervisor Ms. Chand Safi and Co-Supervisor Hasan Dar.',
                'target_audience' => 'students',
                'published_date' => now()->toDateString(),
                'is_pinned' => true,
            ]
        );
    }
}
