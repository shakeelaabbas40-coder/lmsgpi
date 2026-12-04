<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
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
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        // 1. Admin Role Dashboard
        if ($user->isAdmin()) {
            $stats = [
                'users_count' => User::count(),
                'students_count' => Student::count(),
                'teachers_count' => Teacher::count(),
                'departments_count' => Department::count(),
                'subjects_count' => Subject::count(),
                'notices_count' => Notice::count(),
                'exams_count' => Exam::count(),
                'assignments_count' => Assignment::count(),
                'submissions_count' => AssignmentSubmission::count(),
            ];

            $departments = Department::withCount(['students', 'teachers', 'subjects'])->get();
            $recentNotices = Notice::with('author')->orderByDesc('is_pinned')->latest('published_date')->take(10)->get();
            $allStudents = Student::with(['user', 'department', 'parent'])->get();
            $allTeachers = Teacher::with(['user', 'department', 'subjects'])->get();
            $allSubjects = Subject::with('department')->get();

            return view('home', compact('user', 'stats', 'departments', 'recentNotices', 'allStudents', 'allTeachers', 'allSubjects'));
        }

        // 2. Teacher Role Dashboard
        if ($user->isTeacher()) {
            $teacher = $user->teacher()->with(['department', 'subjects.department', 'certifications'])->first();
            $assignedSubjects = $teacher ? $teacher->subjects : collect();
            $deptSubjects = $teacher && $teacher->department_id
                ? Subject::where('department_id', $teacher->department_id)->orderBy('year')->orderBy('code')->get()
                : collect();
            $actionSubjects = $assignedSubjects->isNotEmpty() ? $assignedSubjects : $deptSubjects;

            $studentsInDept = $teacher && $teacher->department_id
                ? Student::where('department_id', $teacher->department_id)->with('user')->orderBy('year')->orderBy('roll_number')->get()
                : Student::with('user')->orderBy('roll_number')->get();

            $recentAttendance = $teacher
                ? Attendance::where('teacher_id', $teacher->id)->with(['student.user', 'subject'])->latest('date')->latest('id')->take(20)->get()
                : collect();

            $exams = Exam::latest('id')->get();
            $recentMarks = Mark::whereIn('student_id', $studentsInDept->pluck('id'))
                ->with(['student.user', 'subject', 'exam'])
                ->latest('id')
                ->take(20)
                ->get();

            $teacherAssignments = Assignment::where(function ($q) use ($teacher, $actionSubjects) {
                if ($teacher) {
                    $q->where('teacher_id', $teacher->id);
                }
                if ($actionSubjects->isNotEmpty()) {
                    $q->orWhereIn('subject_id', $actionSubjects->pluck('id'));
                }
            })
                ->with(['subject', 'submissions.student.user'])
                ->latest('id')
                ->get();

            $notices = Notice::where(function ($q) use ($teacher, $user) {
                $q->whereIn('target_audience', ['all', 'teachers'])
                    ->orWhere('user_id', $user->id);
                if ($teacher && $teacher->department_id) {
                    $q->where(function ($dq) use ($teacher) {
                        $dq->whereNull('department_id')->orWhere('department_id', $teacher->department_id);
                    });
                }
            })->latest('published_date')->take(10)->get();

            return view('home', compact(
                'user',
                'teacher',
                'assignedSubjects',
                'actionSubjects',
                'studentsInDept',
                'recentAttendance',
                'exams',
                'recentMarks',
                'teacherAssignments',
                'notices'
            ));
        }

        // 3. Parent Role Dashboard
        if ($user->isParent()) {
            $children = Student::where('parent_id', $user->id)
                ->with(['user', 'department', 'attendances.subject', 'marks.subject', 'marks.exam', 'submissions'])
                ->get();

            $selectedChildId = $request->query('child_id');
            $child = $selectedChildId
                ? ($children->firstWhere('id', (int) $selectedChildId) ?? $children->first())
                : $children->first();

            $childAttendances = $child ? $child->attendances()->with(['subject', 'teacher.user'])->latest('date')->get() : collect();
            $childMarks = $child ? $child->marks()->with(['subject', 'exam'])->get() : collect();
            $childAssignments = $child
                ? Assignment::where('department_id', $child->department_id)
                    ->where('year', $child->year)
                    ->with(['subject', 'teacher.user', 'submissions' => fn ($q) => $q->where('student_id', $child->id)])
                    ->latest('id')
                    ->get()
                : collect();

            $notices = Notice::whereIn('target_audience', ['all', 'parents'])->latest('published_date')->take(10)->get();

            return view('home', compact('user', 'children', 'child', 'childAttendances', 'childMarks', 'childAssignments', 'notices'));
        }

        // 4. Student Role Dashboard
        $student = $user->student()->with(['department', 'parent', 'attendances.subject', 'marks.subject', 'marks.exam'])->first();
        $subjects = $student
            ? Subject::where('department_id', $student->department_id)->where('year', $student->year)->with('teachers.user')->get()
            : collect();

        $deptTeachers = $student && $student->department_id
            ? Teacher::where('department_id', $student->department_id)->with('user')->orderBy('id')->get()
            : collect();
        $primaryMentor = $deptTeachers->first();
        $secondaryMentor = $deptTeachers->skip(1)->first();

        $assignments = $student
            ? Assignment::where('department_id', $student->department_id)
                ->where('year', $student->year)
                ->with(['subject', 'teacher.user', 'submissions' => fn ($q) => $q->where('student_id', $student->id)])
                ->latest('id')
                ->get()
            : collect();

        $attendances = $student ? $student->attendances()->with(['subject', 'teacher.user'])->latest('date')->get() : collect();
        $marks = $student ? $student->marks()->with(['subject', 'exam'])->get() : collect();

        $totMax = (float) $marks->sum('total_marks');
        $totObt = (float) $marks->sum('obtained_marks');
        $marksPct = $totMax > 0 ? round(($totObt / $totMax) * 100, 1) : 0;
        $termStanding = $totMax > 0 ? Mark::calculateGrade($totObt, $totMax) : 'N/A';

        $notices = Notice::whereIn('target_audience', ['all', 'students'])
            ->when($student && $student->department_id, function ($q) use ($student) {
                $q->where(function ($dq) use ($student) {
                    $dq->whereNull('department_id')->orWhere('department_id', $student->department_id);
                });
            })
            ->latest('published_date')
            ->take(10)
            ->get();

        return view('home', compact(
            'user',
            'student',
            'subjects',
            'primaryMentor',
            'secondaryMentor',
            'assignments',
            'attendances',
            'marks',
            'marksPct',
            'termStanding',
            'notices'
        ));
    }
}
