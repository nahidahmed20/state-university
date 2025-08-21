<?php

namespace App\Http\Controllers\backend;

use App\Models\User;
use App\Models\Teacher;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::orderBy('id','desc')->paginate(10);
        return view('admin.teacher.index',compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.teacher.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       
        $request->validate([
            'name'      => 'required',
            'teacher_id'=> 'required',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required',
            'status'    => 'required',
        ]);
 
        if ($request->hasFile('image')) {
            $image      = $request->file('image');
            $imageName  = time().'.'.$image->extension();
            $publicPath = public_path('backend/images/teachers');
            $image->move($publicPath, $imageName);
            $imagePath  = 'backend/images/teachers/'.$imageName;
        }

        Teacher::create([
            'name'       => $request->name,
            'slug'       => Str::slug($request->name),
            'email'      => $request->email,
            'teacher_id' => $request->teacher_id,
            'status'     => $request->status,
        ]);

        User::create([
            'name'      => $request->name,
            'user_id'   => $request->teacher_id,
            'email'     => $request->email,
            'password'  => Hash::make($request->password), 
            'type'      => 2, 
        ]);


        return redirect()->route('teachers.index')->with('success', 'Teacher created successfully!');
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
        $teacher = Teacher::find($id);
        $user    = User::where('email', $teacher->email)->first();

        return view('admin.teacher.edit', compact('teacher', 'user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);
        $user    = User::where('email', $teacher->email)->firstOrFail();

        $request->validate([
            'name'      => 'required|string',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'password'  => 'nullable|confirmed|min:8',
            'status'    => 'required',
        ]);

        if ($request->hasFile('image')) {
            if ($teacher->image && file_exists(public_path($teacher->image))) {
                unlink(public_path($teacher->image));
            }

            $image = $request->file('image');
            $imageName = time().'.'.$image->extension();
            $image->move(public_path('backend/images/teachers'), $imageName);
            $teacher->image = 'backend/images/teachers/' . $imageName;
        }

        $teacher->update([
            'name'    => $request->name,
            'slug'    => Str::slug($request->name),
            'email'   => $request->email,
            'status'  => $request->status,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
            $user->save();
        }

        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $teacher = Teacher::find($id);
        $user    = User::where('email', $teacher->email)->first();
        if ($teacher->image && file_exists(public_path($teacher->image))) {
            unlink(public_path($teacher->image));
        }
        $teacher->delete();
        $user->delete();
        return redirect()->route('teachers.index')->with('success', 'Teacher deleted successfully!');
    }
}
