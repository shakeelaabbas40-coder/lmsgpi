<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\TeacherCertification;
use Illuminate\Http\Request;

class FacultyCertificationController extends Controller
{
    public function index()
    {
        $allTeachers = Teacher::with(['user', 'department', 'certifications'])
            ->orderBy('id')
            ->get();

        $teachersByEmp = $allTeachers->keyBy('employee_id');

        return view('faculty.index', compact('allTeachers', 'teachersByEmp'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'title' => 'required|string|max:255',
            'issuing_organization' => 'nullable|string|max:255',
            'issue_year' => 'nullable|string|max:20',
            'credential_id' => 'nullable|string|max:100',
            'certificate_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:4096',
        ]);

        $filePath = null;
        if ($request->hasFile('certificate_file')) {
            $dir = public_path('uploads/certifications');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('certificate_file');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move($dir, $filename);
            $filePath = 'uploads/certifications/' . $filename;
        }

        $cert = TeacherCertification::create([
            'teacher_id' => $validated['teacher_id'],
            'title' => $validated['title'],
            'issuing_organization' => $validated['issuing_organization'] ?? null,
            'issue_year' => $validated['issue_year'] ?? null,
            'credential_id' => $validated['credential_id'] ?? null,
            'certificate_file' => $filePath,
        ]);

        $teacherName = $cert->teacher?->user?->name ?? 'Faculty member';

        return back()->with('success', "Certification '{$cert->title}' added for {$teacherName}!");
    }

    public function updateProfile(Request $request)
    {
        $teacher = Teacher::with('user')->findOrFail($request->input('teacher_id'));

        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:users,email,' . ($teacher->user_id ?? 'NULL'),
            'designation' => 'required|string|max:255',
            'qualification' => 'nullable|string|max:500',
            'specialization' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'office' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'bio' => 'nullable|string|max:2000',
            'skills' => 'nullable|string|max:1000',
            'projects' => 'nullable|string|max:2000',
            'subjects_text' => 'nullable|string|max:1000',
            'schedule_text' => 'nullable|string|max:1000',
            'linkedin_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|url|max:255',
            'photo_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($teacher->user) {
            $userData = ['name' => trim($validated['name'])];
            if (!empty($validated['email'])) {
                $userData['email'] = trim($validated['email']);
            }
            if (array_key_exists('phone', $validated) && $validated['phone'] !== null) {
                $userData['phone'] = $validated['phone'];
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
            'designation' => $validated['designation'],
            'qualification' => $validated['qualification'] ?? $teacher->qualification,
            'specialization' => $validated['specialization'] ?? null,
            'experience' => $validated['experience'] ?? null,
            'office' => $validated['office'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'skills' => $validated['skills'] ?? null,
            'projects' => $validated['projects'] ?? null,
            'subjects_text' => $validated['subjects_text'] ?? null,
            'schedule_text' => $validated['schedule_text'] ?? null,
            'linkedin_url' => $validated['linkedin_url'] ?? null,
            'github_url' => $validated['github_url'] ?? null,
            'photo_path' => $photoPath,
        ]);

        return back()->with('success', "Profile updated successfully for {$validated['name']}!");
    }

    public function destroy(TeacherCertification $certification)
    {
        if ($certification->certificate_file) {
            $fullPath = public_path($certification->certificate_file);
            if (file_exists($fullPath)) {
                @unlink($fullPath);
            }
        }

        $title = $certification->title;
        $certification->delete();

        return back()->with('success', "Certification '{$title}' removed.");
    }
}
