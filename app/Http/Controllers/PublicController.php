<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        // 1. Mulai Query
        $query = Course::with('teacher')->latest();

        // 2. Logika Pencarian (Search)
        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        // 3. Logika Filter (Tabs: All, Free, Premium)
        if ($request->has('access_type') && in_array($request->access_type, ['free', 'premium'])) {
            $query->where('access_type', $request->access_type);
        }

        // 4. Pagination (9 per halaman agar grid 3x3 rapi)
        $courses = $query->paginate(9)->withQueryString();

        return view('welcome', compact('courses'));
    }
}