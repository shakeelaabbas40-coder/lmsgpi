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

        // =========================================================
        // 2. ADMINISTRATOR USER (Principal / Admin)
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

        // =========================================================
        // 3. FACULTY & TEACHERS (Across All 3 Technologies)
        // =========================================================
        // CIT Teachers (Ms. Chand Safi & Hasan Dar)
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
                'employee_id' => 'GPI-T-101',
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
                'employee_id' => 'GPI-T-102',
                'designation' => 'Instructor / Co-Supervisor',
                'qualification' => 'BS Information Technology',
            ]
        );

        // Electrical Teacher (Engr. Tariq Mehmood)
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

        // Civil Teacher (Engr. Ali Raza)
        $teacherUser4 = User::updateOrCreate(
            ['email' => 'ali.ct@gpi.edu.pk'],
            [
                'name' => 'Engr. Ali Raza',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone' => '0344-5544332',
                'status' => 'active',
            ]
        );
        $teacher4 = Teacher::updateOrCreate(
            ['user_id' => $teacherUser4->id],
            [
                'department_id' => $ctDept->id,
                'employee_id' => 'GPI-CT-301',
                'designation' => 'Instructor / Head of Civil',
                'qualification' => 'B.Sc Civil Engineering',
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
                'name' => 'Highway, Roads & Bridge Engineering',
                'year' => '3rd Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Geometric highway design, pavement materials, drainage structures, and mountain road construction in GB.',
            ]
        );
        $teacher4->subjects()->syncWithoutDetaching([$subCt314->id, $subCt324->id]);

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
