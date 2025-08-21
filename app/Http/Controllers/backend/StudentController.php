<?php

namespace App\Http\Controllers\backend;

use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Imports\StudentImport;
use App\Models\StudentApplication;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Student::where('status', '1');

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $students = $query->orderBy('id', 'desc')->paginate(10);

        return view('admin.student.index', compact('students'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.student.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'               => 'required|string|max:100',
            'student_id'         => 'required|unique:users,user_id',
            'email'              => 'required',
            'batch'              => 'nullable|string|max:50',
            'syllabus_id'        => 'required',
            'password'           => 'required|string|min:8|confirmed',
            'status'             => 'required',
        ]);

        // if ($request->hasFile('image')) {
        //     $image = $request->file('image');
        //     $imageName = time().'.'.$image->extension();
        //     $publicPath = public_path('backend/images/students');
        //     $image->move($publicPath, $imageName);
        //     $imagePath = 'backend/images/students/'.$imageName;
        // }

        Student::create([
            'name'               => $request->name,
            'slug'               => Str::slug($request->name),
            'student_id'         => $request->student_id,
            'email'              => $request->email,
            'batch'              => $request->batch,
            'syllabus_id'        => $request->syllabus_id,
            'status'             => $request->status, 
        ]);

        User::create([
            'name'     => $request->name,
            'user_id'  => $request->student_id,
            'email'    => $request->email,
            'password' => Hash::make($request->password), 
            'type'     => 3, 
        ]);

        return redirect()->route('students.index')->with('success', 'Student created successfully!');
    }

    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls'
        ]);

        Excel::import(new StudentImport, $request->file('excel_file'));

        return redirect()->route('students.index')->with('success', 'Students imported successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = Student::findOrFail($id);
        return response()->json($student);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $student = Student::findOrFail($id);
        return view('admin.student.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        
        $request->validate([
            'name'               => 'required|string|max:100',
            'student_id'         => 'required|unique:students,student_id,' . $student->id,
            'email'              => 'required',
            'batch'              => 'nullable|string|max:50',
            'syllabus_id'        => 'required',
            'status'             => 'required',
        ]);

        // if ($request->hasFile('image')) {
        //     if ($student->image && file_exists(public_path($student->image))) {
        //         unlink(public_path($student->image));
        //     }

        //     $image = $request->file('image');
        //     $imageName = time() . '.' . $image->getClientOriginalExtension();
        //     $publicPath = public_path('backend/images/students');
        //     $image->move($publicPath, $imageName);
        //     $imagePath = 'backend/images/students/' . $imageName;
        // }
        $student->update([
            'name'               => $request->name,
            'slug'               => Str::slug($request->name),
            'student_id'         => $request->student_id,
            'email'              => $request->email,
            'batch'              => $request->batch,
            'syllabus_id'        => $request->syllabus_id,
            'status'             => $request->status, 
        ]);
        // User update
        $user = User::where('email', $student->email)->first();
        if ($user) {
            $user->name  = $request->name;
            $user->email = $request->email;

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();
        }

        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        // if ($student->image && file_exists(public_path($student->image))) {
        //     unlink(public_path($student->image));
        // }

        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }

    // public function applicationStudents()
    // {
    //     $application_students = StudentApplication::all();
    //     return view('admin.student.application_student',compact('application_students'));
    // }

    // public function editApplicationStudent(Request $request,$id)
    // {
    //     $edit_aplication = StudentApplication::find($id);
    //     $key = $request->key;
    //     return view('admin.student.edit_student',compact('edit_aplication','key'));
    // }

    // public function updateApplicationStudent(Request $request,$id)
    // {
    //     $request->validate([
    //         'name'               => 'required',
    //         'student_id'         => 'required',
    //         'email'              => 'required',
    //         'phone'              => 'nullable|string|max:20',
    //         'batch'              => 'nullable|string|max:50',
    //         'address'            => 'nullable|string',
    //         'comment'            => 'nullable|string',
    //         'syllabus'           => 'required',
    //         'password'           => 'nullable|string|min:8|confirmed',
    //         'login_status'       => 'required',
    //         'studentship_status' => 'required',
    //     ]);
        
    //     $student_application = StudentApplication::find($id);
    //     $imagePath = $student_application->image;

    //     if ($request->hasFile('image')) {
    //         if ($student_application->image && file_exists(public_path($student_application->image))) {
    //             unlink(public_path($student_application->image));
    //         }
    //         $image = $request->file('image');
    //         $imageName = time().'.'.$image->extension();
    //         $publicPath = public_path('backend/images/students');
    //         $image->move($publicPath, $imageName);
    //         $imagePath = 'backend/images/students/'.$imageName;
    //     }

    //     Student::create([
    //         'name'               => $request->name,
    //         'slug'               => Str::slug($request->name),
    //         'student_id'         => $request->student_id,
    //         'email'              => $request->email,
    //         'phone'              => $request->phone,
    //         'batch'              => $request->batch,
    //         'address'            => $request->address,
    //         'comment'            => $request->comment,
    //         'syllabus'           => $request->syllabus,
    //         'login_status'       => $request->login_status,
    //         'studentship_status' => $request->studentship_status,
    //         'image'              => $imagePath,    
    //     ]);

    //     User::create([
    //         'name'     => $request->name,
    //         'email'    => $request->email,
    //         'user_id'  => $request->student_id,
    //         'password' => Hash::make($request->password), 
    //         'type'     => 3, 
    //     ]);
    //     $student_application->delete();
    //     return redirect()->route('students.index')->with('success', 'Student created successfully!');
    // }

    // public function deleteApplicationStudent($id)
    // {
    //     $student_application = StudentApplication::find($id);
    //     $student_application->delete();
    //     return redirect()->route('dashboard')->with('success', 'Student application deleted successfully!');
    // }

    public function getStudentId($name)
    {
        $student = Student::where('name', $name)->first();
       
        return response()->json(['student_id' => $student->student_id]);
    }

    public function search(Request $request)
    {
        $term = $request->get('term');
        $students = Student::where('name', 'LIKE', "%$term%")->pluck('name');

        return response()->json($students);
    }
}
