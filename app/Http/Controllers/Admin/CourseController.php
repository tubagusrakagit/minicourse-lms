<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('teacher')->latest()->paginate(10);
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'description' => 'required|string',
            'access_type' => 'required|in:free,premium',
            'price' => 'nullable|integer',
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        Course::create([
            'teacher_id' => Auth::id(),
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->description,
            'access_type' => $request->access_type,
            'price' => $request->access_type == 'free' ? 0 : $request->price,
            'thumbnail' => $thumbnailPath,
        ]);

        return redirect()->route('admin.courses.index')->with('success', 'Kelas berhasil dibuat!');
    }

    /**
     * PERBAIKAN 1: Method Edit harus punya isi dan return view
     * Ganti parameter $id jadi Course $course
     */
    public function edit(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }

    /**
     * PERBAIKAN 2: Ganti parameter $id jadi Course $course
     * Agar variabel $course dikenali di dalam fungsi
     */
    public function update(Request $request, Course $course)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'description' => 'required|string',
            'access_type' => 'required|in:free,premium',
            'price' => 'nullable|integer',
        ]);

        // Cek apakah user upload gambar baru?
        if ($request->hasFile('thumbnail')) {
            // Hapus gambar lama
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            // Simpan gambar baru
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
            
            // Update path di database
            $course->update(['thumbnail' => $thumbnailPath]);
        }

        // Update data text lainnya
        $course->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->description,
            'access_type' => $request->access_type,
            'price' => $request->access_type == 'free' ? 0 : $request->price,
        ]);

        return redirect()->route('admin.courses.index')->with('success', 'Kelas berhasil diperbarui!');
    }

    /**
     * PERBAIKAN 3: Ganti parameter $id jadi Course $course
     */
    public function destroy(Course $course)
    {
        // Hapus file gambar fisik
        if ($course->thumbnail) {
            Storage::disk('public')->delete($course->thumbnail);
        }

        // Hapus data dari database
        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', 'Kelas berhasil dihapus!');
    }
}