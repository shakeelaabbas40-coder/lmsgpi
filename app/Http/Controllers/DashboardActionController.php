<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Mark;
use App\Models\Notice;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardActionController extends Controller
{
    /**
     * Teacher/Admin: Mark attendance directly from Dashboard.
     */
    public function storeAttendance(Request $request)
    {
        $user = Auth::user();
        abort_unless($user && ($user->isTeacher() || $user->isAdmin()), 403);

        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,leave',
            'remarks' => 'nullable|string|max:255',
        ]);

        $teacher = $user->teacher;
        $student = Student::with('user')->findOrFail($validated['student_id']);
        $subject = Subject::findOrFail($validated['subject_id']);

        if ($user->isTeacher() && $teacher && $teacher->department_id && (int) $student->department_id !== (int) $teacher->department_id) {
            abort(403, 'You can only mark attendance for students in your department.');
        }

        Attendance::updateOrCreate(
            [
                'student_id' => $student->id,
                'subject_id' => $subject->id,
                'date' => $validated['date'],
            ],
            [
                'teacher_id' => $teacher?->id,
                'status' => $validated['status'],
                'remarks' => $validated['remarks'] ?? null,
            ]
        );

        return back()->with('success', "Attendance marked ({$validated['status']}) for {$student->user->name} in {$subject->code}.");
    }

    /**
     * Teacher/Admin: Record or update exam marks directly from Dashboard.
     */
    public function storeMark(Request $request)
    {
        $user = Auth::user();
        abort_unless($user && ($user->isTeacher() || $user->isAdmin()), 403);

        $validated = $request->validate([
            'exam_id' => 'nullable|exists:exams,id',
            'subject_id' => 'required|exists:subjects,id',
            'student_id' => 'required|exists:students,id',
            'total_marks' => 'required|numeric|min:1|max:500',
            'obtained_marks' => 'required|numeric|min:0|max:500',
            'remarks' => 'nullable|string|max:255',
        ]);

        $student = Student::with('user')->findOrFail($validated['student_id']);
        $subject = Subject::findOrFail($validated['subject_id']);

        $teacher = $user->teacher;
        if ($user->isTeacher() && $teacher && $teacher->department_id && (int) $student->department_id !== (int) $teacher->department_id) {
            abort(403, 'You can only record marks for students in your department.');
        }

        $examId = $validated['exam_id'] ?? null;
        if (!$examId) {
            $exam = Exam::firstOrCreate(
                ['title' => 'Mid-Term Examination ' . date('Y'), 'year' => $student->year],
                ['term' => 'Mid Term', 'start_date' => now()->toDateString(), 'is_published' => true]
            );
            $examId = $exam->id;
        }

        $obtained = min((float) $validated['obtained_marks'], (float) $validated['total_marks']);
        $grade = Mark::calculateGrade($obtained, (float) $validated['total_marks']);

        Mark::updateOrCreate(
            [
                'exam_id' => $examId,
                'student_id' => $student->id,
                'subject_id' => $subject->id,
            ],
            [
                'total_marks' => $validated['total_marks'],
                'obtained_marks' => $obtained,
                'grade' => $grade,
                'remarks' => $validated['remarks'] ?? ($grade === 'F' ? 'Needs improvement' : 'Good standing'),
            ]
        );

        return back()->with('success', "Marks saved for {$student->user->name} in {$subject->code} (Grade: {$grade}).");
    }

    /**
     * Teacher/Admin: Publish a new Assignment directly from Dashboard.
     */
    public function storeAssignment(Request $request)
    {
        $user = Auth::user();
        abort_unless($user && ($user->isTeacher() || $user->isAdmin()), 403);

        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1500',
            'due_date' => 'required|date',
            'total_marks' => 'required|integer|min:1|max:200',
        ]);

        $subject = Subject::findOrFail($validated['subject_id']);
        $teacher = $user->teacher;

        Assignment::create([
            'department_id' => $subject->department_id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher?->id,
            'year' => $subject->year,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'due_date' => $validated['due_date'],
            'total_marks' => $validated['total_marks'],
            'status' => 'active',
        ]);

        return back()->with('success', "Assignment '{$validated['title']}' published for {$subject->code}.");
    }

    /**
     * Teacher/Admin: Grade a student's Assignment Submission.
     */
    public function gradeSubmission(Request $request, AssignmentSubmission $submission)
    {
        $user = Auth::user();
        abort_unless($user && ($user->isTeacher() || $user->isAdmin()), 403);

        $validated = $request->validate([
            'obtained_marks' => 'required|numeric|min:0|max:200',
            'feedback' => 'nullable|string|max:500',
        ]);

        $submission->update([
            'obtained_marks' => $validated['obtained_marks'],
            'feedback' => $validated['feedback'] ?? 'Evaluated by faculty',
            'status' => 'graded',
        ]);

        return back()->with('success', 'Student submission graded.');
    }

    /**
     * Teacher/Admin: Post a notice directly from Dashboard.
     */
    public function storeNotice(Request $request)
    {
        $user = Auth::user();
        abort_unless($user && ($user->isTeacher() || $user->isAdmin()), 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:2000',
            'target_audience' => 'required|in:all,students,teachers,parents',
            'year' => 'nullable|string|max:50',
        ]);

        Notice::create([
            'user_id' => $user->id,
            'department_id' => $user->teacher?->department_id,
            'year' => $validated['year'] ?: null,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'target_audience' => $validated['target_audience'],
            'published_date' => now()->toDateString(),
            'is_pinned' => false,
        ]);

        return back()->with('success', "Notice '{$validated['title']}' posted.");
    }

    /**
     * Student: Submit or update an assignment solution.
     */
    public function submitAssignment(Request $request, Assignment $assignment)
    {
        $user = Auth::user();
        abort_unless($user && $user->isStudent() && $user->student, 403);

        $student = $user->student;
        if ((int) $student->department_id !== (int) $assignment->department_id || $student->year !== $assignment->year) {
            abort(403, 'This assignment does not belong to your class.');
        }

        $validated = $request->validate([
            'submission_notes' => 'nullable|string|max:2000',
            'submission_file' => 'nullable|file|mimes:pdf,doc,docx,zip,sql,txt,jpg,jpeg,png|max:10240',
        ]);

        if (empty($validated['submission_notes']) && !$request->hasFile('submission_file')) {
            return back()->withErrors(['submission' => 'Please attach a solution file or enter submission notes.']);
        }

        $existing = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->where('student_id', $student->id)
            ->first();

        $filePath = $existing?->file_path;
        if ($request->hasFile('submission_file')) {
            $dir = public_path('uploads/submissions');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('submission_file');
            $filename = 'sub_' . $assignment->id . '_' . $student->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $filePath = 'uploads/submissions/' . $filename;
        }

        AssignmentSubmission::updateOrCreate(
            [
                'assignment_id' => $assignment->id,
                'student_id' => $student->id,
            ],
            [
                'file_path' => $filePath,
                'submission_notes' => $validated['submission_notes'] ?? $existing?->submission_notes,
                'status' => $existing?->status === 'graded' ? 'graded' : 'submitted',
                'submitted_at' => now(),
            ]
        );

        return back()->with('success', "Assignment '{$assignment->title}' submitted successfully!");
    }
}
