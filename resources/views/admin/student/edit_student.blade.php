@extends('admin.master')

@section('title')
    <title>Student Edit | State University of Bangladesh</title>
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
                                        <h2 class="card-title pb-3" style="font-size: 20px">Edit Student</h2>

                                        <form method="POST" action="{{ route('aplication.sudent.update', $edit_aplication->id) }}" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="new_application" value="{{$key}}">
                                            <!-- Student Name -->
                                            <div class="form-group row mb-4">
                                                <label for="username-input" class="col-md-2 col-form-label">Student Name</label>
                                                <div class="col-md-10">
                                                    <input type="text" id="username-input" name="name" class="form-control" placeholder="Enter Name" value="{{ old('name', $edit_aplication->name) }}" required />
                                                    @error('name')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="form-group row mb-4">
                                                <label for="billing-name" class="col-md-2 col-form-label">Student Id</label>
                                                <div class="col-md-10">
                                                    <input type="text" id="username-input" name="student_id" class="form-control" placeholder="Enter Student Id" value="{{ old('student_id',$edit_aplication->student_id) }}" required />
                                                    @error('student_id')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Email -->
                                            <div class="form-group row mb-4">
                                                <label for="email-input" class="col-md-2 col-form-label">Email</label>
                                                <div class="col-md-10">
                                                    <input type="email" id="email-input" name="email" class="form-control" placeholder="Enter Email" value="{{ old('email', $edit_aplication->email) }}" required />
                                                    @error('email')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Current Image -->
                                            <div class="form-group row mb-4">
                                                <label class="col-md-2 col-form-label">Current Image</label>
                                                <div class="col-md-10">
                                                    @if($edit_aplication->image)
                                                        <img src="{{ asset($edit_aplication->image) }}" alt="Student Image" style="max-height: 100px;">
                                                    @else
                                                        <p>No image uploaded.</p>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- New Image -->
                                            <div class="form-group row mb-4">
                                                <label for="image" class="col-md-2 col-form-label">Change Image</label>
                                                <div class="col-md-10">
                                                    <input type="file" id="image" class="form-control" name="image" />
                                                    @error('image')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Phone -->
                                            <div class="form-group row mb-4">
                                                <label for="phone-input" class="col-md-2 col-form-label">Phone</label>
                                                <div class="col-md-10">
                                                    <input type="number" id="phone-input" name="phone" class="form-control" placeholder="Enter Phone" value="{{ old('phone', $edit_aplication->phone) }}" required />
                                                    @error('phone')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Batch -->
                                            <div class="form-group row mb-4">
                                                <label for="batch-input" class="col-md-2 col-form-label">Batch</label>
                                                <div class="col-md-10">
                                                    <input type="text" id="batch-input" name="batch" class="form-control"  placeholder="Enter Batch" value="{{ old('batch', $edit_aplication->batch) }}" required />
                                                    @error('batch')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Address -->
                                            <div class="form-group row mb-4">
                                                <label for="billing-address" class="col-md-2 col-form-label">Address</label>
                                                <div class="col-md-10">
                                                    <textarea class="form-control" id="billing-address" rows="3" name="address" required placeholder="Enter full address">{{ old('address', $edit_aplication->address) }}</textarea>
                                                    @error('address')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Comment -->
                                            <div class="form-group row mb-4">
                                                <label for="billing-comment" class="col-md-2 col-form-label">Comment</label>
                                                <div class="col-md-10">
                                                    <textarea class="form-control" id="billing-comment" rows="3" name="comment" required placeholder="Enter full comment">{{ old('comment') }}</textarea>
                                                    @error('comment')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Syllabus -->
                                            <div class="form-group row mb-4">
                                                <label for="billing-syllabus" class="col-md-2 col-form-label">Syllabus</label>
                                                <div class="col-md-10">
                                                    <select name="syllabus" id="billing-syllabus" class="form-control" required>
                                                        <option value="" disabled selected>--Select Syllabus--</option>
                                                        <option value="1" {{ old('syllabus')}}>OBE</option>
                                                        <option value="2" {{ old('syllabus')}}>UG</option>
                                                        <option value="3" {{ old('syllabus')}}>PG</option>
                                                    </select>
                                                    @error('syllabus')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Login Status -->
                                            <div class="form-group row mb-4">
                                                <label for="billing-login_status" class="col-md-2 col-form-label">Login Status</label>
                                                <div class="col-md-10">
                                                    <select name="login_status" id="billing-login_status" class="form-control" required>
                                                        <option value="" disabled selected>--Select Login Status--</option>
                                                        <option value="1" {{ old('login_status')}}>Online</option>
                                                        <option value="2" {{ old('login_status')}}>Offline</option>
                                                    </select>
                                                    @error('login_status')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Student Ship Status -->
                                            <div class="form-group row mb-4">
                                                <label for="billing-status" class="col-md-2 col-form-label">Student Ship Status</label>
                                                <div class="col-md-10">
                                                    <select name="studentship_status" id="billing-status" class="form-control" required>
                                                        <option value="" disabled selected>--Select Student Ship Status--</option>
                                                        <option value="1" {{ old('studentship_status')}}>Regular</option>
                                                        <option value="2" {{ old('studentship_status')}}>Irregular</option>
                                                        <option value="3" {{ old('studentship_status')}}>Dropout</option>
                                                    </select>
                                                    @error('studentship_status')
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
                                                    <select name="status" id="billing-status" class="form-control" required>
                                                        <option value="" disabled >--Select Status--</option>
                                                        <option value="active" {{ old('status')}} selected>Active</option>
                                                        <option value="inactive" {{ old('status')}}>Inactive</option>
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