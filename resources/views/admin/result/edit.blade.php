@extends('admin.master')

@section('title')
    <title>Result Edit | State University of Bangladesh</title>
@endsection
@section('content')

<div class="page-content">
    <div class="container-fluid">
        <div class="checkout-tabs">
            <div class="row">
                <div class="col-xl-10 col-sm-9 mx-auto">
                    <div class="card">
                        <div class="card-body">
                            <div class="tab-content" id="v-pills-tabContent">
                                <div class="tab-pane fade show active" id="v-pills-shipping" role="tabpanel" aria-labelledby="v-pills-shipping-tab">
                                    <div>
                                        <h2 class="card-title pb-3" style="font-size: 20px">Result Edit</h2>

                                        <form method="POST" action="{{ route('results.update', $result->id) }}" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')

                                            <!-- Student ID -->
        <div class="form-group row mb-4">
            <label for="student_id" class="col-md-2 col-form-label">Student ID</label>
            <div class="col-md-10">
                <select name="student_id" id="student_id" class="form-control" required>
                    <option value="" disabled>Select student</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" 
                            {{ old('student_id', $result->student_id) == $student->id ? 'selected' : '' }}>
                            {{ $student->student_id }}
                        </option>
                    @endforeach
                </select>
                @error('student_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Semester & Year -->
        <div class="form-group row mb-4">
            <label class="col-md-2 col-form-label">Semester</label>
            <div class="col-md-4">
                <select id="semester" name="semester" class="form-control" required>
                    <option value="" disabled>Select Semester</option>
                    <option value="Spring" {{ old('semester', $result->semester) == 'Spring' ? 'selected' : '' }}>Spring</option>
                    <option value="Summer" {{ old('semester', $result->semester) == 'Summer' ? 'selected' : '' }}>Summer</option>
                    <option value="Fall" {{ old('semester', $result->semester) == 'Fall' ? 'selected' : '' }}>Fall</option>
                </select>
                @error('semester')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <label class="col-md-2 col-form-label">Year</label>
            <div class="col-md-4">
                <select id="year" name="year" class="form-control" required>
                    <option value="">Select Year</option>
                    @for($i = now()->year; $i >= 2020; $i--)
                        <option value="{{ $i }}" {{ old('year', $result->year) == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
                @error('year')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Course Name -->
        <div class="form-group row mb-4">
            <label for="course_id" class="col-md-2 col-form-label">Course Name</label>
            <div class="col-md-10">
                <select name="course_id" id="course_id" class="form-control" required>
                    <option value="" disabled>Select Course</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" 
                            {{ old('course_id', $result->course_id) == $course->id ? 'selected' : '' }}>
                            {{ $course->title }}
                        </option>
                    @endforeach
                </select>
                @error('course_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- CGPA -->
        <div class="form-group row mb-4">
            <label for="cgpa" class="col-md-2 col-form-label">CGPA</label>
            <div class="col-md-10">
                <input type="number" step="0.001" name="cgpa" id="cgpa" class="form-control" 
                       value="{{ old('cgpa', $result->cgpa) }}" placeholder="Enter CGPA" required>
                @error('cgpa')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Letter Grade -->
        <div class="form-group row mb-4">
            <label for="letter_grade" class="col-md-2 col-form-label">Letter Grade</label>
            <div class="col-md-10">
                <input type="text" name="letter_grade" id="letter_grade" class="form-control" 
                       value="{{ old('letter_grade', $result->letter_grade) }}" 
                       placeholder="Enter Letter Grade (e.g. A+, B)" required>
                @error('letter_grade')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

                                            <div class="row my-4">
                                                <div class="col-sm-6"></div>
                                                <div class="col-sm-6">
                                                    <div class="text-end">
                                                        <button type="submit" class="btn btn-success">
                                                           Update Result
                                                        </button>
                                                    </div>
                                                </div>
                                            </div> 
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- card-body -->
                    </div> <!-- card -->
                </div>
            </div>
        </div>
    </div> <!-- container-fluid -->
</div>
@endsection

