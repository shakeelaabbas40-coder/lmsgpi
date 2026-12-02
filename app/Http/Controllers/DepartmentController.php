<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Mark;
use App\Models\Notice;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Timetable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DepartmentController extends Controller
{
    /**
     * Resolve a department from route parameter (code, alias, or id).
     */
    protected function resolveDepartment(string $departmentKey): Department
    {
        $normalized = strtolower(trim($departmentKey));
        $aliasMap = [
            'cit' => 'CIT',
            'electrical' => 'ET',
            'et' => 'ET',
            'civil' => 'CT',
            'ct' => 'CT',
        ];

        $code = $aliasMap[$normalized] ?? strtoupper($departmentKey);

        $department = Department::whereRaw('UPPER(code) = ?', [strtoupper($code)])->first();
        if (!$department && is_numeric($departmentKey)) {
            $department = Department::find($departmentKey);
        }

        abort_if(!$department, 404, 'Department not found.');

        return $department;
    }

    /**
     * Enforce strict department-wise and year-wise data access for authenticated students, parents, and teachers.
     */
    protected function checkAccessRestriction(Department $department, ?AcademicYear $academicYear = null)
    {
        $user = Auth::user();
        if (!$user) {
            return null;
        }

        if ($user->isAdmin()) {
            return null;
        }

        if ($user->isStudent()) {
            $student = $user->student()->with('department')->first();
            if ($student) {
                if ((int) $student->department_id !== (int) $department->id) {
                    return response()->view('departments.restricted', [
                        'requestedDepartment' => $department,
                        'requestedYear' => $academicYear,
                        'allowedDepartment' => $student->department,
                        'allowedYear' => $student->year,
                        'reason' => "You are enrolled in {$student->department->name} ({$student->year}). Department-wise data isolation restricts access to other departments.",
                    ], 403);
                }

                if ($academicYear && $student->year !== $academicYear->name) {
                    return response()->view('departments.restricted', [
                        'requestedDepartment' => $department,
                        'requestedYear' => $academicYear,
                        'allowedDepartment' => $student->department,
                        'allowedYear' => $student->year,
                        'reason' => "You are enrolled in {$student->department->name} — {$student->year}. Academic records are separated by year.",
                    ], 403);
                }
            }
        }

        if ($user->isParent()) {
            $children = $user->children()->with('department')->get();
            if ($children->isNotEmpty()) {
                $matchingDept = $children->where('department_id', $department->id);
                if ($matchingDept->isEmpty()) {
                    $firstChild = $children->first();
                    return response()->view('departments.restricted', [
                        'requestedDepartment' => $department,
                        'requestedYear' => $academicYear,
                        'allowedDepartment' => $firstChild->department,
                        'allowedYear' => $firstChild->year,
                        'reason' => "Parent access is restricted to your child's enrolled department ({$firstChild->department->name}).",
                    ], 403);
                }

                if ($academicYear && $matchingDept->where('year', $academicYear->name)->isEmpty()) {
                    $firstMatch = $matchingDept->first();
                    return response()->view('departments.restricted', [
                        'requestedDepartment' => $department,
                        'requestedYear' => $academicYear,
                        'allowedDepartment' => $firstMatch->department,
                        'allowedYear' => $firstMatch->year,
                        'reason' => "Parent access is restricted to your child's academic class ({$firstMatch->department->name} — {$firstMatch->year}).",
                    ], 403);
                }
            }
        }

        if ($user->isTeacher()) {
            $teacher = $user->teacher()->with(['department', 'subjects'])->first();
            if ($teacher && $teacher->department && strtoupper($teacher->department->code) !== 'GEN') {
                $teachesInDept = (int) $teacher->department_id === (int) $department->id
                    || $teacher->subjects->where('department_id', $department->id)->isNotEmpty();

                if (!$teachesInDept) {
                    return response()->view('departments.restricted', [
                        'requestedDepartment' => $department,
                        'requestedYear' => $academicYear,
                        'allowedDepartment' => $teacher->department,
                        'allowedYear' => null,
                        'reason' => "Faculty portal isolation allows access only to your assigned department ({$teacher->department->name}).",
                    ], 403);
                }
            }
        }

        return null;
    }

    /**
     * Step 2: Main Departments Page (/departments) showing dynamic department cards.
     */
    public function index()
    {
        $departments = Department::where('is_active', true)
            ->withCount(['students', 'teachers', 'subjects', 'academicYears'])
            ->orderBy('id')
            ->get();

        $user = Auth::user();
        $userDepartmentId = null;
        $userYear = null;

        if ($user && $user->isStudent() && $user->student) {
            $userDepartmentId = $user->student->department_id;
            $userYear = $user->student->year;
        } elseif ($user && $user->isTeacher() && $user->teacher) {
            $userDepartmentId = $user->teacher->department_id;
        } elseif ($user && $user->isParent() && $user->children->isNotEmpty()) {
            $userDepartmentId = $user->children->first()->department_id;
            $userYear = $user->children->first()->year;
        }

        return view('departments.index', compact('departments', 'userDepartmentId', 'userYear'));
    }

    /**
     * Step 3: Department Details Page (/departments/{department}) showing 1st, 2nd, 3rd Year cards.
     */
    public function show(string $departmentKey)
    {
        $department = $this->resolveDepartment($departmentKey);

        if ($restricted = $this->checkAccessRestriction($department)) {
            return $restricted;
        }

        $academicYears = $department->academicYears()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // Fallback if a newly created department has no academic_years rows yet
        if ($academicYears->isEmpty()) {
            $defaultNames = [1 => '1st Year', 2 => '2nd Year', 3 => '3rd Year'];
            for ($i = 1; $i <= max(1, (int) $department->duration_years); $i++) {
                $name = $defaultNames[$i] ?? "{$i}th Year";
                AcademicYear::firstOrCreate(
                    ['department_id' => $department->id, 'slug' => \Illuminate\Support\Str::slug($name)],
                    ['name' => $name, 'stage_label' => "Year {$i} DAE", 'sort_order' => $i, 'is_active' => true]
                );
            }
            $academicYears = $department->academicYears()->where('is_active', true)->orderBy('sort_order')->get();
        }

        $yearsWithStats = $academicYears->map(function (AcademicYear $year) use ($department) {
            $subjects = Subject::where('department_id', $department->id)
                ->where('year', $year->name)
                ->get();

            $studentsCount = Student::where('department_id', $department->id)
                ->where('year', $year->name)
                ->count();

            $assignmentsCount = Assignment::where('department_id', $department->id)
                ->where('year', $year->name)
                ->count();

            $teachersCount = Teacher::where('department_id', $department->id)->count();

            return [
                'model' => $year,
                'subjects' => $subjects,
                'subjects_count' => $subjects->count(),
                'students_count' => $studentsCount,
                'assignments_count' => $assignmentsCount,
                'teachers_count' => $teachersCount,
            ];
        });

        $totalStudents = Student::where('department_id', $department->id)->count();
        $totalTeachers = Teacher::where('department_id', $department->id)->count();
        $totalSubjects = Subject::where('department_id', $department->id)->count();

        $user = Auth::user();
        $studentYear = ($user && $user->isStudent() && $user->student) ? $user->student->year : null;

        return view('departments.show', compact(
            'department',
            'yearsWithStats',
            'totalStudents',
            'totalTeachers',
            'totalSubjects',
            'studentYear'
        ));
    }

    /**
     * Step 4: Dedicated Academic Year Dashboard (/departments/{department}/{yearSlug}).
     */
    public function yearDashboard(string $departmentKey, string $yearSlug)
    {
        $department = $this->resolveDepartment($departmentKey);

        $academicYear = $department->academicYears()
            ->where(function ($q) use ($yearSlug) {
                $q->where('slug', $yearSlug)
                    ->orWhere('name', str_replace('-', ' ', $yearSlug));
            })
            ->first();

        abort_if(!$academicYear, 404, 'Academic Year not found in this department.');

        if ($restricted = $this->checkAccessRestriction($department, $academicYear)) {
            return $restricted;
        }

        $yearName = $academicYear->name;
        $user = Auth::user();

        // Scoped Subjects
        $subjects = Subject::where('department_id', $department->id)
            ->where('year', $yearName)
            ->with('teachers.user')
            ->orderBy('code')
            ->get();

        $subjectIds = $subjects->pluck('id');

        // Scoped Teachers (Department faculty or assigned to subjects in this year)
        $teachers = Teacher::where('department_id', $department->id)
            ->orWhereHas('subjects', function ($q) use ($department, $yearName) {
                $q->where('department_id', $department->id)->where('year', $yearName);
            })
            ->with(['user', 'subjects' => function ($q) use ($department, $yearName) {
                $q->where('department_id', $department->id)->where('year', $yearName);
            }])
            ->get();

        // Scoped Students (Counts are always department+year specific)
        $allYearStudents = Student::where('department_id', $department->id)
            ->where('year', $yearName)
            ->with('user')
            ->orderBy('roll_number')
            ->get();

        $totalStudents = $allYearStudents->count();
        $totalTeachers = $teachers->count();

        // Role-filtered personal vs roster visibility
        $canManage = $user && ($user->isAdmin() || ($user->isTeacher() && $user->teacher && (int) $user->teacher->department_id === (int) $department->id));
        $currentStudent = ($user && $user->isStudent()) ? $user->student : null;

        if ($user && $user->isStudent() && $currentStudent) {
            $visibleStudents = $allYearStudents->where('id', $currentStudent->id);
            $attendances = Attendance::where('student_id', $currentStudent->id)
                ->whereIn('subject_id', $subjectIds)
                ->with(['subject', 'teacher.user'])
                ->latest('date')
                ->get();
            $marks = Mark::where('student_id', $currentStudent->id)
                ->whereIn('subject_id', $subjectIds)
                ->with(['subject', 'exam'])
                ->get();
        } elseif ($user && $user->isParent()) {
            $childIds = $user->children()
                ->where('department_id', $department->id)
                ->where('year', $yearName)
                ->pluck('id');
            $visibleStudents = $allYearStudents->whereIn('id', $childIds);
            $attendances = Attendance::whereIn('student_id', $childIds)
                ->whereIn('subject_id', $subjectIds)
                ->with(['student.user', 'subject', 'teacher.user'])
                ->latest('date')
                ->get();
            $marks = Mark::whereIn('student_id', $childIds)
                ->whereIn('subject_id', $subjectIds)
                ->with(['student.user', 'subject', 'exam'])
                ->get();
        } else {
            $visibleStudents = $canManage ? $allYearStudents : collect();
            $studentIds = $allYearStudents->pluck('id');
            $attendances = $canManage
                ? Attendance::whereIn('student_id', $studentIds)
                    ->whereIn('subject_id', $subjectIds)
                    ->with(['student.user', 'subject', 'teacher.user'])
                    ->latest('date')
                    ->take(40)
                    ->get()
                : collect();
            $marks = $canManage
                ? Mark::whereIn('student_id', $studentIds)
                    ->whereIn('subject_id', $subjectIds)
                    ->with(['student.user', 'subject', 'exam'])
                    ->get()
                : collect();
        }

        // Scoped Assignments
        $assignments = Assignment::where('department_id', $department->id)
            ->where('year', $yearName)
            ->with(['subject', 'teacher.user'])
            ->latest('due_date')
            ->get();

        // Scoped Class Timetable grouped by day
        $dayOrder = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $timetables = Timetable::where('department_id', $department->id)
            ->where('year', $yearName)
            ->with(['subject', 'teacher.user'])
            ->orderBy('period_number')
            ->get()
            ->groupBy('day_of_week');

        // Scoped Notices (department+year notices + global notices)
        $notices = Notice::where(function ($q) use ($department, $yearName) {
            $q->where(function ($sub) use ($department, $yearName) {
                $sub->where('department_id', $department->id)
                    ->where(function ($yq) use ($yearName) {
                        $yq->whereNull('year')->orWhere('year', $yearName);
                    });
            })->orWhereNull('department_id');
        })
            ->with('author')
            ->latest('published_date')
            ->get();

        // Attendance summary percentage for overview card
        $attendanceTotal = $attendances->count();
        $attendancePresent = $attendances->whereIn('status', ['present', 'leave'])->count();
        $attendanceRate = $attendanceTotal > 0 ? round(($attendancePresent / $attendanceTotal) * 100, 1) : 100.0;

        $allYearsInDept = $department->academicYears()->where('is_active', true)->orderBy('sort_order')->get();

        return view('departments.year', compact(
            'department',
            'academicYear',
            'allYearsInDept',
            'subjects',
            'teachers',
            'visibleStudents',
            'allYearStudents',
            'totalStudents',
            'totalTeachers',
            'attendances',
            'attendanceRate',
            'assignments',
            'marks',
            'timetables',
            'dayOrder',
            'notices',
            'canManage'
        ));
    }

    /**
     * Allow Admin or Department Teacher to record attendance directly on the Academic Year dashboard.
     */
    public function storeAttendance(Request $request, string $departmentKey, string $yearSlug)
    {
        $department = $this->resolveDepartment($departmentKey);
        $academicYear = $department->academicYears()->where('slug', $yearSlug)->firstOrFail();

        $user = Auth::user();
        $isDeptTeacher = $user && $user->isTeacher() && $user->teacher && (int) $user->teacher->department_id === (int) $department->id;
        abort_unless($user && ($user->isAdmin() || $isDeptTeacher), 403);

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,leave',
            'remarks' => 'nullable|string|max:255',
        ]);

        // Ensure student and subject strictly belong to this department & year
        $student = Student::where('id', $validated['student_id'])
            ->where('department_id', $department->id)
            ->where('year', $academicYear->name)
            ->firstOrFail();

        $subject = Subject::where('id', $validated['subject_id'])
            ->where('department_id', $department->id)
            ->where('year', $academicYear->name)
            ->firstOrFail();

        Attendance::updateOrCreate(
            [
                'student_id' => $student->id,
                'subject_id' => $subject->id,
                'date' => $validated['date'],
            ],
            [
                'teacher_id' => $user->teacher?->id,
                'status' => $validated['status'],
                'remarks' => $validated['remarks'] ?? null,
            ]
        );

        return back()->with('success', "Attendance saved for {$student->user->name} ({$subject->code}).");
    }

    /**
     * Allow Admin or Department Teacher to create an assignment scoped to the department & year.
     */
    public function storeAssignment(Request $request, string $departmentKey, string $yearSlug)
    {
        $department = $this->resolveDepartment($departmentKey);
        $academicYear = $department->academicYears()->where('slug', $yearSlug)->firstOrFail();

        $user = Auth::user();
        $isDeptTeacher = $user && $user->isTeacher() && $user->teacher && (int) $user->teacher->department_id === (int) $department->id;
        abort_unless($user && ($user->isAdmin() || $isDeptTeacher), 403);

        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'due_date' => 'required|date',
            'total_marks' => 'required|integer|min:1|max:200',
        ]);

        $subject = Subject::where('id', $validated['subject_id'])
            ->where('department_id', $department->id)
            ->where('year', $academicYear->name)
            ->firstOrFail();

        Assignment::create([
            'department_id' => $department->id,
            'subject_id' => $subject->id,
            'teacher_id' => $user->teacher?->id,
            'year' => $academicYear->name,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'due_date' => $validated['due_date'],
            'total_marks' => $validated['total_marks'],
            'status' => 'active',
        ]);

        return back()->with('success', "Assignment '{$validated['title']}' published for {$department->code} {$academicYear->name}.");
    }
}
