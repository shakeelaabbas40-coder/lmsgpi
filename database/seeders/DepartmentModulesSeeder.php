<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Exam;
use App\Models\Mark;
use App\Models\Notice;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Timetable;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DepartmentModulesSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Update visual metadata on existing departments safely
        $deptConfigs = [
            'CIT' => [
                'icon' => 'bi-laptop',
                'color_theme' => 'primary',
                'is_active' => true,
                'years' => [
                    ['name' => '1st Year', 'slug' => '1st-year', 'stage_label' => 'First Year DAE', 'sort_order' => 1, 'description' => 'Fundamental computing principles, structured problem solving, C programming, and office automation.'],
                    ['name' => '2nd Year', 'slug' => '2nd-year', 'stage_label' => 'Second Year DAE', 'sort_order' => 2, 'description' => 'Object-oriented programming, data structures, relational databases, and operating systems.'],
                    ['name' => '3rd Year', 'slug' => '3rd-year', 'stage_label' => 'Final Year DAE', 'sort_order' => 3, 'description' => 'Full-stack PHP & Laravel web engineering, DBMS architecture, cybersecurity, and capstone project.'],
                ],
            ],
            'ET' => [
                'icon' => 'bi-lightning-charge-fill',
                'color_theme' => 'warning',
                'is_active' => true,
                'years' => [
                    ['name' => '1st Year', 'slug' => '1st-year', 'stage_label' => 'First Year DAE', 'sort_order' => 1, 'description' => 'Direct current circuits, electrical wiring workshop practice, and basic electronics.'],
                    ['name' => '2nd Year', 'slug' => '2nd-year', 'stage_label' => 'Second Year DAE', 'sort_order' => 2, 'description' => 'Alternating current machines, transformers, measuring instruments, and circuit networks.'],
                    ['name' => '3rd Year', 'slug' => '3rd-year', 'stage_label' => 'Final Year DAE', 'sort_order' => 3, 'description' => 'Power generation & transmission, high-voltage switchgear, industrial PLC automation, and FYP.'],
                ],
            ],
            'CT' => [
                'icon' => 'bi-buildings-fill',
                'color_theme' => 'success',
                'is_active' => true,
                'years' => [
                    ['name' => '1st Year', 'slug' => '1st-year', 'stage_label' => 'First Year DAE', 'sort_order' => 1, 'description' => 'Civil engineering drawing, elementary land surveying, and building construction materials.'],
                    ['name' => '2nd Year', 'slug' => '2nd-year', 'stage_label' => 'Second Year DAE', 'sort_order' => 2, 'description' => 'Advanced total station surveying, quantity surveying, concrete technology, and public health engineering.'],
                    ['name' => '3rd Year', 'slug' => '3rd-year', 'stage_label' => 'Final Year DAE', 'sort_order' => 3, 'description' => 'Reinforced concrete design, transportation highways, fluid hydraulics, and structural modeling FYP.'],
                ],
            ],
            'GEN' => [
                'icon' => 'bi-book-half',
                'color_theme' => 'info',
                'is_active' => false,
                'years' => [],
            ],
        ];

        $departments = [];
        foreach ($deptConfigs as $code => $cfg) {
            $dept = Department::where('code', $code)->first();
            if (!$dept) {
                continue;
            }
            $dept->update([
                'icon' => $cfg['icon'],
                'color_theme' => $cfg['color_theme'],
                'is_active' => $cfg['is_active'],
            ]);
            $departments[$code] = $dept;

            foreach ($cfg['years'] as $yearData) {
                AcademicYear::updateOrCreate(
                    ['department_id' => $dept->id, 'slug' => $yearData['slug']],
                    [
                        'name' => $yearData['name'],
                        'stage_label' => $yearData['stage_label'],
                        'description' => $yearData['description'],
                        'sort_order' => $yearData['sort_order'],
                        'is_active' => true,
                    ]
                );
            }
        }

        // 2. Ensure at least one student exists in each department & academic year (without touching existing students)
        $sampleStudents = [
            ['dept' => 'CIT', 'year' => '1st Year', 'name' => 'Ayesha Karim', 'email' => 'ayesha.cit1@gpi.edu.pk', 'roll' => '01', 'reg' => 'GPI-CIT-2026-001'],
            ['dept' => 'CIT', 'year' => '2nd Year', 'name' => 'Hamza Tariq', 'email' => 'hamza.cit2@gpi.edu.pk', 'roll' => '02', 'reg' => 'GPI-CIT-2025-002'],
            ['dept' => 'ET', 'year' => '1st Year', 'name' => 'Saadullah Khan', 'email' => 'saad.et1@gpi.edu.pk', 'roll' => '01', 'reg' => 'GPI-ET-2026-001'],
            ['dept' => 'ET', 'year' => '2nd Year', 'name' => 'Kamran Raza', 'email' => 'kamran.et2@gpi.edu.pk', 'roll' => '04', 'reg' => 'GPI-ET-2025-004'],
            ['dept' => 'CT', 'year' => '1st Year', 'name' => 'Salman Abbas', 'email' => 'salman.ct1@gpi.edu.pk', 'roll' => '01', 'reg' => 'GPI-CT-2026-001'],
            ['dept' => 'CT', 'year' => '3rd Year', 'name' => 'Fawad Hussain', 'email' => 'fawad.ct3@gpi.edu.pk', 'roll' => '09', 'reg' => 'GPI-CT-2024-009'],
        ];

        foreach ($sampleStudents as $s) {
            if (!isset($departments[$s['dept']])) {
                continue;
            }
            $dept = $departments[$s['dept']];
            $user = User::firstOrCreate(
                ['email' => $s['email']],
                [
                    'name' => $s['name'],
                    'password' => Hash::make('password'),
                    'role' => 'student',
                    'status' => 'active',
                ]
            );

            Student::firstOrCreate(
                ['registration_number' => $s['reg']],
                [
                    'user_id' => $user->id,
                    'department_id' => $dept->id,
                    'roll_number' => $s['roll'],
                    'year' => $s['year'],
                    'session' => '2024-2026',
                ]
            );
        }

        // 3. Ensure each active department + year has realistic Assignments, Timetables, Attendance, Marks, and Notices
        $adminUser = User::where('role', 'admin')->first();
        $exam = Exam::first() ?? Exam::create([
            'title' => 'Mid Term Assessment 2026',
            'term' => 'Mid Term',
            'year' => '3rd Year',
            'start_date' => '2026-12-15',
            'end_date' => '2026-12-28',
            'is_published' => true,
        ]);

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $periods = [
            1 => ['09:20 AM', '10:05 AM'],
            2 => ['10:05 AM', '10:50 AM'],
            3 => ['10:50 AM', '11:35 AM'],
            4 => ['12:00 PM', '12:45 PM'],
        ];

        foreach (['CIT', 'ET', 'CT'] as $code) {
            if (!isset($departments[$code])) {
                continue;
            }
            $dept = $departments[$code];
            $deptTeacher = Teacher::where('department_id', $dept->id)->first();

            foreach (['1st Year', '2nd Year', '3rd Year'] as $yearIndex => $yearName) {
                $subjects = Subject::where('department_id', $dept->id)->where('year', $yearName)->get();
                $students = Student::where('department_id', $dept->id)->where('year', $yearName)->get();

                foreach ($subjects as $idx => $subject) {
                    $subjectTeacher = $subject->teachers()->first() ?? $deptTeacher;

                    // Assignment per subject (scoped by dept & year)
                    Assignment::firstOrCreate(
                        [
                            'department_id' => $dept->id,
                            'subject_id' => $subject->id,
                            'year' => $yearName,
                            'title' => "{$subject->code}: Practical Lab & Concept Report",
                        ],
                        [
                            'teacher_id' => $subjectTeacher?->id,
                            'description' => "Complete structured exercises and practical lab work for {$subject->name} ({$dept->code} {$yearName}).",
                            'due_date' => now()->addDays(7 + $idx + $yearIndex)->toDateString(),
                            'total_marks' => 20,
                            'status' => 'active',
                        ]
                    );

                    // Timetable entries across days
                    $day = $days[$idx % count($days)];
                    $periodNo = ($idx % 4) + 1;
                    Timetable::firstOrCreate(
                        [
                            'department_id' => $dept->id,
                            'year' => $yearName,
                            'day_of_week' => $day,
                            'period_number' => $periodNo,
                        ],
                        [
                            'subject_id' => $subject->id,
                            'teacher_id' => $subjectTeacher?->id,
                            'start_time' => $periods[$periodNo][0],
                            'end_time' => $periods[$periodNo][1],
                            'room' => "{$dept->code} Room " . ($yearIndex + 1),
                        ]
                    );

                    // Second weekly slot for richer class timetable
                    $day2 = $days[($idx + 2) % count($days)];
                    $periodNo2 = (($idx + 1) % 4) + 1;
                    Timetable::firstOrCreate(
                        [
                            'department_id' => $dept->id,
                            'year' => $yearName,
                            'day_of_week' => $day2,
                            'period_number' => $periodNo2,
                        ],
                        [
                            'subject_id' => $subject->id,
                            'teacher_id' => $subjectTeacher?->id,
                            'start_time' => $periods[$periodNo2][0],
                            'end_time' => $periods[$periodNo2][1],
                            'room' => "{$dept->code} Lab " . ($yearIndex + 1),
                        ]
                    );

                    // Attendance & Marks per student in this department & year
                    foreach ($students as $student) {
                        Attendance::firstOrCreate(
                            [
                                'student_id' => $student->id,
                                'subject_id' => $subject->id,
                                'date' => '2026-11-28',
                            ],
                            [
                                'teacher_id' => $subjectTeacher?->id,
                                'status' => 'present',
                                'remarks' => 'Regular class attendance',
                            ]
                        );

                        $obtained = min(96, 78 + (($student->id + $subject->id) % 17));
                        $grade = $obtained >= 85 ? 'A+' : ($obtained >= 75 ? 'A' : 'B');

                        Mark::firstOrCreate(
                            [
                                'exam_id' => $exam->id,
                                'student_id' => $student->id,
                                'subject_id' => $subject->id,
                            ],
                            [
                                'total_marks' => 100.00,
                                'obtained_marks' => $obtained,
                                'grade' => $grade,
                                'remarks' => "{$dept->code} {$yearName} Assessment",
                            ]
                        );
                    }
                }

                // Department & Year scoped Notice
                if ($adminUser) {
                    Notice::firstOrCreate(
                        [
                            'department_id' => $dept->id,
                            'year' => $yearName,
                            'title' => "{$dept->code} {$yearName} Practical Lab & Assessment Schedule",
                        ],
                        [
                            'user_id' => $adminUser->id,
                            'content' => "All students of {$dept->name} ({$yearName}) are informed that practical notebooks and continuous assessments are due before the upcoming term review.",
                            'target_audience' => 'students',
                            'published_date' => '2026-12-01',
                            'is_pinned' => true,
                        ]
                    );
                }
            }
        }
    }
}
