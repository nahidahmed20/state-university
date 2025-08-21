@extends('admin.master')

@section('title')
    <title>Course Create | State University of Bangladesh</title>
@endsection

@section('content')

    <div class="page-content">
        <div class="container-fluid">
            <div class="checkout-tabs">
                <div class="row">
                    <div class="col-xl-10 col-sm-9 mx-auto">
                        <div class="card">
                            <div class="card-header bg-primary ">
                                <h4 class="card-title pb-3 text-white" style="font-size: 20px;">Add New Course</h4>
                            </div>

                            <div class="card-body">
                                <div class="tab-content" id="v-pills-tabContent">
                                    <div class="tab-pane fade show active" id="v-pills-shipping" role="tabpanel" aria-labelledby="v-pills-shipping-tab">
                                        
                                        <div>
                                                <form method="POST" action="{{ route('course-list.store') }}" enctype="multipart/form-data">
                                                    @csrf
                                                
                                                    <div class="row mb-3">
                                                        {{-- Course Semester --}}
                                                        <div class="col-md-6">
                                                            <label for="course_semester" class="form-label">Course Semester</label>
                                                            <select name="course_semester" id="course_semester" 
                                                                class="form-select @error('course_semester') is-invalid @enderror" required>
                                                                <option value="" disabled {{ old('course_semester') ? '' : 'selected' }}>-- Select Semester --</option>
                                                                <option value="Spring" {{ old('course_semester') == 'Spring' ? 'selected' : '' }}>Spring</option>
                                                                <option value="Summer" {{ old('course_semester') == 'Summer' ? 'selected' : '' }}>Summer</option>
                                                                <option value="Fall" {{ old('course_semester') == 'Fall' ? 'selected' : '' }}>Fall</option>
                                                            </select>
                                                            @error('course_semester')
                                                                <small class="text-danger">{{ $message }}</small>
                                                            @enderror
                                                        </div>

                                                        {{-- Course Year --}}
                                                        <div class="col-md-6">
                                                            <label for="course_year" class="form-label">Course Year</label>
                                                            <select name="course_year" id="course_year" 
                                                                class="form-select @error('course_year') is-invalid @enderror" required>
                                                                <option value="" disabled {{ old('course_year') ? '' : 'selected' }}>-- Select Year --</option>
                                                                @for ($year = 2020; $year <= now()->year; $year++)
                                                                    <option value="{{ $year }}" {{ old('course_year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                                                @endfor
                                                            </select>
                                                            @error('course_year')
                                                                <small class="text-danger">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    
                                                    {{-- Course Name --}}
                                                    <div class="mb-3">
                                                        <label for="course_name" class="form-label">Course Name</label>
                                                        <input type="text" name="course_name" id="course_name" 
                                                            class="form-control @error('course_name') is-invalid @enderror"
                                                            value="{{ old('course_name') }}" placeholder="Enter course name">
                                                        @error('course_name')
                                                            <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    {{-- Course ID --}}
                                                    <div class="mb-3">
                                                        <label for="course_id" class="form-label">Course ID</label>
                                                        <input type="text" name="course_id" id="course_id" 
                                                            class="form-control @error('course_id') is-invalid @enderror"
                                                            value="{{ old('course_id') }}" placeholder="e.g. CSE101">
                                                        @error('course_id')
                                                            <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    {{-- Course Credit --}}
                                                    <div class="mb-3">
                                                        <label for="course_credit" class="form-label">Course Credit</label>
                                                        <input type="number" step="any" name="course_credit" id="course_credit" 
                                                            class="form-control @error('course_credit') is-invalid @enderror"
                                                            value="{{ old('course_credit') }}" placeholder="e.g. 3.00">
                                                        @error('course_credit')
                                                            <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    {{-- Course Type --}}
                                                    <div class="mb-3">
                                                        <label for="course_type" class="form-label">Course Type</label>
                                                        <select name="course_type" id="course_type" 
                                                            class="form-select @error('course_type') is-invalid @enderror">
                                                            <option value="" disabled selected>-- Select Type --</option>
                                                            <option value="core" {{ old('course_type') == 'core' ? 'selected' : '' }}>Core</option>
                                                            <option value="elective" {{ old('course_type') == 'elective' ? 'selected' : '' }}>Elective</option>
                                                            <option value="lab" {{ old('course_type') == 'lab' ? 'selected' : '' }}>Lab</option>
                                                        </select>
                                                        @error('course_type')
                                                            <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                    {{-- Course Status --}}
                                                    <div class="mb-3">
                                                        <label for="course_status" class="form-label">Course Status</label>
                                                        <select name="status" id="course_status" 
                                                            class="form-select @error('course_status') is-invalid @enderror">                                                       
                                                            <option value="" disabled {{ old('course_status') ? '' : 'selected' }}>-- Select Status --</option>                                                           
                                                            <option value="active" {{ old('course_status') == 'active' ? 'selected' : '' }}>Active</option>
                                                            <option value="inactive" {{ old('course_status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                        </select>
                                                        @error('status')
                                                            <small class="text-danger">{{ $message }}</small>
                                                        @enderror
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
                                             Create Course
                                        </button>
                                    </div>
                                </div>
                                <!-- end col -->
                            </div> 
                        </form>
                        <hr style="border: 1px solid black;">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h4 class="mb-3">Import Course from Excel</h4>
                                <form method="POST" action="{{ route('course-list.import') }}" enctype="multipart/form-data">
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