<?php

namespace App\Http\Controllers\backend;

use App\Models\User;
use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $studentCount = Student::count();
        $courseCount = Course::count();
        $teacherCount = Teacher::count();

        return view('admin.home.index', compact('studentCount', 'courseCount', 'teacherCount', ));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function profile()
    {
        if (Auth::check()) {
            $user = Auth::user();
            $data = null;

            if ($user->type == 1) {
                $data = User::find($user->id);
            } elseif ($user->type == 2) {
                $data = Teacher::where('user_id', $user->id)->first();
            } elseif ($user->type == 3) {
                $data = Student::where('user_id', $user->id)->first();
            }

            return view('admin.home.profile', compact('data'));
        }

        return redirect()->route('dashboard')->with('error', 'Please login first.');
    }

}
