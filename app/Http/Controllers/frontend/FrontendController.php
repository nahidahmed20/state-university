<?php

namespace App\Http\Controllers\frontend;

use App\Models\User;
use App\Models\Course;
use App\Models\Result;
use App\Models\Payment;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Enrollment;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\StudentApplication;
use App\Http\Controllers\Controller;
use App\Models\CourseList;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class FrontendController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::where('status', 1)->latest()->take(4)->get();
        return view('frontend.home.index',compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('frontend.home.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation including captcha
        $request->validate([
            'name'       => 'required|string|max:255',
            'student_id' => 'required',
            'email'      => 'required|email|unique:students,email', 
            'phone'      => 'required|string|max:20',
            'batch'      => 'required|string|max:50',
            'address'    => 'required|string',
            'image'      => 'required|image|mimes:jpeg,png,jpg,gif,svg', 
            'captcha'    => 'required|captcha',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->extension();
            $publicPath = public_path('backend/images/application_students');

            // Ensure directory exists
            if (!file_exists($publicPath)) {
                mkdir($publicPath, 0755, true);
            }

            $image->move($publicPath, $imageName);
            $imagePath = 'backend/images/application_students/' . $imageName;
        }

        StudentApplication::create([
            'name'      => $request->name,
            'student_id'=> $request->student_id,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'batch'     => $request->batch,
            'address'   => $request->address,
            'image'     => $imagePath,
        ]);

        return redirect()->route('frontend.home')->with('success', 'Student application submitted successfully!');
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

    public function signIn()
    {
        return view('frontend.home.login');
    }

   public function logIn(Request $request)
    {
        $request->validate([
            'password'   => 'required',
        ]);

        $user = User::where('user_id', $request->student_id)->first();

        if ($user && Hash::check($request->password, $user->password) && $user->type == 3) {
            Auth::login($user);
            return redirect()->route('student.dashboard');
        }

        return back()->with('error', 'Invalid credentials or unauthorized user');
    }


    public function dashboard()
    {
        $student = Student::where('email', Auth::user()->email)->first();
        return view('frontend.home.dashboard',compact('student'));
    }

    public function logout()
    {
        Auth::logout();

        return redirect()->route('frontend.home');
    }

    public function aboutUs()
    {
        return view('frontend.home.about');
    }

    public function contactUs()
    {
        return view('frontend.home.contact');
    }

    public function studentProfile()
    {
        $student = Student::where('email', Auth::user()->email)->first();
        return view('frontend.home.dashboard',compact('student'));
    }

    public function studentProfileUpdate(Request $request)
    {
        $student = Student::findOrFail($request->id);
        
        $request->validate([
            'name'               => 'required|string|max:100',
            'email'              => 'required|email|unique:students,email,' . $student->id,
            'phone'              => 'nullable|string|max:20',
            'batch'              => 'nullable|string|max:50',
            'address'            => 'nullable|string',
            'comment'            => 'nullable|string',
            'syllabus'           => 'required',
            'password'           => 'nullable|string|min:8|confirmed',
            'login_status'       => 'required',
            'studentship_status' => 'required',
        ]);

        if ($request->hasFile('image')) {
            if ($student->image && file_exists(public_path($student->image))) {
                unlink(public_path($student->image));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $publicPath = public_path('backend/images/students');
            $image->move($publicPath, $imageName);
            $imagePath = 'backend/images/students/' . $imageName;
        }
        $student->update([
            'name'               => $request->name,
            'slug'               => Str::slug($request->name),
            'email'              => $request->email,
            'phone'              => $request->phone,
            'batch'              => $request->batch,
            'address'            => $request->address,
            'comment'            => $request->comment,
            'syllabus'           => $request->syllabus,
            'login_status'       => $request->login_status,
            'studentship_status' => $request->studentship_status,
            'image'              => isset($imagePath) ? $imagePath : $student->image,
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

        return redirect()->route('student.dashboard')->with('success', 'Profile updated successfully!');
    }

    // Controller Method
    public function enrolledCourses()
    {
        $userId = Auth::user()->user_id;

        // Get all enrollments for this user
        $enrollments = Enrollment::where('student_id', $userId)->get();

        // Get student info
        $student = Student::where('email', Auth::user()->email)->first();

        // Get unique combinations of course_semester + course_year from enrollments
        $uniqueCombinations = $enrollments
            ->filter(function($item) {
                return $item->course_semester && $item->course_year;
            })
            ->map(function($item) {
                return [
                    'semester' => $item->course_semester,
                    'year' => $item->course_year
                ];
            })
            ->unique(function($item) {
                return $item['semester'] . '_' . $item['year'];
            })
            ->values(); // reindex

        // Get all courses for these semesters and years
        $courses = Course::where(function($query) use ($enrollments) {
            foreach($enrollments as $enroll) {
                $query->orWhere(function($q) use ($enroll) {
                    $q->where('course_id', $enroll->course_id)
                    ->where('course_semester', $enroll->course_semester)
                    ->where('course_year', (string)$enroll->course_year);
                });
            }
        })->get();


        // Group enrollments by semester + year for Blade
        $groupedEnrollments = $enrollments->groupBy(function($enroll) {
            return $enroll->course_semester . ' - ' . $enroll->course_year;
        });

        return view('frontend.home.enrollment', compact('enrollments', 'student', 'courses', 'groupedEnrollments'));
    }



    public function payment()
    {
        $userId = Auth::user()->user_id;

        $payments = Payment::where('student_id', $userId)->get();
        // dd($payments);
        return view('frontend.home.payment', compact('payments'));
    }

    public function result()
    {
        $userId = Auth::user()->user_id;

        // Load results with related course
        $results = Result::with('course')
            ->where('student_id', $userId)
            ->get();

        // Group by "Semester Name + Year"
        $groupedResults = $results->groupBy(function ($item) {
            return $item->semester_name . ' ' . $item->year;
        });

        $totalPoints = 0;
        $totalCredits = 0;
        $semesterWiseGpa = [];

        foreach ($groupedResults as $semesterKey => $semesterResults) {
            $semesterPoints = 0;
            $semesterCredits = 0;

            foreach ($semesterResults as $res) {
                $semesterPoints += $res->point * $res->course_credit;
                $semesterCredits += $res->course_credit;
            }

            $sgpa = $semesterCredits > 0 ? $semesterPoints / $semesterCredits : 0;
            $semesterWiseGpa[$semesterKey] = number_format($sgpa, 2);

            $totalPoints += $semesterPoints;
            $totalCredits += $semesterCredits;
        }

        $cgpa = $totalCredits > 0 ? $totalPoints / $totalCredits : 0;

        return view('frontend.home.result', [
            'groupedResults' => $groupedResults,
            'semesterWiseGpa' => $semesterWiseGpa,
            'cgpa' => number_format($cgpa, 2),
            'lastSemesterName' => $groupedResults->keys()->last()
        ]);
    }
    
}
