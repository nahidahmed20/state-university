<?php

namespace App\Http\Controllers\backend;

use App\Models\Course;
use App\Models\Student;
use App\Models\CourseList;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use App\Imports\EnrollmentImport;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $enrollments = Enrollment::with('student','course')->orderByDesc('id')->paginate(10);
        return view('admin.enrollment.index',compact('enrollments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students =Student::where('status',1)->get();
        $courses =Course::where('status',1)->get();
        return view('admin.enrollment.create',compact('students','courses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id'    => 'required',
            'course_id'     => 'required',
            'syllabus_id'   => 'required',
            'year'          => 'required',
            'result_status' => 'required', 
        ]);

        Enrollment::create([
            'student_id'    => $request->student_id,
            'course_id'     => $request->course_id,
            'syllabus_id'   => $request->syllabus_id,
            'year'          => $request->year,
            'result_status' => $request->result_status,
        ]);

        return redirect()->route('enrollments.index')->with('success', 'Enrollment created successfully!');
    }

    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls'
        ]);

        Excel::import(new EnrollmentImport, $request->file('excel_file'));

        return redirect()->route('enrollments.index')->with('success', 'Enrollments imported successfully!');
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
        $enrollment = Enrollment::find($id);
        $students =Student::where('status',1)->get();
        $courses =Course::where('status',1)->get();
        return view('admin.enrollment.edit',compact('enrollment','students','courses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'student_id'    => 'required',
            'course_id'     => 'required',
            'syllabus_id'   => 'required',
            'year'          => 'required',
            'result_status' => 'required', 
        ]);

        $enrolment = Enrollment::findOrFail($id); 
        $enrolment->update($validatedData);

        return redirect()->route('enrollments.index')->with('success', 'Enrollment updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $enrollment = Enrollment::findOrFail($id);
        $enrollment->delete();

        return redirect()->back()->with('success', 'Enrollment deleted successfully!');
    }

}
