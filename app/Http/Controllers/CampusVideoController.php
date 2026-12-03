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

    private function removeOldVideo(): void
    {
        $existing = self::currentVideo();
        if ($existing && !empty($existing['path'])) {
            $oldFullPath = public_path($existing['path']);
            if (file_exists($oldFullPath)) {
                @unlink($oldFullPath);
            }
        }
    }

    private function saveMetadata(string $relativePath, ?string $title, ?string $description): array
    {
        $meta = [
            'path' => $relativePath,
            'title' => $title ?: 'Government Polytechnic Institute, Gilgit — LMS Video',
            'description' => $description ?: 'Official GPI Gilgit campus & LMS showcase video.',
            'uploaded_at' => now()->toDateTimeString(),
        ];

        if (!is_dir(dirname(self::metaPath()))) {
            mkdir(dirname(self::metaPath()), 0755, true);
        }
        file_put_contents(self::metaPath(), json_encode($meta, JSON_PRETTY_PRINT));

        return $meta;
    }

    /**
     * Standard form upload (supports up to php.ini upload_max_filesize, e.g. 40MB).
     */
    public function upload(Request $request)
    {
        $request->validate([
            'video_file' => 'required|file|max:40960',
            'title' => 'nullable|string|max:150',
            'description' => 'nullable|string|max:300',
        ]);

        $file = $request->file('video_file');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'mp4');
        if (!in_array($ext, ['mp4', 'webm', 'ogg', 'mov', 'm4v', 'mkv'], true)) {
            return back()->withErrors(['video_file' => 'Please upload a valid video file (.mp4, .webm, .mov, .m4v, .ogg).']);
        }

        $this->removeOldVideo();

        $dir = public_path('uploads/videos');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = 'campus_video_' . time() . '.' . $ext;
        $file->move($dir, $filename);

        $this->saveMetadata(
            'uploads/videos/' . $filename,
            $request->input('title'),
            $request->input('description')
        );

        return back()->with([
            'video_success' => 'Video uploaded and saved to your LMS!',
            'open_video_modal' => true,
        ]);
    }

    /**
     * Chunked AJAX upload endpoint — bypasses PHP post_max_size for large WhatsApp / HD videos.
     */
    public function uploadChunk(Request $request)
    {
        $request->validate([
            'upload_id' => 'required|alpha_dash|max:64',
            'chunk_index' => 'required|integer|min:0',
            'total_chunks' => 'required|integer|min:1|max:500',
            'file_name' => 'required|string|max:255',
            'chunk' => 'required|file|max:10240',
            'title' => 'nullable|string|max:150',
            'description' => 'nullable|string|max:300',
        ]);

        $ext = strtolower(pathinfo($request->input('file_name'), PATHINFO_EXTENSION) ?: 'mp4');
        if (!in_array($ext, ['mp4', 'webm', 'ogg', 'mov', 'm4v', 'mkv'], true)) {
            return response()->json(['message' => 'Unsupported video format. Use MP4, WebM, MOV, or OGG.'], 422);
        }

        $tempDir = storage_path('app/video_chunks');
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $partFile = $tempDir . DIRECTORY_SEPARATOR . $request->input('upload_id') . '.part';
        $chunkIndex = (int) $request->input('chunk_index');
        $totalChunks = (int) $request->input('total_chunks');

        if ($chunkIndex === 0 && file_exists($partFile)) {
            @unlink($partFile);
        }

        $in = fopen($request->file('chunk')->getRealPath(), 'rb');
        $out = fopen($partFile, $chunkIndex === 0 ? 'wb' : 'ab');
        if (!$in || !$out) {
            return response()->json(['message' => 'Unable to write video chunk on server.'], 500);
        }
        stream_copy_to_stream($in, $out);
        fclose($in);
        fclose($out);

        if ($chunkIndex + 1 < $totalChunks) {
            return response()->json(['status' => 'chunk_received', 'chunk_index' => $chunkIndex]);
        }

        // Final chunk arrived — move assembled video into public/uploads/videos
        $this->removeOldVideo();

        $dir = public_path('uploads/videos');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = 'campus_video_' . time() . '.' . $ext;
        $finalFullPath = $dir . DIRECTORY_SEPARATOR . $filename;
        rename($partFile, $finalFullPath);

        $meta = $this->saveMetadata(
            'uploads/videos/' . $filename,
            $request->input('title'),
            $request->input('description')
        );

        session()->flash('video_success', 'Video uploaded and saved to your LMS!');
        session()->flash('open_video_modal', true);

        return response()->json([
            'status' => 'completed',
            'video_url' => asset($meta['path']) . '?v=' . time(),
            'title' => $meta['title'],
            'description' => $meta['description'],
        ]);
    }

    public function destroy()
    {
        $this->removeOldVideo();

        if (file_exists(self::metaPath())) {
            @unlink(self::metaPath());
        }

        return back()->with([
            'video_success' => 'Campus video removed.',
            'open_video_modal' => true,
        ]);
    }
}
