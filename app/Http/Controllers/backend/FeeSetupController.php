<?php

namespace App\Http\Controllers\backend;

use App\Models\Student;
use App\Models\FeeSetup;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FeeSetupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fees = FeeSetup::paginate(10);

        return view('admin.fee_setup.index', compact('fees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Student::where('status',1)->get();

        return view('admin.fee_setup.create', compact('students'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id'   => 'required|exists:students,id',
            'semester'     => 'required|string',
            'year'         => 'required|integer',
            'total_credit' => 'required|numeric',
            'per_credit'   => 'required|numeric',
            'enrollment_fee' => 'required|numeric',
            'waiver'       => 'nullable|numeric',
            'total_amount' => 'required|numeric',
            'comment'      => 'nullable|string',
        ]);

        FeeSetup::create($request->all());

        return redirect()->route('fee-setups.index')->with('success', 'Fee setup created successfully!');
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
    public function edit($id)
    {
        $fee = FeeSetup::find($id);
        $students = Student::where('status',1)->get();
        return view('admin.fee_setup.edit', compact('fee', 'students'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $fee = FeeSetup::find($id);
        $request->validate([
            'student_id'   => 'required|exists:students,id',
            'semester'     => 'required|string',
            'year'         => 'required|integer',
            'total_credit' => 'required|numeric',
            'per_credit'   => 'required|numeric',
            'enrollment_fee' => 'required|numeric',
            'waiver'       => 'nullable|numeric',
            'total_amount' => 'required|numeric',
            'comment'      => 'nullable|string',
        ]);

        $fee->update($request->all());

        return redirect()->route('fee-setups.index')->with('success', 'Fee setup updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $fee = FeeSetup::find($id);
        $fee->delete();
        return redirect()->route('fee-setups.index')->with('success', 'Fee setup deleted successfully!');
    }
}
