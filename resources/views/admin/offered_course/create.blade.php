@extends('admin.master')

@section('title')
    <title>Offered Course Create | State University of Bangladesh</title>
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
                                            <h2 class="card-title pb-3" style="font-size: 20px">Offered Course Add</h4>

                                                <form method="POST" action="{{ route('offered-courses.store') }}" enctype="multipart/form-data">
                                                    @csrf
                                                
                                                    <div class="form-group row mb-4">
                                                        <label for="billing-course" class="col-md-2 col-form-label">Course</label>
                                                        <div class="col-md-10">
                                                            <select name="course_id" id="billing-course" class="form-control" required>
                                                                <option value="" disabled >Select Course</option>
                                                                @foreach ($courses as $course)
                                                                    <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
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
                                                                    <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>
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
                                                                <option value="" disabled {{ old('syllabus') ? '' : 'selected' }}>Select Syllabus</option>
                                                                <option value="1" {{ old('syllabus') == '1' ? 'selected' : '' }}>OBE</option>
                                                                <option value="2" {{ old('syllabus') == '2' ? 'selected' : '' }}>UG</option>
                                                                <option value="3" {{ old('syllabus') == '3' ? 'selected' : '' }}>PG</option>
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
                                                                        <option value="spring">Spring</option>
                                                                        <option value="summer">Summer</option>
                                                                        <option value="fall">Fall</option>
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
                                                                        @for ($year = 2020; $year <= now()->year; $year++)
                                                                            <option value="{{ $year }}">{{ $year }}</option>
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
                                                                <option value="1" {{ old('status') == '1' ? 'selected' : '' }} selected>Active</option>
                                                                <option value="2" {{ old('status') == '2' ? 'selected' : '' }}>Inactive</option>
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
                                             Create Offered Course
                                        </button>
                                    </div>
                                </div>
                                <!-- end col -->
                            </div> 
                        </form>

                        <hr style="border: 1px solid black;">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h4 class="mb-3">Import Offered Course from Excel</h4>
                                <form method="POST" action="{{ route('payments.import') }}" enctype="multipart/form-data">
                                    @csrf

                                    <div class="row g-3 align-items-center">
                                        <!-- File Input -->
                                        <div class="col-md-10">
                                            <input type="file" name="excel_file" id="excel_file" class="form-control" accept=".xls,.xlsx" required>
                                            @error('excel_file')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="submit" class="btn btn-success w-100">
                                                <i class="bi bi-upload"></i> Import
                                            </button>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- container-fluid -->
    </div>
@endsection