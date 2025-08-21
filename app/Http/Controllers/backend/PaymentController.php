<?php

namespace App\Http\Controllers\backend;

use App\Models\Course;
use App\Models\Payment;
use App\Models\Student;

use App\Models\Repayment;
use function Ramsey\Uuid\v1;
use Illuminate\Http\Request;
use App\Imports\PaymentImport;
use App\Http\Controllers\Controller;
use App\Models\FeeSetup;
use Maatwebsite\Excel\Facades\Excel;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payments = Payment::orderBy('id','desc')->with('student')->paginate(10);
        return view('admin.payment.index', compact('payments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students   = Student::where('status', 1)->get();
        // dd($students);
        $courses    = Course::where('status', 1)->get();
        return view('admin.payment.create',compact('students','courses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([  
            'student_id'      => 'required|string|max:255',
            'course_semester' => 'required|string|max:255',
            'course_year'     => 'required',
            'total_credit'    => 'required|numeric',
            'per_credit'      => 'required|numeric',
            'enrollment_fee'  => 'required|numeric',
            'waiver'          => 'required|numeric', // input as percent
            'total_paid'      => 'required|numeric',
            'payment_date'    => 'required|date',
        ]);

        $amount = ($request->total_credit * $request->per_credit) + $request->enrollment_fee;
        $waiverAmount = ($amount * $request->waiver) / 100;

        $totalAmount = $amount - $waiverAmount;

        // Due = payable - already paid
        $totalDue = $totalAmount - $request->total_paid;

        Payment::create([
            'student_id'      => $request->student_id,
            'course_semester' => $request->course_semester,
            'course_year'     => $request->course_year,
            'total_credit'    => $request->total_credit,  
            'per_credit'      => $request->per_credit,
            'enrollment_fee'  => $request->enrollment_fee,
            'waiver'          => $waiverAmount, 
            'total_paid'      => $request->total_paid,
            'payment_date'    => $request->payment_date,
            'total_amount'    => $totalAmount,
            'total_due'       => $totalDue,
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment created successfully!');
    }

    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,csv,xls',
        ]);

        Excel::import(new PaymentImport, $request->file('excel_file'));

        return redirect()->route('payments.index')->with('success', 'Payments Imported Successfully!');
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
        $payment    = Payment::find($id);
        $students   = Student::where('status', 1)->get();
        $courses = Course::where('status', 1)->get();
        
        return view('admin.payment.edit', compact('payment','students','courses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'student_id'      => 'required',
            'course_semester' => 'required',
            'course_year'     => 'required',
            'total_credit'    => 'required|numeric',
            'per_credit'      => 'required|numeric',
            'enrollment_fee'  => 'required|numeric',
            'waiver'          => 'nullable|numeric',
            'total_paid'      => 'required|numeric',
            'payment_date'    => 'required|date',
        ]);

        // calculation
        $totalAmount = ($request->total_credit * $request->per_credit) + $request->enrollment_fee;
        $waiverAmount = ($totalAmount * $request->waiver) / 100;
        $totalDue    = $totalAmount - ($request->waiver + $request->total_paid);

        $payment = Payment::findOrFail($id);

        $payment->update([
            'student_id'      => $request->student_id,
            'course_semester' => $request->course_semester,
            'course_year'     => $request->course_year,
            'total_credit'    => $request->total_credit,
            'per_credit'      => $request->per_credit,
            'enrollment_fee'  => $request->enrollment_fee,
            'waiver'          => $waiverAmount,
            'total_paid'      => $request->total_paid,
            'payment_date'    => $request->payment_date,
            'total_amount'    => $totalAmount,
            'total_due'       => $totalDue,
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $payment = Payment::find($id);
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Payment deleted successfully!');
    }

    public function repaymentStore(Request $request)
    {
        $request->validate([
            'payment_id' => 'required|exists:payments,id',
            'amount' => 'required|numeric|min:0.01',
            'repayment_date' => 'required|date',
        ]);

        $payment = Payment::findOrFail($request->payment_id);

        $repaymentAmount = min($request->amount, $payment->total_due);

        FeeSetup::create([
            'payment_id' => $payment->id,
            'amount' => $repaymentAmount,
            'repayment_date' => $request->repayment_date,
        ]);

        $payment->total_due  -= $repaymentAmount;
        $payment->total_paid += $repaymentAmount;
        $payment->save();

        return redirect()->back()->with('success', 'Repayment added successfully!');
    }



}
