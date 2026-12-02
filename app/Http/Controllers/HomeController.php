<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Exam;
use App\Models\Mark;
use App\Models\Notice;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard according to role.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = Auth::user();

        // 1. Admin Role Dashboard
        if ($user->isAdmin()) {
            $stats = [
                'students_count' => Student::count(),
                'teachers_count' => Teacher::count(),
                'departments_count' => Department::count(),
                'subjects_count' => Subject::count(),
                'notices_count' => Notice::count(),
                'exams_count' => Exam::count(),
            ];

            $departments = Department::withCount(['students', 'teachers', 'subjects'])->get();
            $recentNotices = Notice::with('author')->latest()->take(10)->get();
            $allStudents = Student::with(['user', 'department', 'parent'])->get();
            $allTeachers = Teacher::with(['user', 'department', 'subjects'])->get();
            $allSubjects = Subject::with('department')->get();

            return view('home', compact('user', 'stats', 'departments', 'recentNotices', 'allStudents', 'allTeachers', 'allSubjects'));
        }

        // 2. Teacher Role Dashboard
        if ($user->isTeacher()) {
            $teacher = $user->teacher()->with(['department', 'subjects.department', 'certifications'])->first();
            $assignedSubjects = $teacher ? $teacher->subjects : collect();
            $studentsInDept = $teacher ? Student::where('department_id', $teacher->department_id)->with('user')->get() : collect();
            $recentAttendance = $teacher ? Attendance::where('teacher_id', $teacher->id)->with(['student.user', 'subject'])->latest('date')->take(15)->get() : collect();
            $notices = Notice::whereIn('target_audience', ['all', 'teachers'])->latest()->take(10)->get();

            return view('home', compact('user', 'teacher', 'assignedSubjects', 'studentsInDept', 'recentAttendance', 'notices'));
        }

        // 3. Parent Role Dashboard
        if ($user->isParent()) {
            $children = Student::where('parent_id', $user->id)
                ->with(['user', 'department', 'attendances.subject', 'marks.subject', 'marks.exam'])
                ->get();

            $child = $children->first();
            $childAttendances = $child ? $child->attendances()->with(['subject', 'teacher.user'])->latest('date')->get() : collect();
            $childMarks = $child ? $child->marks()->with(['subject', 'exam'])->get() : collect();
            $notices = Notice::whereIn('target_audience', ['all', 'parents'])->latest()->take(10)->get();

            return view('home', compact('user', 'children', 'child', 'childAttendances', 'childMarks', 'notices'));
        }

        // 4. Student Role Dashboard (e.g. Shakeela - Roll No 03)
        $student = $user->student()->with(['department', 'parent', 'attendances.subject', 'marks.subject', 'marks.exam'])->first();
        $subjects = $student ? Subject::where('department_id', $student->department_id)->where('year', $student->year)->with('teachers.user')->get() : collect();
        $attendances = $student ? $student->attendances()->with(['subject', 'teacher.user'])->latest('date')->get() : collect();
        $marks = $student ? $student->marks()->with(['subject', 'exam'])->get() : collect();
        $notices = Notice::whereIn('target_audience', ['all', 'students'])->latest()->take(10)->get();

        return view('home', compact('user', 'student', 'subjects', 'attendances', 'marks', 'notices'));
    }
}
