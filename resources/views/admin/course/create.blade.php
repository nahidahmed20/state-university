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
                            <div class="card-body">
                                <div class="tab-content" id="v-pills-tabContent">
                                    <div class="tab-pane fade show active" id="v-pills-shipping" role="tabpanel" aria-labelledby="v-pills-shipping-tab">
                                        <div>
                                            <h2 class="card-title pb-3" style="font-size: 20px"> Course Add</h4>

                                                <form method="POST" action="{{ route('courses.store') }}" enctype="multipart/form-data">
                                                    @csrf
                                                
                                                    <div class="form-group row mb-4">
                                                        <label for="title" class="col-md-2 col-form-label">Title</label>
                                                        <div class="col-md-10">
                                                            <input type="text" id="title" name="title" class="form-control" placeholder="Course Title" required>
                                                            @error('title')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    {{-- Credits --}}
                                                    <div class="form-group row mb-4">
                                                        <label for="credit" class="col-md-2 col-form-label">Credits</label>
                                                         <div class="col-md-10">
                                                            <input type="text" id="credit" name="credit" class="form-control" placeholder="Course Credit" required>
                                                            @error('credit')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                         </div>
                                                    </div>

                                                    <div class="form-group row mb-4">
                                                        <label for="billing-syllabus" class="col-md-2 col-form-label">Syllabus</label>
                                                        <div class="col-md-10">
                                                            <select name="syllabus_id" id="billing-syllabus" class="form-control" required>
                                                                <option value="" disabled selected>Select Syllabus</option>
                                                                <option value="1" {{ old('syllabus') == '1' ? 'selected' : '' }}>OBE</option>
                                                                <option value="2" {{ old('syllabus') == '2' ? 'selected' : '' }}>UG</option>
                                                                <option value="3" {{ old('syllabus') == '3' ? 'selected' : '' }}>PG</option>
                                                            </select>
                                                            @error('syllabus')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                
                                                    <!-- Status -->
                                                    <div class="form-group row mb-4">
                                                        <label for="billing-status" class="col-md-2 col-form-label">Status</label>
                                                        <div class="col-md-10">
                                                            <select name="status" id="billing-status" class="form-control">
                                                                <option value="" disabled selected>Select Status</option>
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
                                <form method="POST" action="{{ route('courses.import') }}" enctype="multipart/form-data">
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
