@extends('admin.master')

@section('title')
    <title>Notice Create | State University of Bangladesh</title>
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
                                            <h2 class="card-title pb-3" style="font-size: 20px">Notice Add</h4>

                                                <form method="POST" action="{{ route('notifications.update',$notification->id) }}" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                
                                                    <!-- User Name Dropdown -->
                                                    <div class="form-group row mb-4">
                                                        <label for="student_name" class="col-md-2 col-form-label">Student Name</label>
                                                        <div class="col-md-10">
                                                            <select name="name" id="student_id" class="form-control" required>
                                                                <option value="" disabled>--Select Studtent--</option>
                                                                @foreach ($students as $student)
                                                                    <option 
                                                                        value="{{ $student->name }}" 
                                                                        data-student-id="{{ $student->student_id }}"
                                                                        {{ $notification->name == $student->name ? 'selected' : '' }}>
                                                                        {{ $student->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            @error('name')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Student ID Autofill Input -->
                                                    <div class="form-group row mb-4">
                                                        <label for="student_id_input" class="col-md-2 col-form-label">Student ID</label>
                                                        <div class="col-md-10">
                                                            <input type="text" id="student_id_input" name="student_id" class="form-control" placeholder="Enter Student ID" value="{{ $notification->student_id }}" required />
                                                            @error('student_id')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>



                                                    <!-- Batch -->
                                                    <div class="form-group row mb-4">
                                                        <label for="batch" class="col-md-2 col-form-label">Batch</label>
                                                        <div class="col-md-10">
                                                            <input type="text" id="batch_input" name="batch" class="form-control" placeholder="Enter Batch" value="{{$notification->batch }}" required />
                                                            @error('batch')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- messsage -->
                                                    <div class="form-group row mb-4">
                                                        <label for="message" class="col-md-2 col-form-label">Message</label>
                                                        <div class="col-md-10">
                                                            <textarea class="form-control" id="message" rows="3" name="message" placeholder="Enter full messsage">{{ $notification->message }}</textarea>
                                                            @error('message')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!--  Date -->
                                                    <div class="form-group row mb-4">
                                                        <label for="billing-date-address" class="col-md-2 col-form-label"> Date</label>
                                                        <div class="col-md-10">
                                                            <input type="date" id="date-input" name="date" class="form-control" placeholder="Enter Date" value="{{ $notification->date }}" required />
                                                            @error('date')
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
                                             Update Notification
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

    <script>
        $(document).ready(function () {
            $('#student_id').on('change', function () {
                var studentId = $(this).find(':selected').data('student-id');
                $('#student_id_input').val(studentId);
            });

            var selectedOption = $('#student_id').find(':selected');
            if (selectedOption.length > 0) {
                var studentId = selectedOption.data('student-id');
                $('#student_id_input').val(studentId);
            }
        });
    </script>

@endpush