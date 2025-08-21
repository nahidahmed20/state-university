<?php

namespace App\Http\Controllers\backend;

use Stringable;
use App\Models\Course;
use App\Models\Teacher;
use App\Models\CourseList;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Imports\CourseImport;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::orderBy('id','desc')->paginate(10);
        return view('admin.course.index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.course.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required',
            'credit'      => 'required',
            'syllabus_id' =>'required',
            'status'      =>'required',
        ]);

        Course::create([
            'title'       => $request->title,
            'credit'      => $request->credit,
            'syllabus_id' => $request->syllabus_id,
            'status'      => $request->status,
        ]);

        return redirect()->route('courses.index')->with('success', 'Course created successfully!');
    }

    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,csv,xls',
        ]);

        Excel::import(new CourseImport, $request->file('excel_file'));

        return redirect()->route('courses.index')->with('success', 'Courses Imported Successfully!');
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
        $course = Course::findOrFail($id);
        return view('admin.course.edit', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // dd($request->all());
        $course = Course::findOrFail($id);
        $request->validate([
            'title'       => 'required',
            'credit'      => 'required',
            'syllabus_id' =>'required',
            'status'      =>'required',
        ]);

        $course->update([
            'title'       => $request->title,
            'credit'      => $request->credit,
            'syllabus_id' => $request->syllabus_id,
            'status'      => $request->status,
        ]);

        return redirect()->route('courses.index')->with('success', 'Course updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $course = Course::findOrFail($id);
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course deleted successfully!');
    }


}
