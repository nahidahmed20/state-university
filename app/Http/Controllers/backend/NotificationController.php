<?php

namespace App\Http\Controllers\backend;

use App\Models\User;
use App\Models\Course;
use App\Models\Student;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notifications = Notification::orderBy('id','desc')->paginate(10);
        return view('admin.notification.index', compact('notifications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Student::all();
        
        return view('admin.notification.create',compact('students'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required',
            'student_id'    => 'required',
            'batch'         => 'required',
            'message'       => 'required',
            'date'          => 'required',
        ]);

        Notification::create($request->all());

        return redirect()->route('notifications.index')->with('success', 'Notification created successfully!');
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
        $notification = Notification::find($id);
        $students = Student::all();
        return view('admin.notification.edit', compact('notification', 'students'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'          => 'required',
            'student_id'    => 'required',
            'batch'         => 'required',
            'message'       => 'required',
            'date'          => 'required',
        ]);

        $notification = Notification::findOrFail($id);

        $notification->update([
            'name'       => $request->name,
            'student_id' => $request->student_id,
            'batch'      => $request->batch,
            'message'    => $request->message,
            'date'       => $request->date,
        ]);

        return redirect()->route('notifications.index')->with('success', 'Notification updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $notification = Notification::find($id);
        $notification->delete();

        return redirect()->route('notifications.index')->with('success', 'Notification deleted successfully!');
        
    }
}
