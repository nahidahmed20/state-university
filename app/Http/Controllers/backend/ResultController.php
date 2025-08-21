<?php

namespace App\Http\Controllers\backend;

use App\Models\Course;
use App\Models\Result;
use App\Models\Student;
use App\Models\CourseList;
use Illuminate\Http\Request;
use App\Imports\ResultImport;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Redis;

class ResultController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $results = Result::orderBy('id','desc')->paginate(10);
        
        return view('admin.result.index',compact('results'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Student::where('status',1)->get();
        $courses = Course::where('status',1)->get();

        return view('admin.result.create',compact('students','courses'));
    }

    /**
     * Store a newly created resource in storage.
     */
     public function store(Request $request) {
        $request->validate([
            'student_id'   => 'required',
            'semester'     => 'required',
            'year'         => 'required',
            'course_id'    => 'required',
            'cgpa'         => 'required|numeric|between:0,4',
            'letter_grade' => 'required'
        ]);

        Result::create($request->all());
        return redirect()->route('results.index')->with('success', 'Result created successfully.');
    }


    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls'
        ]);

        Excel::import(new ResultImport, $request->file('excel_file'));

        return redirect()->route('results.index')->with('success', 'Results imported successfully!');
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
    public function edit(Result $result) {
        $students = Student::all();
        $courses = Course::all();
        return view('admin.result.edit', compact('result','students','courses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Result $result) {
        $request->validate([
            'student_id'   => 'required',
            'semester'     => 'required',
            'year'         => 'required',
            'course_id'    => 'required',
            'cgpa'         => 'required|numeric|between:0,4',
            'letter_grade' => 'required'
        ]);

        $result->update($request->all());
        return redirect()->route('results.index')->with('success', 'Result updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Result $result) {
        $result->delete();
        return redirect()->route('results.index')->with('success', 'Result deleted successfully.');
    }

    
}
