@extends('admin.master')

@section('title')
    <title>Enrollment Create | State University of Bangladesh</title>
@endsection
@section('content')

    <div class="page-content">
        <div class="container-fluid py-2">
            <div class="row">
                <div class="col-xl-10 col-sm-9 mx-auto">
                    <div class="card mb-4">
                        <div class="card-header bg-primary ">
                            <h4 class="card-title pb-3 text-white" style="font-size: 20px;">Enrollment Create Form</h4>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('enrollments.store') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group row mb-4">
                                    <label for="billing-student" class="col-md-2 col-form-label">Student ID</label>
                                    <div class="col-md-10">
                                        <select name="student_id" id="billing-student" class="form-control" required>
                                            <option value="" disabled selected>Select Student ID</option>
                                            @foreach ($students as $student)
                                                <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>{{ $student->student_id }}</option>
                                            @endforeach
                                        </select>
                                        @error('student_id')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row mb-4">
                                    <label for="billing-course" class="col-md-2 col-form-label">Course</label>
                                    <div class="col-md-10">
                                        <select name="course_id" id="billing-course" class="form-control" required>
                                            <option value="" disabled selected>Select Course</option>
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

                                <div class="form-group row mb-3">
                                    <label for="year" class="col-md-2 col-form-label"> Year</label>
                                    <div class="col-md-10">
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

                                <!-- Status -->
                                <div class="form-group row mb-4">
                                    <label for="billing-result_status" class="col-md-2 col-form-label">Result Status</label>
                                    <div class="col-md-10">
                                        <select name="result_status" id="billing-result_status" class="form-control">
                                            <option value="" disabled selected>Select Result Status</option>
                                            <option value="1" {{ old('status') == '1' ? 'selected' : '' }} >Pending</option>
                                            <option value="2" {{ old('status') == '1' ? 'selected' : '' }} >Passed</option>
                                            <option value="3" {{ old('status') == '2' ? 'selected' : '' }}>Failed</option>
                                            <option value="4" {{ old('status') == '3' ? 'selected' : '' }}>Incomplete</option>
                                        </select>
                                        @error('result_status')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>  

                                <!-- Submit -->
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">Create Enrollment</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <hr style="border: 1px solid black;">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h4 class="mb-3">Import Enrollment from Excel</h4>
                                <form method="POST" action="{{ route('enrollments.import') }}" enctype="multipart/form-data">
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
        $('#student_id').on('keyup', function () {
            var studentId = $(this).val();
            
            if (studentId) {
                $.ajax({
                    url: '/get-student/' + studentId,
                    type: 'GET',
                    success: function (r) {
                        console.log(r.student_name);
                        $('#student_name').val(r.student_name);
                        $('#batch').val(r.batch);
                    },
                    error: function () {
                        alert('Student name loading problem.');
                    }
                });
            }
        });
    </script>

    <script>
        $('#course_select').on('change', function () {
            var courseId = $(this).val();

            if (courseId) {
                $.ajax({
                    url: '/get-course-details/' + courseId,
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        console.log(data.course_credit);
                        $('#course_id').val(data.course_id);
                        $('#course_credit').val(data.course_credit);
                        $('#course_type').val(data.course_type);
                        $('#my_course_name').val(data.course_name);
                    }
                });
            } else {
                $('#course_id').val('');
                $('#course_credit').val('');
                $('#course_type').val('');
                $('#course_list_name').val('');
            }
        });
    </script>

    <script>
        $(document).ready(function () {
            $('#course_semester, #course_year').on('change', function () {
                let semester = $('#course_semester').val();
                let year = $('#course_year').val();

                if (semester && year) {
                    $.ajax({
                        url: "{{ route('courses.bySemesterYear') }}",
                        type: "GET",
                        data: {
                            semester: semester,
                            year: year
                        },
                        success: function (data) {
                            console.log(data);
                            let courseSelect = $('#course_select');
                            courseSelect.empty(); 
                            courseSelect.append('<option value="" disabled selected>--Select Course--</option>');

                            $.each(data, function (index, course) {
                                courseSelect.append('<option value="' + course.id + '">' + course.course_name + '</option>');
                            });
                        }
                    });
                }
            });
        });
    </script>

@endpush