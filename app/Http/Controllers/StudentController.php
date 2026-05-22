<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of students (PAGINATED)
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $students = User::where('role', 'student')
            ->when($search, function ($query) use ($search) {

                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");

            })
            ->latest()
            ->paginate(10); // ✅ 10 per page

        return view('admin.students', compact('students'));
    }
}