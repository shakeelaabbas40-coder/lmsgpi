<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Department;
use App\Models\Exam;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortalServiceController extends Controller
{
    public function contact()
    {
        return view('portal.contact');
    }

    public function tutorials()
    {
        return view('portal.tutorials');
    }

    public function policies()
    {
        return view('portal.policies');
    }

    public function challan(Request $request)
    {
        $departments = Department::where('is_active', true)->orderBy('id')->get();
        $categories = [
            'Admission Fee' => ['amount' => 4500, 'icon' => 'bi-person-plus-fill', 'color' => 'primary'],
            'Semester Fee' => ['amount' => 3500, 'icon' => 'bi-journal-bookmark-fill', 'color' => 'info'],
            'Examination Fee' => ['amount' => 2200, 'icon' => 'bi-file-earmark-check-fill', 'color' => 'success'],
            'Supply / Improvement Fee' => ['amount' => 1500, 'icon' => 'bi-arrow-repeat', 'color' => 'warning'],
            'Duplicate ID Card' => ['amount' => 500, 'icon' => 'bi-person-badge-fill', 'color' => 'danger'],
            'Transcript / Result Card' => ['amount' => 1000, 'icon' => 'bi-award-fill', 'color' => 'purple'],
            'Certificate Fee' => ['amount' => 1200, 'icon' => 'bi-patch-check-fill', 'color' => 'teal'],
            'Migration / NOC Fee' => ['amount' => 1500, 'icon' => 'bi-arrow-left-right', 'color' => 'orange'],
            'Library Fine' => ['amount' => 300, 'icon' => 'bi-book-fill', 'color' => 'secondary'],
            'Lab Fee' => ['amount' => 1000, 'icon' => 'bi-cpu-fill', 'color' => 'primary'],
            'Short Course Fee' => ['amount' => 3000, 'icon' => 'bi-laptop-fill', 'color' => 'success'],
            'Verification Fee' => ['amount' => 800, 'icon' => 'bi-shield-check', 'color' => 'info'],
        ];

        $challanData = null;
        if ($request->filled('category') && $request->filled('student_name')) {
            $cat = $request->input('category');
            $amount = $categories[$cat]['amount'] ?? 1500;
            $challanData = [
                'challan_no' => 'GPI-' . date('Y') . '-' . strtoupper(substr(md5($request->input('student_name') . $cat . date('Ymd')), 0, 6)),
                'category' => $cat,
                'amount' => $amount,
                'student_name' => $request->input('student_name'),
                'reg_no' => $request->input('registration_number') ?: 'N/A',
                'department' => $request->input('department_name') ?: 'GPI Gilgit',
                'year' => $request->input('year') ?: 'DAE Program',
                'due_date' => now()->addDays(10)->format('d M, Y'),
                'issue_date' => now()->format('d M, Y'),
            ];
        }

        $loggedStudent = Auth::check() ? Auth::user()->student()->with(['user', 'department'])->first() : null;

        return view('portal.challan', compact('departments', 'categories', 'challanData', 'loggedStudent'));
    }

    public function admitCard(Request $request)
    {
        $student = null;
        $subjects = collect();
        $exam = Exam::where('is_published', true)->latest('id')->first();
        $searchedReg = trim((string) $request->query('reg_no', ''));

        if ($searchedReg !== '') {
            $student = Student::whereRaw('LOWER(registration_number) = ?', [strtolower($searchedReg)])
                ->with(['user', 'department'])
                ->first();
        } elseif (Auth::check() && Auth::user()->isStudent()) {
            $student = Auth::user()->student()->with(['user', 'department'])->first();
            $searchedReg = $student?->registration_number ?? '';
        }

        if ($student) {
            $subjects = Subject::where('department_id', $student->department_id)
                ->where('year', $student->year)
                ->orderBy('code')
                ->get();
        }

        return view('portal.admit-card', compact('student', 'subjects', 'exam', 'searchedReg'));
    }

    public function complaints(Request $request)
    {
        $departments = Department::where('is_active', true)->orderBy('id')->get();
        $loggedStudent = Auth::check() ? Auth::user()->student()->with(['user', 'department'])->first() : null;
        $trackingCode = trim((string) $request->query('tracking_code', ''));
        $trackedComplaint = $trackingCode !== ''
            ? Complaint::whereRaw('LOWER(tracking_code) = ?', [strtolower($trackingCode)])->with('department')->first()
            : null;

        return view('portal.complaints', compact('departments', 'loggedStudent', 'trackingCode', 'trackedComplaint'));
    }

    public function storeComplaint(Request $request)
    {
        $validated = $request->validate([
            'student_name' => 'required|string|max:255',
            'registration_number' => 'nullable|string|max:60',
            'department_id' => 'nullable|exists:departments,id',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'category' => 'required|string|max:100',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:3000',
        ]);

        $complaint = Complaint::create([
            'tracking_code' => Complaint::generateTrackingCode(),
            'student_name' => trim($validated['student_name']),
            'registration_number' => $validated['registration_number'] ?? null,
            'department_id' => !empty($validated['department_id']) ? $validated['department_id'] : null,
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'category' => $validated['category'],
            'subject' => trim($validated['subject']),
            'message' => trim($validated['message']),
            'status' => 'pending',
        ]);

        return redirect()
            ->route('portal.complaints', ['tracking_code' => $complaint->tracking_code])
            ->with('success', "Complaint submitted! Your Tracking ID is {$complaint->tracking_code}. Save it to track resolution status.");
    }
}
