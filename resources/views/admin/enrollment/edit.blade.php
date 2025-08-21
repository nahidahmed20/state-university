@extends('admin.master')

@section('title')
    <title>Enrollment Edit | State University of Bangladesh</title>
@endsection
@section('content')

    <div class="page-content">
        <div class="container-fluid py-2">
            <div class="row">
                <div class="col-xl-10 col-sm-9 mx-auto">
                    <div class="card mb-4">
                        <div class="card-header bg-primary ">
                            <h4 class="card-title pb-3 text-white" style="font-size: 20px;">Enrollment Edit Form</h4>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('enrollments.update', $enrollment->id) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <!-- Student -->
                                <div class="form-group row mb-4">
                                    <label for="billing-student" class="col-md-2 col-form-label">Student ID</label>
                                    <div class="col-md-10">
                                        <select name="student_id" id="billing-student" class="form-control" required>
                                            <option value="" disabled>Select Student ID</option>
                                            @foreach ($students as $student)
                                                <option value="{{ $student->id }}"
                                                    {{ (old('student_id', $enrollment->student_id) == $student->id) ? 'selected' : '' }}>
                                                    {{ $student->student_id }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('student_id')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Course -->
                                <div class="form-group row mb-4">
                                    <label for="billing-course" class="col-md-2 col-form-label">Course</label>
                                    <div class="col-md-10">
                                        <select name="course_id" id="billing-course" class="form-control" required>
                                            <option value="" disabled>Select Course</option>
                                            @foreach ($courses as $course)
                                                <option value="{{ $course->id }}"
                                                    {{ (old('course_id', $enrollment->course_id) == $course->id) ? 'selected' : '' }}>
                                                    {{ $course->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('course_id')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Syllabus -->
                                <div class="form-group row mb-4">
                                    <label for="billing-syllabus" class="col-md-2 col-form-label">Syllabus</label>
                                    <div class="col-md-10">
                                        <select name="syllabus_id" id="billing-syllabus" class="form-control" required>
                                            <option value="" disabled>Select Syllabus</option>
                                            <option value="1" {{ old('syllabus_id', $enrollment->syllabus_id) == 1 ? 'selected' : '' }}>OBE</option>
                                            <option value="2" {{ old('syllabus_id', $enrollment->syllabus_id) == 2 ? 'selected' : '' }}>UG</option>
                                            <option value="3" {{ old('syllabus_id', $enrollment->syllabus_id) == 3 ? 'selected' : '' }}>PG</option>
                                        </select>
                                        @error('syllabus_id')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Year -->
                                <div class="form-group row mb-3">
                                    <label for="year" class="col-md-2 col-form-label">Year</label>
                                    <div class="col-md-10">
                                        <select name="year" id="year" class="form-select" required>
                                            <option value="">--Select Year--</option>
                                            @for ($year = 2020; $year <= now()->year; $year++)
                                                <option value="{{ $year }}"
                                                    {{ old('year', $enrollment->year) == $year ? 'selected' : '' }}>
                                                    {{ $year }}
                                                </option>
                                            @endfor
                                        </select>
                                        @error('year')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Result Status -->
                                <div class="form-group row mb-4">
                                    <label for="billing-result_status" class="col-md-2 col-form-label">Result Status</label>
                                    <div class="col-md-10">
                                        <select name="result_status" id="billing-result_status" class="form-control" required>
                                            <option value="" disabled>Select Result Status</option>
                                            <option value="1" {{ old('result_status', $enrollment->result_status) == 1 ? 'selected' : '' }}>Pending</option>
                                            <option value="2" {{ old('result_status', $enrollment->result_status) == 2 ? 'selected' : '' }}>Passed</option>
                                            <option value="3" {{ old('result_status', $enrollment->result_status) == 3 ? 'selected' : '' }}>Failed</option>
                                            <option value="4" {{ old('result_status', $enrollment->result_status) == 4 ? 'selected' : '' }}>Incomplete</option>
                                        </select>
                                        @error('result_status')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Submit -->
                                <div class="text-end">
                                    <button type="submit" class="btn btn-success">Update Enrollment</button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

