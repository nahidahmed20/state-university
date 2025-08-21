@extends('admin.master')

@section('title')
    <title>Student Create | State University of Bangladesh</title>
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
                                            <h2 class="card-title pb-3" style="font-size: 20px">Student Add</h4>

                                                <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data">
                                                    @csrf
                                                
                                                    <!-- Student Name -->
                                                    <div class="form-group row mb-4">
                                                        <label for="billing-name" class="col-md-2 col-form-label">Student Name</label>
                                                        <div class="col-md-10">
                                                            <input type="text" id="username-input" name="name" class="form-control" placeholder="Enter Name" value="{{ old('name') }}" required />
                                                            @error('name')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="form-group row mb-4">
                                                        <label for="billing-name" class="col-md-2 col-form-label">Student Id</label>
                                                        <div class="col-md-10">
                                                            <input type="text" id="username-input" name="student_id" class="form-control" placeholder="Enter Student Id" value="{{ old('student_id') }}" required />
                                                            @error('student_id')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                
                                                    <!-- Email -->
                                                    <div class="form-group row mb-4">
                                                        <label for="billing-email-address" class="col-md-2 col-form-label">Email</label>
                                                        <div class="col-md-10">
                                                            <input type="email" id="email-input" name="email" class="form-control" placeholder="Enter Email" value="{{ old('email') }}" required />
                                                            @error('email')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                
                                                    <!-- Batch -->
                                                    <div class="form-group row mb-4">
                                                        <label for="billing-phones" class="col-md-2 col-form-label">Batch</label>
                                                        <div class="col-md-10">
                                                            <input type="text" id="phone-input" name="batch" class="form-control" placeholder="Enter Batch" value="{{ old('batch') }}" required />
                                                            @error('batch')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="form-group row mb-4">
                                                        <label for="billing-syllabus" class="col-md-2 col-form-label">Syllabus</label>
                                                        <div class="col-md-10">
                                                            <select name="syllabus_id" id="billing-syllabus" class="form-control" required>
                                                                <option value="" disabled {{ old('syllabus') ? '' : 'selected' }}>--Select Syllabus--</option>
                                                                <option value="1" {{ old('syllabus') == '1' ? 'selected' : '' }}>OBE</option>
                                                                <option value="2" {{ old('syllabus') == '2' ? 'selected' : '' }}>UG</option>
                                                                <option value="3" {{ old('syllabus') == '3' ? 'selected' : '' }}>PG</option>
                                                            </select>
                                                            @error('syllabus')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Password Field -->
                                                    <div class="form-group row mb-4">
                                                        <label class="col-md-2 col-form-label">Password</label>
                                                        <div class="col-md-10">
                                                            <div class="input-group">
                                                                <input type="password" id="password" name="password" class="form-control" placeholder="Enter Password" required />
                                                                <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#password">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                            </div>
                                                            <small id="passwordHelp" class="text-danger"></small>
                                                            @error('password')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Confirm Password Field -->
                                                    <div class="form-group row mb-4">
                                                        <label class="col-md-2 col-form-label">Confirm Password</label>
                                                        <div class="col-md-10">
                                                            <div class="input-group">
                                                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Re-enter Password" required />
                                                                <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#password_confirmation">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                            </div>
                                                            <small id="confirmPasswordMessage" class="text-danger"></small>
                                                            @error('password_confirmation')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>


                                                
                                                    <!-- Status -->
                                                    <div class="form-group row mb-4">
                                                        <label for="billing-status" class="col-md-2 col-form-label">Status</label>
                                                        <div class="col-md-10">
                                                            <select name="status" id="billing-status" class="form-control">
                                                                <option value="" disabled >--Select Status--</option>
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
                                             Create Student
                                        </button>
                                    </div>
                                </div>
                                <!-- end col -->
                            </div> 
                        </form><!-- end row -->

                        
                        <hr style="border: 1px solid black;">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h4 class="mb-3">Import Students from Excel</h4>
                                <form method="POST" action="{{ route('students.import') }}" enctype="multipart/form-data">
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

@push('script')
    <script>
        // Show/hide password
        $('.toggle-password').click(function () {
            var input = $($(this).data('target'));
            var icon = $(this).find('i');

            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                input.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });

        // Password length validation
        $('#password').on('keyup', function () {
            var password = $(this).val();
            if (password.length < 8) {
                $('#passwordHelp').text('Password must be at least 8 characters.');
            } else {
                $('#passwordHelp').text('');
            }
        });

        // Confirm password match check
        $('#password, #password_confirmation').on('keyup', function () {
            var password = $('#password').val();
            var confirmPassword = $('#password_confirmation').val();

            if (confirmPassword && password !== confirmPassword) {
                $('#confirmPasswordMessage').text('Passwords do not match.');
            } else {
                $('#confirmPasswordMessage').text('');
            }
        });
    </script>

@endpush