@extends('admin.master')

@section('title')
    <title>Offered Course Edit | State University of Bangladesh</title>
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
                                            <h2 class="card-title pb-3" style="font-size: 20px">Offered Course Edit</h4>

                                                <form method="POST" action="{{ route('offered-courses.update', $offered_course->id) }}" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                
                                                    <div class="form-group row mb-4">
                                                        <label for="billing-course" class="col-md-2 col-form-label">Course</label>
                                                        <div class="col-md-10">
                                                            <select name="course_id" id="billing-course" class="form-control" required>
                                                                <option value="" disabled >Select Course</option>
                                                                @foreach ($courses as $course)
                                                                    <option value="{{ $course->id }}" {{ $offered_course->course_id == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('course_id')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="form-group row mb-4">
                                                        <label for="billing-teacher" class="col-md-2 col-form-label">Teacher</label>
                                                        <div class="col-md-10">
                                                            <select name="teacher_id" id="billing-teacher" class="form-control" required>
                                                                <option value="" disabled >Select Teacher</option>
                                                                @foreach ($teachers as $teacher)
                                                                    <option value="{{ $teacher->id }}" {{ $offered_course->teacher_id == $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('teacher_id')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="form-group row mb-4">
                                                        <label for="billing-syllabus" class="col-md-2 col-form-label">Syllabus</label>
                                                        <div class="col-md-10">
                                                            <select name="syllabus_id" id="billing-syllabus" class="form-control" required>
                                                                <option value="" disabled >Select Syllabus</option>
                                                                <option value="1" {{ $offered_course->syllabus_id == 1 ? 'selected' : '' }}>OBE</option>
                                                                <option value="2" {{ $offered_course->syllabus_id == 2 ? 'selected' : '' }}>UG</option>
                                                                <option value="3" {{ $offered_course->syllabus_id == 3 ? 'selected' : '' }}>PG</option>
                                                            </select>
                                                            @error('syllabus')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Semester -->
                                                    <div class="row mb-3">
                                                        {{-- Course Semester --}}
                                                        <div class="col-md-6">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <label for="semester" class="form-label">Course Semester</label>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <select name="semester" id="semester" class="form-select" required>
                                                                        <option value="">--Select Semester--</option>
                                                                        <option value="Spring" {{ $offered_course->semester == 'Spring' ? 'selected' : '' }}>Spring</option>
                                                                        <option value="Summer" {{ $offered_course->semester == 'Summer' ? 'selected' : '' }}>Summer</option>
                                                                        <option value="Fall" {{ $offered_course->semester == 'Fall' ? 'selected' : '' }}>Fall</option>
                                                                    </select>
                                                                    @error('semester')
                                                                        <small class="text-danger">{{ $message }}</small>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- Course Year --}}
                                                        <div class="col-md-6">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <label for="year" class="form-label">Course Year</label>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <select name="year" id="year" class="form-select" required>
                                                                        <option value="">--Select Year--</option>
                                                                        @for ($year = 2022; $year <= now()->year; $year++)
                                                                            <option value="{{ $year }}" {{ isset($offered_course) && $offered_course->year == $year ? 'selected' : '' }}>
                                                                                {{ $year }}
                                                                            </option>
                                                                        @endfor
                                                                    </select>
                                                                    @error('year')
                                                                        <small class="text-danger">{{ $message }}</small>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Credit -->

                                                    <!-- Status -->
                                                    <div class="form-group row mb-4">
                                                        <label for="billing-status" class="col-md-2 col-form-label">Status</label>
                                                        <div class="col-md-10">
                                                            <select name="status" id="billing-status" class="form-control">
                                                                <option value="" disabled >Select Status</option>
                                                                <option value="1" {{ $offered_course->status == 1 ? 'selected' : '' }} selected>Active</option>
                                                                <option value="2" {{ $offered_course->status == 2 ? 'selected' : '' }}>Inactive</option>
                                                            </select>
                                                            @error('status')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>  
                                                                                                  
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <div class="row my-4">
                                <div class="col-sm-6"></div>
                                <div class="col-sm-6">
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-success">
                                             Update Offered Course
                                        </button>
                                    </div>
                                </div>
                                <!-- end col -->
                            </div> 
                        </form>
                    </div>
                </div>
            </div>
        </div> <!-- container-fluid -->
    </div>
@endsection