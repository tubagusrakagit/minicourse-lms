<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseModule;
use Illuminate\Http\Request;

class CourseModuleController extends Controller
{
    // Menampilkan daftar materi di satu course
    public function index(Course $course)
    {
        $modules = $course->modules()->latest()->get();
        return view('admin.modules.index', compact('course', 'modules'));
    }

    // Form tambah materi
    public function create(Course $course)
    {
        return view('admin.modules.create', compact('course'));
    }

    // Simpan materi
    public function store(Request $request, Course $course)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:video,text',
            // Jika type video, url wajib. Jika text, content wajib.
            'video_file' => 'nullable|required_if:type,video|file|mimes:mp4,mov,avi|max:102400',
            'content' => 'nullable|required_if:type,text|string',
        ]);

        // Logic Upload Video
        $videoPath = null;
        if ($request->type == 'video' && $request->hasFile('video_file')) {
            $videoPath = $request->file('video_file')->store('course-videos', 'public');
        }

        CourseModule::create([
            'course_id' => $course->id,
            'title' => $request->title,
            'type' => $request->type,
            'video_url' => $videoPath, 
            'content' => $request->content,
        ]);

        return redirect()->route('admin.courses.modules.index', $course->id)
                         ->with('success', 'Materi berhasil ditambahkan!');
    }

    // Hapus materi
    public function destroy(CourseModule $module)
    {
    $courseId = $module->course_id;

    // Hapus file video jika ada & tipenya video
        if ($module->type == 'video' && $module->video_url) {
            // Hapus dari storage
            \Illuminate\Support\Facades\Storage::disk('public')->delete($module->video_url);
        }

        $module->delete();
        
        return redirect()->route('admin.courses.modules.index', $courseId)
                        ->with('success', 'Materi berhasil dihapus!');
    }
    // Menampilkan Form Edit
    public function edit(CourseModule $module)
    {
        $course = $module->course; // Ambil data course relasinya
        return view('admin.modules.edit', compact('module', 'course'));
    }

    // Proses Update
    public function update(Request $request, CourseModule $module)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:video,text',
            'content' => 'nullable|required_if:type,text|string',
            // Video file opsional saat update (kalau ga diisi berarti pakai video lama)
            'video_file' => 'nullable|file|mimes:mp4,mov,avi|max:102400', 
        ]);

        // Logic Ganti Video
        $videoPath = $module->video_url; // Default pakai path lama

        // Jika user upload video baru & tipenya video
        if ($request->type == 'video' && $request->hasFile('video_file')) {
            // 1. Hapus video lama dari storage jika ada
            if ($module->video_url) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($module->video_url);
            }
            // 2. Upload video baru
            $videoPath = $request->file('video_file')->store('course-videos', 'public');
        }

        $module->update([
            'title' => $request->title,
            'type' => $request->type,
            'video_url' => $videoPath,
            'content' => $request->content,
        ]);

        return redirect()->route('admin.courses.modules.index', $module->course_id)
                         ->with('success', 'Materi berhasil diperbarui!');
    }
    // Kita skip edit dulu biar fokus create & list
}