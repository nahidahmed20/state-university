@extends('admin.master')

@section('title')
    <title>Student Edit | State University of Bangladesh</title>
@endsection

@section('content')
@push('style')
    <style>
        input.form-control::placeholder {
            color: red;
        }
    </style>
@endpush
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
                                        <h2 class="card-title pb-3" style="font-size: 20px">Edit Student</h2>

                                        <form method="POST" action="{{ route('students.update', $student->id) }}" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')

                                            <!-- Student Name -->
                                            <div class="form-group row mb-4">
                                                <label for="username-input" class="col-md-2 col-form-label">Student Name</label>
                                                <div class="col-md-10">
                                                    <input type="text" id="username-input" name="name" class="form-control" placeholder="Enter Name" value="{{ old('name', $student->name) }}" required />
                                                    @error('name')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="form-group row mb-4">
                                                <label for="billing-name" class="col-md-2 col-form-label">Student Id</label>
                                                <div class="col-md-10">
                                                    <input type="text" id="username-input" name="student_id" class="form-control" placeholder="Enter Student Id" value="{{ old('student_id',$student->student_id) }}" required />
                                                    @error('student_id')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Email -->
                                            <div class="form-group row mb-4">
                                                <label for="email-input" class="col-md-2 col-form-label">Email</label>
                                                <div class="col-md-10">
                                                    <input type="email" id="email-input" name="email" class="form-control" placeholder="Enter Email" value="{{ old('email', $student->email) }}" required />
                                                    @error('email')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Batch -->
                                            <div class="form-group row mb-4">
                                                <label for="batch-input" class="col-md-2 col-form-label">Batch</label>
                                                <div class="col-md-10">
                                                    <input type="text" id="batch-input" name="batch" class="form-control" placeholder="Enter Batch" value="{{ old('batch', $student->batch) }}" required />
                                                    @error('batch')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Syllabus -->
                                            <div class="form-group row mb-4">
                                                <label for="billing-syllabus" class="col-md-2 col-form-label">Syllabus</label>
                                                <div class="col-md-10">
                                                    <select name="syllabus_id" id="billing-syllabus" class="form-control" required>
                                                        <option value="" disabled {{ old('syllabus', $student->syllabus) ? '' : 'selected' }}>--Select Syllabus--</option>
                                                        <option value="1" {{ old('syllabus', $student->syllabus) == '1' ? 'selected' : '' }}>OBE</option>
                                                        <option value="2" {{ old('syllabus', $student->syllabus) == '2' ? 'selected' : '' }}>UG</option>
                                                        <option value="3" {{ old('syllabus', $student->syllabus) == '3' ? 'selected' : '' }}>PG</option>
                                                    </select>
                                                    @error('syllabus')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                             <!-- Old Password (readonly) -->
                                            <div class="form-group row mb-4">
                                                <label class="col-md-2 col-form-label">Old Password</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" value="{{ $user->raw_password ?? 'Hidden' }}" readonly>
                                                </div>
                                            </div>

                                            <!-- New Password -->
                                            <div class="form-group row mb-4">
                                                <label class="col-md-2 col-form-label">New Password</label>
                                                <div class="col-md-10">
                                                    <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password">
                                                    @error('password') <div class="text-danger">{{ $message }}</div> @enderror
                                                </div>
                                            </div>

                                            <!-- Confirm New Password -->
                                            <div class="form-group row mb-4">
                                                <label class="col-md-2 col-form-label">Confirm New Password</label>
                                                <div class="col-md-10">
                                                    <input type="password" name="password_confirmation" class="form-control" placeholder="Leave blank to keep current password">
                                                    @error('password_confirmation') <div class="text-danger">{{ $message }}</div> @enderror
                                                </div>
                                            </div>

                                            <!-- Status -->
                                            <div class="form-group row mb-4">
                                                <label for="billing-status" class="col-md-2 col-form-label">Status</label>
                                                <div class="col-md-10">
                                                    <select name="status" id="billing-status" class="form-control">
                                                        <option value="" disabled {{ $student->status ? '' : 'selected' }}>--Select Status--</option>
                                                        <option value="1" {{ old('status', $student->status) == '1' ? 'selected' : '' }}>Active</option>
                                                        <option value="2" {{ old('status', $student->status) == '2' ? 'selected' : '' }}>Inactive</option>
                                                    </select>
                                                    @error('status')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Submit Button -->
                                            <div class="form-group row">
                                                <div class="col-md-10 offset-md-2">
                                                    <button type="submit" class="btn btn-primary btn-lg btn-block">Update Student</button>
                                                </div>
                                            </div>
                                        </form>

                                    </div> <!-- end div -->
                                </div> <!-- end tab pane -->
                            </div> <!-- end tab content -->
                        </div> <!-- end card body -->
                    </div> 
                </div> 
            </div> 
        </div> 
    </div> 
</div> 

@endsection
