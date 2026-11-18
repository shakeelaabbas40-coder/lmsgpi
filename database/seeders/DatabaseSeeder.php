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
     * Seed the application's database with GPI Gilgit data.
     */
    public function run(): void
    {
        // 1. Departments (Computer Information Technology, Electrical Technology, Civil Technology)
        $citDept = Department::updateOrCreate(
            ['code' => 'CIT'],
            [
                'name' => 'Computer Information Technology (CIT)',
                'description' => 'Software engineering, database architecture, web development, and digital computing.',
                'duration_years' => 3,
            ]
        );

        $etDept = Department::updateOrCreate(
            ['code' => 'ET'],
            [
                'name' => 'Electrical Technology',
                'description' => 'Power generation, electrical circuits, electronics, and industrial automation.',
                'duration_years' => 3,
            ]
        );

        $ctDept = Department::updateOrCreate(
            ['code' => 'CT'],
            [
                'name' => 'Civil Technology',
                'description' => 'Surveying, concrete design, structural engineering, and construction management.',
                'duration_years' => 3,
            ]
        );

        // 2. Administrator User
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

        // 3. Teachers (Ms. Chand Safi & Hasan Dar from proposal)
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

        // 4. Parent User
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

        // 5. Student User (Shakeela from proposal)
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

        // 6. Subjects for CIT 3rd Year
        $sub1 = Subject::updateOrCreate(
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

        $sub2 = Subject::updateOrCreate(
            ['code' => 'CIT-324'],
            [
                'department_id' => $citDept->id,
                'name' => 'Database Management Systems',
                'year' => '3rd Year',
                'credit_hours' => 4,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Relational database design, SQL querying, indexing, and normalization.',
            ]
        );

        $sub3 = Subject::updateOrCreate(
            ['code' => 'CIT-334'],
            [
                'department_id' => $citDept->id,
                'name' => 'Network Administration & Security',
                'year' => '3rd Year',
                'credit_hours' => 3,
                'theory_marks' => 50,
                'practical_marks' => 50,
                'description' => 'Routing protocols, network infrastructure, IP subnetting, and server configuration.',
            ]
        );

        $sub4 = Subject::updateOrCreate(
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

        // Assign Teachers to Subjects
        $teacher1->subjects()->syncWithoutDetaching([$sub1->id, $sub4->id]);
        $teacher2->subjects()->syncWithoutDetaching([$sub2->id, $sub3->id]);

        // 7. Attendance Records for Shakeela
        $dates = [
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
                    'subject_id' => $sub1->id,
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
                    'subject_id' => $sub2->id,
                    'date' => $date,
                ],
                [
                    'teacher_id' => $teacher2->id,
                    'status' => 'present',
                    'remarks' => 'Regular attendance',
                ]
            );
        }

        // 8. Exam & Results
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
                'subject_id' => $sub1->id,
            ],
            [
                'total_marks' => 100,
                'obtained_marks' => 88.5,
                'grade' => 'A+',
                'remarks' => 'Excellent practical and theory performance',
            ]
        );

        Mark::updateOrCreate(
            [
                'exam_id' => $exam->id,
                'student_id' => $student->id,
                'subject_id' => $sub2->id,
            ],
            [
                'total_marks' => 100,
                'obtained_marks' => 84.0,
                'grade' => 'A',
                'remarks' => 'Strong SQL understanding',
            ]
        );

        Mark::updateOrCreate(
            [
                'exam_id' => $exam->id,
                'student_id' => $student->id,
                'subject_id' => $sub3->id,
            ],
            [
                'total_marks' => 100,
                'obtained_marks' => 81.5,
                'grade' => 'A',
                'remarks' => 'Good networking lab tasks',
            ]
        );

        Mark::updateOrCreate(
            [
                'exam_id' => $exam->id,
                'student_id' => $student->id,
                'subject_id' => $sub4->id,
            ],
            [
                'total_marks' => 150,
                'obtained_marks' => 142.0,
                'grade' => 'A+',
                'remarks' => 'Proposal approved and initial working prototype demonstrated',
            ]
        );

        // 9. College Notices
        Notice::updateOrCreate(
            ['title' => 'Welcome to the New Academic Session 2024-2026'],
            [
                'user_id' => $admin->id,
                'content' => 'Classes for DAE 3rd Year Computer Information Technology (CIT), Electrical Technology, and Civil Technology are in full session. Students are instructed to maintain at least 75% attendance.',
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
