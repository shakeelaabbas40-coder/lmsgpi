<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DepartmentManagementController extends Controller
{
    public function index()
    {
        $departments = Department::with([
            'academicYears' => fn ($q) => $q->orderBy('sort_order'),
            'subjects',
            'teachers.user',
            'students.user',
        ])
            ->withCount(['students', 'teachers', 'subjects', 'academicYears', 'assignments'])
            ->orderBy('id')
            ->get();

        $allTeachers = Teacher::with(['user', 'department', 'subjects'])->get();

        // Build Department-Wise Reports
        $reports = $departments->map(function (Department $dept) {
            $studentIds = $dept->students->pluck('id');
            $attTotal = Attendance::whereIn('student_id', $studentIds)->count();
            $attPresent = Attendance::whereIn('student_id', $studentIds)->whereIn('status', ['present', 'leave'])->count();
            $attRate = $attTotal > 0 ? round(($attPresent / $attTotal) * 100, 1) : 100.0;

            $avgMarks = Mark::whereIn('student_id', $studentIds)->avg('obtained_marks');

            return [
                'department' => $dept,
                'students_count' => $dept->students_count,
                'teachers_count' => $dept->teachers_count,
                'subjects_count' => $dept->subjects_count,
                'assignments_count' => $dept->assignments_count,
                'attendance_rate' => $attRate,
                'avg_marks' => $avgMarks ? round((float) $avgMarks, 1) : 0,
            ];
        });

        return view('admin.departments.index', compact('departments', 'allTeachers', 'reports'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:departments,code',
            'icon' => 'nullable|string|max:80',
            'color_theme' => 'required|in:primary,warning,success,info,danger',
            'duration_years' => 'required|integer|min:1|max:5',
            'description' => 'nullable|string|max:1000',
        ]);

        $dept = Department::create([
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'icon' => $validated['icon'] ?: 'bi-mortarboard-fill',
            'color_theme' => $validated['color_theme'],
            'duration_years' => $validated['duration_years'],
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        $ordinalMap = [1 => '1st Year', 2 => '2nd Year', 3 => '3rd Year', 4 => '4th Year', 5 => '5th Year'];
        for ($i = 1; $i <= $dept->duration_years; $i++) {
            $yearName = $ordinalMap[$i] ?? "{$i}th Year";
            AcademicYear::create([
                'department_id' => $dept->id,
                'name' => $yearName,
                'slug' => Str::slug($yearName),
                'stage_label' => "Year {$i} Program",
                'description' => "Academic curriculum and classes for {$dept->name} ({$yearName}).",
                'sort_order' => $i,
                'is_active' => true,
            ]);
        }

        return back()->with('success', "Department '{$dept->name}' ({$dept->code}) created with {$dept->duration_years} academic years.");
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:departments,code,' . $department->id,
            'icon' => 'nullable|string|max:80',
            'color_theme' => 'required|in:primary,warning,success,info,danger',
            'duration_years' => 'required|integer|min:1|max:5',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'nullable|boolean',
        ]);

        $department->update([
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'icon' => $validated['icon'] ?: $department->iconClass(),
            'color_theme' => $validated['color_theme'],
            'duration_years' => $validated['duration_years'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', "Department '{$department->name}' updated successfully.");
    }

    public function storeYear(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'stage_label' => 'nullable|string|max:120',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'required|integer|min:1|max:10',
        ]);

        $slug = Str::slug($validated['name']);
        AcademicYear::updateOrCreate(
            ['department_id' => $department->id, 'slug' => $slug],
            [
                'name' => $validated['name'],
                'stage_label' => $validated['stage_label'] ?? $validated['name'],
                'description' => $validated['description'] ?? null,
                'sort_order' => $validated['sort_order'],
                'is_active' => true,
            ]
        );

        return back()->with('success', "Academic year '{$validated['name']}' saved for {$department->code}.");
    }

    public function storeStudent(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'year' => 'required|string|max:50',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users,email',
            'roll_number' => 'nullable|string|max:20',
            'session' => 'nullable|string|max:40',
            'admission_year' => 'nullable|digits:4',
            'registration_number' => 'nullable|string|max:60|unique:students,registration_number',
            'password' => 'nullable|string|min:6',
        ]);

        $dept = Department::findOrFail($validated['department_id']);
        $admYear = !empty($validated['admission_year']) ? $validated['admission_year'] : date('Y');
        $session = !empty($validated['session']) ? $validated['session'] : ($admYear . '-' . ((int) $admYear + ($dept->duration_years ?: 3)));
        $regNo = !empty($validated['registration_number'])
            ? trim($validated['registration_number'])
            : Student::generateRegistrationNumber($dept, $admYear, $session);

        $rollNo = !empty($validated['roll_number'])
            ? trim($validated['roll_number'])
            : str_pad((string) (Student::where('department_id', $dept->id)->where('year', $validated['year'])->count() + 1), 2, '0', STR_PAD_LEFT);

        $email = !empty($validated['email'])
            ? trim($validated['email'])
            : strtolower($regNo) . '@gpi.edu.pk';

        $plainPassword = !empty($validated['password']) ? $validated['password'] : 'password';

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => $email,
            'password' => Hash::make($plainPassword),
            'role' => 'student',
            'status' => 'active',
        ]);

        Student::create([
            'user_id' => $user->id,
            'department_id' => $dept->id,
            'roll_number' => $rollNo,
            'registration_number' => $regNo,
            'year' => $validated['year'],
            'session' => $session,
        ]);

        return back()->with('success', "Student '{$user->name}' enrolled into {$dept->code} — {$validated['year']}. Login Reg No: {$regNo} | Password: {$plainPassword}");
    }

    public function assignTeacher(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'department_id' => 'required|exists:departments,id',
            'subject_id' => 'nullable|exists:subjects,id',
        ]);

        $teacher = Teacher::findOrFail($validated['teacher_id']);
        $dept = Department::findOrFail($validated['department_id']);

        $teacher->update(['department_id' => $dept->id]);

        if (!empty($validated['subject_id'])) {
            $subject = Subject::where('id', $validated['subject_id'])
                ->where('department_id', $dept->id)
                ->first();
            if ($subject) {
                $teacher->subjects()->syncWithoutDetaching([$subject->id]);
            }
        }

        return back()->with('success', "Teacher '{$teacher->user->name}' assigned to {$dept->code}.");
    }

    public function storeSubject(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'year' => 'required|string|max:50',
            'code' => 'required|string|max:30',
            'name' => 'required|string|max:255',
            'credit_hours' => 'required|integer|min:1|max:10',
            'theory_marks' => 'nullable|integer|min:0|max:200',
            'practical_marks' => 'nullable|integer|min:0|max:200',
            'teacher_id' => 'nullable|exists:teachers,id',
        ]);

        $dept = Department::findOrFail($validated['department_id']);

        $subject = Subject::create([
            'department_id' => $dept->id,
            'year' => $validated['year'],
            'code' => strtoupper($validated['code']),
            'name' => $validated['name'],
            'credit_hours' => $validated['credit_hours'],
            'theory_marks' => $validated['theory_marks'] ?? 50,
            'practical_marks' => $validated['practical_marks'] ?? 50,
        ]);

        if (!empty($validated['teacher_id'])) {
            $subject->teachers()->syncWithoutDetaching([$validated['teacher_id']]);
        }

        return back()->with('success', "Subject '{$subject->code}: {$subject->name}' added to {$dept->code} ({$validated['year']}).");
    }

    public function storeNotice(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'nullable|exists:departments,id',
            'year' => 'nullable|string|max:50',
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:2000',
            'target_audience' => 'required|in:all,students,teachers,parents',
        ]);

        Notice::create([
            'user_id' => Auth::id(),
            'department_id' => $validated['department_id'] ?: null,
            'year' => $validated['year'] ?: null,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'target_audience' => $validated['target_audience'],
            'published_date' => now()->toDateString(),
            'is_pinned' => true,
        ]);

        return back()->with('success', "Notice '{$validated['title']}' published successfully.");
    }

    public function storeTimetable(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'year' => 'required|string|max:50',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'day_of_week' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
            'period_number' => 'required|integer|min:1|max:8',
            'start_time' => 'required|string|max:30',
            'end_time' => 'required|string|max:30',
            'room' => 'nullable|string|max:60',
        ]);

        Timetable::updateOrCreate(
            [
                'department_id' => $validated['department_id'],
                'year' => $validated['year'],
                'day_of_week' => $validated['day_of_week'],
                'period_number' => $validated['period_number'],
            ],
            [
                'subject_id' => $validated['subject_id'],
                'teacher_id' => $validated['teacher_id'] ?: null,
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'room' => $validated['room'] ?: 'Academic Block',
            ]
        );

        return back()->with('success', "Timetable slot updated for {$validated['day_of_week']} Period {$validated['period_number']}.");
    }
}
