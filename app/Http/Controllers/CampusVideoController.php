<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CampusVideoController extends Controller
{
    private static function metaPath(): string
    {
        return storage_path('app/campus_video.json');
    }

    public static function currentVideo(): ?array
    {
        $metaFile = self::metaPath();
        if (!file_exists($metaFile)) {
            return null;
        }

        $data = json_decode(file_get_contents($metaFile), true);
        if (!is_array($data) || empty($data['path'])) {
            return null;
        }

        if (!file_exists(public_path($data['path']))) {
            return null;
        }

        return $data;
    }

    public function upload(Request $request)
    {
        $validated = $request->validate([
            'video_file' => 'required|file|mimes:mp4,webm,ogg,mov,m4v|max:40960',
            'title' => 'nullable|string|max:150',
            'description' => 'nullable|string|max:300',
        ]);

        // Delete previous uploaded video if present
        $existing = self::currentVideo();
        if ($existing && !empty($existing['path'])) {
            $oldFullPath = public_path($existing['path']);
            if (file_exists($oldFullPath)) {
                @unlink($oldFullPath);
            }
        }

        $dir = public_path('uploads/videos');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $file = $request->file('video_file');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'mp4');
        $filename = 'campus_video_' . time() . '.' . $ext;
        $file->move($dir, $filename);

        $meta = [
            'path' => 'uploads/videos/' . $filename,
            'title' => $validated['title'] ?: 'Government Polytechnic Institute, Gilgit — LMS Video',
            'description' => $validated['description'] ?: 'Official GPI Gilgit campus & LMS showcase video.',
            'uploaded_at' => now()->toDateTimeString(),
        ];

        if (!is_dir(dirname(self::metaPath()))) {
            mkdir(dirname(self::metaPath()), 0755, true);
        }
        file_put_contents(self::metaPath(), json_encode($meta, JSON_PRETTY_PRINT));

        return back()->with([
            'video_success' => 'Video uploaded and saved to your LMS!',
            'open_video_modal' => true,
        ]);
    }

    public function destroy()
    {
        $existing = self::currentVideo();
        if ($existing && !empty($existing['path'])) {
            $oldFullPath = public_path($existing['path']);
            if (file_exists($oldFullPath)) {
                @unlink($oldFullPath);
            }
        }

        if (file_exists(self::metaPath())) {
            @unlink(self::metaPath());
        }

        return back()->with([
            'video_success' => 'Campus video removed.',
            'open_video_modal' => true,
        ]);
    }
}
