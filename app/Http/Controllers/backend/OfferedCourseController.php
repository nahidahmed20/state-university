<?php

namespace App\Http\Controllers\backend;

use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Models\OfferedCourse;
use App\Http\Controllers\Controller;

class OfferedCourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $offered_courses = OfferedCourse::orderByDesc('id')->paginate(10);

        return view('admin.offered_course.index', compact('offered_courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = Course::where('status', 1)->get();
        $teachers = Teacher::where('status', 1)->get();

        return view('admin.offered_course.create', compact('courses','teachers'));
    }
        

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'course_id'       => 'required',
            'teacher_id'      => 'required',
            'syllabus_id'     => 'required',
            'semester'        => 'required',
            'year'            => 'required',
        ]);

        OfferedCourse::create([
            'course_id'       => $request->course_id,
            'teacher_id'      => $request->teacher_id,
            'syllabus_id'     => $request->syllabus_id,
            'semester'        => $request->semester,
            'year'            => $request->year,
            'status'          => $request->status,
        ]);

        return redirect()->route('offered-course.index')->with('success', 'Offered course created successfully!');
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
        $offered_course = OfferedCourse::find($id);
        $courses = Course::where('status', 1)->get();
        $teachers = Teacher::where('status', 1)->get();

        return view('admin.offered_course.edit', compact('offered_course', 'courses', 'teachers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'course_id'       => 'required',
            'teacher_id'      => 'required',
            'syllabus_id'     => 'required',
            'semester'        => 'required',
            'year'            => 'required',
        ]);

        $offeredCourse = OfferedCourse::findOrFail($id);

        $offeredCourse->update([
            'course_id'       => $request->course_id,
            'teacher_id'      => $request->teacher_id,
            'syllabus_id'     => $request->syllabus_id,
            'semester'        => $request->semester,
            'year'            => $request->year,
            'status'          => $request->status,
        ]);

        return redirect()->route('offered-courses.index')->with('success', 'Offered course updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $offeredCourse = OfferedCourse::findOrFail($id);
        $offeredCourse->delete();

        return redirect()->back()->with('success', 'Offered course deleted successfully!');
    }
}
