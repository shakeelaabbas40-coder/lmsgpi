<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Attendance;
use App\Models\Complaint;
use App\Models\Department;
use App\Models\Exam;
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

class AdminPanelController extends Controller
{
    public function index(Request $request)
    {
        $departments = Department::with(['academicYears', 'subjects'])
            ->withCount(['students', 'teachers', 'subjects', 'assignments'])
            ->orderBy('id')
            ->get();

        $users = User::orderByRaw("FIELD(role, 'admin', 'teacher', 'student', 'parent')")
            ->orderBy('id')
            ->get();

        $parents = $users->where('role', 'parent')->values();

        $students = Student::with(['user', 'department', 'parent'])
            ->withCount(['attendances', 'marks', 'submissions'])
            ->orderBy('department_id')
            ->orderBy('year')
            ->orderBy('roll_number')
            ->get();

        $teachers = Teacher::with(['user', 'department', 'subjects', 'certifications'])
            ->orderBy('department_id')
            ->orderBy('id')
            ->get();

        $subjects = Subject::with(['department', 'teachers.user'])
            ->orderBy('department_id')
            ->orderBy('year')
            ->orderBy('code')
            ->get();

        $exams = Exam::withCount('marks')->latest('id')->get();
        $marks = Mark::with(['exam', 'student.user', 'student.department', 'subject'])
            ->latest('id')
            ->take(100)
            ->get();

        $attendances = Attendance::with(['student.user', 'student.department', 'subject', 'teacher.user'])
            ->latest('date')
            ->latest('id')
            ->take(100)
            ->get();

        $assignments = Assignment::with(['department', 'subject', 'teacher.user'])
            ->withCount('submissions')
            ->latest('id')
            ->get();

        $submissions = AssignmentSubmission::with(['assignment.subject', 'assignment.department', 'student.user'])
            ->latest('submitted_at')
            ->take(50)
            ->get();

        $timetables = Timetable::with(['department', 'subject', 'teacher.user'])
            ->orderBy('department_id')
            ->orderBy('year')
            ->orderByRaw("FIELD(day_of_week, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday')")
            ->orderBy('period_number')
            ->get();

        $notices = Notice::with(['author', 'department'])
            ->orderByDesc('is_pinned')
            ->latest('published_date')
            ->latest('id')
            ->get();

        $complaints = Complaint::with('department')->latest('id')->get();

        $attTotal = Attendance::count();
        $attPresent = Attendance::whereIn('status', ['present', 'leave'])->count();

        $stats = [
            'users_count' => $users->count(),
            'students_count' => $students->count(),
            'teachers_count' => $teachers->count(),
            'parents_count' => $parents->count(),
            'departments_count' => $departments->count(),
            'subjects_count' => $subjects->count(),
            'exams_count' => $exams->count(),
            'assignments_count' => $assignments->count(),
            'submissions_count' => AssignmentSubmission::count(),
            'notices_count' => $notices->count(),
            'complaints_count' => $complaints->count(),
            'attendance_rate' => $attTotal > 0 ? round(($attPresent / $attTotal) * 100, 1) : 100.0,
        ];

        $activeTab = $request->query('tab', session('admin_tab', 'overview'));

        $deptRegInfo = $departments->mapWithKeys(function (Department $dept) {
            return [
                $dept->id => [
                    'code' => $dept->code,
                    'tag' => Student::departmentTag($dept),
                    'next_2023' => Student::generateRegistrationNumber($dept, '2023'),
                    'next_2024' => Student::generateRegistrationNumber($dept, '2024'),
                    'next_2025' => Student::generateRegistrationNumber($dept, '2025'),
                    'next_2026' => Student::generateRegistrationNumber($dept, '2026'),
                ],
            ];
        });

        return view('admin.panel', compact(
            'stats',
            'departments',
            'users',
            'parents',
            'students',
            'teachers',
            'subjects',
            'exams',
            'marks',
            'attendances',
            'assignments',
            'submissions',
            'timetables',
            'notices',
            'complaints',
            'activeTab',
            'deptRegInfo'
        ));
    }

    protected function backToTab(string $tab, string $message)
    {
        return redirect()->route('admin.panel', ['tab' => $tab])->with('success', $message);
    }

    // ==================== USERS CRUD ====================

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => 'required|in:admin,teacher,student,parent',
            'phone' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'status' => $validated['status'],
            'password' => Hash::make($validated['password']),
        ]);

        return $this->backToTab('users', "User '{$user->name}' ({$user->role}) created successfully.");
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,teacher,student,parent',
            'phone' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
            'password' => 'nullable|string|min:6',
        ]);

        $data = [
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'status' => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return $this->backToTab('users', "User '{$user->name}' updated.");
    }

    public function destroyUser(User $user)
    {
        if ((int) $user->id === (int) Auth::id()) {
            return redirect()->route('admin.panel', ['tab' => 'users'])
                ->withErrors(['user' => 'You cannot delete the currently signed-in admin account.']);
        }

        $name = $user->name;
        $user->delete();

        return $this->backToTab('users', "User '{$name}' deleted.");
    }

    // ==================== STUDENTS CRUD ====================

    public function storeStudent(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:50',
            'department_id' => 'required|exists:departments,id',
            'parent_id' => 'nullable|exists:users,id',
            'year' => 'required|string|max:50',
            'admission_year' => 'nullable|digits:4',
            'roll_number' => 'nullable|string|max:20',
            'session' => 'nullable|string|max:40',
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
            : strtolower(preg_replace('/[^A-Za-z0-9._-]/', '', $regNo)) . '@gpi.edu.pk';

        if (User::where('email', $email)->exists()) {
            $email = strtolower(preg_replace('/[^A-Za-z0-9._-]/', '', $regNo)) . '.' . time() . '@gpi.edu.pk';
        }

        $plainPassword = !empty($validated['password']) ? $validated['password'] : 'password';

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => $email,
            'phone' => $validated['phone'] ?? null,
            'role' => 'student',
            'status' => 'active',
            'password' => Hash::make($plainPassword),
        ]);

        $student = Student::create([
            'user_id' => $user->id,
            'parent_id' => !empty($validated['parent_id']) ? $validated['parent_id'] : null,
            'department_id' => $dept->id,
            'roll_number' => $rollNo,
            'registration_number' => $regNo,
            'year' => $validated['year'],
            'session' => $session,
        ]);

        return redirect()
            ->route('admin.panel', ['tab' => 'students'])
            ->with('success', "Student profile created for {$user->name} ({$dept->code})!")
            ->with('student_credentials', [
                'name' => $user->name,
                'department' => $dept->name,
                'year' => $student->year,
                'reg_no' => $student->registration_number,
                'email' => $user->email,
                'password' => $plainPassword,
            ]);
    }

    public function updateStudent(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $student->user_id,
            'phone' => 'nullable|string|max:50',
            'department_id' => 'required|exists:departments,id',
            'parent_id' => 'nullable|exists:users,id',
            'year' => 'required|string|max:50',
            'roll_number' => 'required|string|max:20',
            'registration_number' => 'required|string|max:60|unique:students,registration_number,' . $student->id,
            'session' => 'nullable|string|max:40',
            'password' => 'nullable|string|min:6',
        ]);

        if ($student->user) {
            $userData = [
                'name' => trim($validated['name']),
                'email' => trim($validated['email']),
                'phone' => $validated['phone'] ?? $student->user->phone,
            ];
            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }
            $student->user->update($userData);
        }

        $student->update([
            'department_id' => $validated['department_id'],
            'parent_id' => $validated['parent_id'] ?: null,
            'year' => $validated['year'],
            'roll_number' => trim($validated['roll_number']),
            'registration_number' => trim($validated['registration_number']),
            'session' => $validated['session'] ?: $student->session,
        ]);

        return $this->backToTab('students', "Student '{$validated['name']}' updated.");
    }

    public function destroyStudent(Student $student)
    {
        $name = $student->user?->name ?? 'Student';
        $user = $student->user;
        $student->delete();
        if ($user && $user->role === 'student') {
            $user->delete();
        }

        return $this->backToTab('students', "Student '{$name}' removed.");
    }

    // ==================== TEACHERS CRUD ====================

    public function storeTeacher(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:50',
            'password' => 'nullable|string|min:6',
            'department_id' => 'nullable|exists:departments,id',
            'employee_id' => 'required|string|max:50|unique:teachers,employee_id',
            'designation' => 'required|string|max:255',
            'qualification' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'office' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:2000',
            'skills' => 'nullable|string|max:1000',
            'subject_ids' => 'nullable|array',
            'subject_ids.*' => 'exists:subjects,id',
            'photo_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => $validated['phone'] ?? null,
            'role' => 'teacher',
            'status' => 'active',
            'password' => Hash::make($validated['password'] ?: 'password'),
        ]);

        $photoPath = null;
        if ($request->hasFile('photo_file')) {
            $dir = public_path('images/faculty');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('photo_file');
            $filename = 'teacher_new_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $photoPath = 'images/faculty/' . $filename;
        }

        $teacher = Teacher::create([
            'user_id' => $user->id,
            'department_id' => $validated['department_id'] ?: null,
            'employee_id' => strtoupper(trim($validated['employee_id'])),
            'designation' => $validated['designation'],
            'qualification' => $validated['qualification'] ?? null,
            'specialization' => $validated['specialization'] ?? null,
            'experience' => $validated['experience'] ?? null,
            'office' => $validated['office'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'skills' => $validated['skills'] ?? null,
            'photo_path' => $photoPath,
        ]);

        if (!empty($validated['subject_ids'])) {
            $teacher->subjects()->sync($validated['subject_ids']);
        }

        return $this->backToTab('teachers', "Teacher '{$user->name}' ({$teacher->employee_id}) added.");
    }

    public function updateTeacher(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $teacher->user_id,
            'phone' => 'nullable|string|max:50',
            'password' => 'nullable|string|min:6',
            'department_id' => 'nullable|exists:departments,id',
            'employee_id' => 'required|string|max:50|unique:teachers,employee_id,' . $teacher->id,
            'designation' => 'required|string|max:255',
            'qualification' => 'nullable|string|max:500',
            'specialization' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'office' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:2000',
            'skills' => 'nullable|string|max:1000',
            'subject_ids' => 'nullable|array',
            'subject_ids.*' => 'exists:subjects,id',
            'photo_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($teacher->user) {
            $userData = [
                'name' => trim($validated['name']),
                'email' => trim($validated['email']),
                'phone' => $validated['phone'] ?? $teacher->user->phone,
            ];
            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }
            $teacher->user->update($userData);
        }

        $photoPath = $teacher->photo_path;
        if ($request->hasFile('photo_file')) {
            $dir = public_path('images/faculty');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('photo_file');
            $filename = 'teacher_' . $teacher->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $photoPath = 'images/faculty/' . $filename;
        }

        $teacher->update([
            'department_id' => $validated['department_id'] ?: null,
            'employee_id' => strtoupper(trim($validated['employee_id'])),
            'designation' => $validated['designation'],
            'qualification' => $validated['qualification'] ?? null,
            'specialization' => $validated['specialization'] ?? null,
            'experience' => $validated['experience'] ?? null,
            'office' => $validated['office'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'skills' => $validated['skills'] ?? null,
            'photo_path' => $photoPath,
        ]);

        if ($request->has('sync_subjects')) {
            $teacher->subjects()->sync($validated['subject_ids'] ?? []);
        }

        return $this->backToTab('teachers', "Teacher '{$validated['name']}' updated.");
    }

    public function destroyTeacher(Teacher $teacher)
    {
        $name = $teacher->user?->name ?? 'Teacher';
        $user = $teacher->user;
        $teacher->delete();
        if ($user && $user->role === 'teacher') {
            $user->delete();
        }

        return $this->backToTab('teachers', "Teacher '{$name}' removed.");
    }

    // ==================== DEPARTMENTS & SUBJECTS CRUD ====================

    public function destroyDepartment(Department $department)
    {
        $name = $department->name;
        $department->delete();

        return $this->backToTab('academics', "Department '{$name}' deleted.");
    }

    public function updateSubject(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'year' => 'required|string|max:50',
            'code' => 'required|string|max:30',
            'name' => 'required|string|max:255',
            'credit_hours' => 'required|integer|min:1|max:10',
            'theory_marks' => 'nullable|integer|min:0|max:200',
            'practical_marks' => 'nullable|integer|min:0|max:200',
        ]);

        $subject->update([
            'department_id' => $validated['department_id'],
            'year' => $validated['year'],
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'credit_hours' => $validated['credit_hours'],
            'theory_marks' => $validated['theory_marks'] ?? 50,
            'practical_marks' => $validated['practical_marks'] ?? 50,
        ]);

        return $this->backToTab('academics', "Subject '{$subject->code}' updated.");
    }

    public function destroySubject(Subject $subject)
    {
        $code = $subject->code;
        $subject->delete();

        return $this->backToTab('academics', "Subject '{$code}' deleted.");
    }

    // ==================== EXAMS & MARKS CRUD ====================

    public function storeExam(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'term' => 'required|string|max:100',
            'year' => 'required|in:1st Year,2nd Year,3rd Year',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'is_published' => 'nullable|boolean',
        ]);

        $exam = Exam::create([
            'title' => $validated['title'],
            'term' => $validated['term'],
            'year' => $validated['year'],
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'is_published' => $request->boolean('is_published', true),
        ]);

        return $this->backToTab('exams', "Exam '{$exam->title}' created.");
    }

    public function toggleExamPublish(Exam $exam)
    {
        $exam->update(['is_published' => !$exam->is_published]);
        $state = $exam->is_published ? 'published' : 'hidden';

        return $this->backToTab('exams', "Exam '{$exam->title}' is now {$state}.");
    }

    public function destroyExam(Exam $exam)
    {
        $title = $exam->title;
        $exam->delete();

        return $this->backToTab('exams', "Exam '{$title}' deleted.");
    }

    public function storeMark(Request $request)
    {
        $validated = $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'total_marks' => 'required|numeric|min:1|max:500',
            'obtained_marks' => 'required|numeric|min:0|max:500',
            'remarks' => 'nullable|string|max:255',
        ]);

        $grade = Mark::calculateGrade((float) $validated['obtained_marks'], (float) $validated['total_marks']);

        Mark::updateOrCreate(
            [
                'exam_id' => $validated['exam_id'],
                'student_id' => $validated['student_id'],
                'subject_id' => $validated['subject_id'],
            ],
            [
                'total_marks' => $validated['total_marks'],
                'obtained_marks' => min($validated['obtained_marks'], $validated['total_marks']),
                'grade' => $grade,
                'remarks' => $validated['remarks'] ?? ($grade === 'F' ? 'Needs improvement' : 'Satisfactory'),
            ]
        );

        return $this->backToTab('exams', 'Student marks recorded and grade calculated.');
    }

    public function destroyMark(Mark $mark)
    {
        $mark->delete();

        return $this->backToTab('exams', 'Mark record deleted.');
    }

    // ==================== ATTENDANCE CRUD ====================

    public function storeAttendance(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,leave',
            'remarks' => 'nullable|string|max:255',
        ]);

        Attendance::updateOrCreate(
            [
                'student_id' => $validated['student_id'],
                'subject_id' => $validated['subject_id'],
                'date' => $validated['date'],
            ],
            [
                'teacher_id' => $validated['teacher_id'] ?: null,
                'status' => $validated['status'],
                'remarks' => $validated['remarks'] ?? null,
            ]
        );

        return $this->backToTab('attendance', 'Attendance record saved.');
    }

    public function destroyAttendance(Attendance $attendance)
    {
        $attendance->delete();

        return $this->backToTab('attendance', 'Attendance entry removed.');
    }

    // ==================== ASSIGNMENTS & SUBMISSIONS ====================

    public function storeAssignment(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'due_date' => 'required|date',
            'total_marks' => 'required|integer|min:1|max:200',
        ]);

        $subject = Subject::findOrFail($validated['subject_id']);

        Assignment::create([
            'department_id' => $subject->department_id,
            'subject_id' => $subject->id,
            'teacher_id' => $validated['teacher_id'] ?: null,
            'year' => $subject->year,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'due_date' => $validated['due_date'],
            'total_marks' => $validated['total_marks'],
            'status' => 'active',
        ]);

        return $this->backToTab('assignments', "Assignment '{$validated['title']}' created.");
    }

    public function destroyAssignment(Assignment $assignment)
    {
        $title = $assignment->title;
        $assignment->delete();

        return $this->backToTab('assignments', "Assignment '{$title}' deleted.");
    }

    public function gradeSubmission(Request $request, AssignmentSubmission $submission)
    {
        $validated = $request->validate([
            'obtained_marks' => 'required|numeric|min:0|max:200',
            'feedback' => 'nullable|string|max:500',
        ]);

        $submission->update([
            'obtained_marks' => $validated['obtained_marks'],
            'feedback' => $validated['feedback'] ?? 'Reviewed',
            'status' => 'graded',
        ]);

        return $this->backToTab('assignments', 'Submission graded successfully.');
    }

    // ==================== TIMETABLE & NOTICES ====================

    public function destroyTimetable(Timetable $timetable)
    {
        $timetable->delete();

        return $this->backToTab('schedule', 'Timetable slot removed.');
    }

    public function toggleNoticePin(Notice $notice)
    {
        $notice->update(['is_pinned' => !$notice->is_pinned]);

        return $this->backToTab('schedule', 'Notice pin state updated.');
    }

    public function destroyNotice(Notice $notice)
    {
        $notice->delete();

        return $this->backToTab('schedule', 'Notice deleted.');
    }

    // ==================== COMPLAINTS MANAGEMENT ====================

    public function updateComplaint(Request $request, Complaint $complaint)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,in_review,resolved',
            'admin_reply' => 'nullable|string|max:2000',
        ]);

        $complaint->update([
            'status' => $validated['status'],
            'admin_reply' => $validated['admin_reply'] ?? $complaint->admin_reply,
            'resolved_at' => $validated['status'] === 'resolved' ? now() : null,
        ]);

        return $this->backToTab('complaints', "Complaint {$complaint->tracking_code} updated.");
    }

    public function destroyComplaint(Complaint $complaint)
    {
        $code = $complaint->tracking_code;
        $complaint->delete();

        return $this->backToTab('complaints', "Complaint {$code} deleted.");
    }
}
