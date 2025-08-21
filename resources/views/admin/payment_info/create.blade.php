@extends('admin.master')

@section('title')
    <title>Payment Create | State University of Bangladesh</title>
@endsection
@section('content')
<style>
    /* main selection box */
.select2-container--default .select2-selection--single {
    height: 40px !important;              /* box height */
    padding: 6px 12px !important;         /* top-bottom padding */
    display: flex;
    align-items: center;                   /* vertical alignment */
}

/* selected text vertical align */
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: normal !important;
}

/* arrow icon vertically centered */
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 45px !important;
}

</style>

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
                                            <h2 class="card-title pb-3" style="font-size: 20px">Payment Add</h4>

                                                <form method="POST" action="{{ route('payments.store') }}" enctype="multipart/form-data">
                                                    @csrf
                                                
                                                    <!-- Studnet Name -->
                                                    <div class="form-group row mb-4">
                                                        <label for="student_id" class="col-md-2 col-form-label">Student ID</label>
                                                        <div class="col-md-10">
                                                            <select name="student_id" id="student_id" class="form-control select2" required>
                                                                <option value="" disabled selected>--Select Student--</option>
                                                                @foreach ($students as $student)
                                                                    <option value="{{ $student->student_id }}"
                                                                        data-name="{{ $student->name }}" 
                                                                        data-batch="{{ $student->batch }}"
                                                                        {{ old('student_id') == $student->student_id ? 'selected' : '' }}>
                                                                        {{ $student->student_id }} 
                                                                    </option>

                                                                @endforeach
                                                            </select>
                                                            @error('student_id')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                
                                                    <div class="row mb-3">
                                                        <label class="col-md-2 col-form-label">Student Name</label>
                                                        <div class="col-md-10">
                                                            <input type="text" id="student_name_display" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="row mb-3">
                                                        <label class="col-md-2 col-form-label">Batch</label>
                                                        <div class="col-md-10">
                                                            <input type="text" id="student_batch_display" class="form-control" readonly>
                                                        </div>
                                                    </div>


                                                    <!-- Semester -->
                                                    <div class="row mb-3">
                                                        {{-- Course Semester --}}
                                                        <div class="col-md-6">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <label for="course_semester" class="form-label">Course Semester</label>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <select name="course_semester" id="course_semester" class="form-select" required>
                                                                        <option value="">--Select Semester--</option>
                                                                        <option value="Spring">Spring</option>
                                                                        <option value="Summer">Summer</option>
                                                                        <option value="Fall">Fall</option>
                                                                    </select>
                                                                    @error('course_semester')
                                                                        <small class="text-danger">{{ $message }}</small>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- Course Year --}}
                                                        <div class="col-md-6">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <label for="course_year" class="form-label">Course Year</label>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <select name="course_year" id="course_year" class="form-select" required>
                                                                        <option value="">--Select Year--</option>
                                                                        @for ($year = 2020; $year <= now()->year; $year++)
                                                                            <option value="{{ $year }}">{{ $year }}</option>
                                                                        @endfor
                                                                    </select>
                                                                    @error('course_year')
                                                                        <small class="text-danger">{{ $message }}</small>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <!-- Credit -->

                                                    <!-- Total Credit -->
                                                    <div class="form-group row mb-3">
                                                        <label for="total_credit" class="col-md-2 col-form-label">Total Credit</label>
                                                        <div class="col-md-10">
                                                            <input type="number" step="0.001" id="total_credit" name="total_credit" class="form-control" placeholder="Enter Total Credit" value="{{ old('total_credit') }}" required />
                                                            @error('total_credit')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    

                                                    <!-- Per Credit -->
                                                    <div class="form-group row mb-3">
                                                        <label for="per_credit" class="col-md-2 col-form-label">Per Credit</label>
                                                        <div class="col-md-10">
                                                            <input type="number" step="0.001" id="per_credit" name="per_credit" class="form-control" placeholder="Enter Per Credit" value="{{ old('per_credit') }}" required />
                                                            @error('per_credit')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Enrollment Fee -->
                                                    <div class="form-group row mb-3">
                                                        <label for="enrollment_fee" class="col-md-2 col-form-label">Enrollment Fee</label>
                                                        <div class="col-md-10">
                                                            <input type="number" step="0.001" id="enrollment_fee" name="enrollment_fee" class="form-control" placeholder="Enrollment Fee" value="{{ old('enrollment_fee') }}" required />
                                                            @error('enrollment_fee')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Waiver -->
                                                    <div class="form-group row mb-3">
                                                        <label for="waiver" class="col-md-2 col-form-label">Waiver(%)</label>
                                                        <div class="col-md-10">
                                                            <input type="number" step="0.001" id="waiver" name="waiver" class="form-control" placeholder="Enter Waiver" value="{{ old('waiver') ?? 0 }}" required />
                                                            @error('waiver')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Total Paid -->
                                                    <div class="form-group row mb-3">
                                                        <label for="total_paid" class="col-md-2 col-form-label">Total Paid</label>
                                                        <div class="col-md-10">
                                                            <input type="number" step="0.001" id="total_paid" name="total_paid" class="form-control" placeholder="Enter Total Paid" value="{{ old('total_paid') }}" required />
                                                            @error('total_paid')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Payment Date -->
                                                    <div class="form-group row mb-4">
                                                        <label for="payment_date" class="col-md-2 col-form-label">Payment Date</label>
                                                        <div class="col-md-10">
                                                            <input type="date" id="payment_date" name="payment_date" class="form-control" value="{{ old('payment_date') }}" required />
                                                            @error('payment_date')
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
                                             Create Payment
                                        </button>
                                    </div>
                                </div>
                                <!-- end col -->
                            </div> 
                        </form>

                        <hr style="border: 1px solid black;">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h4 class="mb-3">Import Payment from Excel</h4>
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

@push('script')
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {

            // Initialize Select2 with matcher for value + text search
            $('#student_id').select2({
                placeholder: "--Select Student--",
                allowClear: true,
                width: '100%',
                matcher: function(params, data) {
                    if ($.trim(params.term) === '') return data;

                    var term = params.term.toLowerCase();

                    // match option text
                    if (data.text && data.text.toLowerCase().indexOf(term) > -1) return data;

                    // match option value
                    if (data.id && data.id.toLowerCase().indexOf(term) > -1) return data;

                    return null; // no match
                }
            });

            // on change: fill name and batch
            $('#student_id').on('change', function() {
                let selectedOption = $(this).find(':selected');
                let name = selectedOption.data('name') || '';
                let batch = selectedOption.data('batch') || '';

                $('#student_name_display').val(name);
                $('#student_batch_display').val(batch);
            });

            // on page load: fill old value if exists
            let oldOption = $('#student_id').find(':selected');
            if(oldOption.val()) {
                $('#student_name_display').val(oldOption.data('name') || '');
                $('#student_batch_display').val(oldOption.data('batch') || '');
            }
        });
    </script>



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
        $('#course_select').on('change', function () {
            var courseId = $(this).val();

            if (courseId) {
                $.ajax({
                    url: '/get-course-details/' + courseId,
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        console.log(data.course_name);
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
    {{-- <script>
        $('#student_id').on('change', function () {
            var studentName = $(this).val();

            if (studentName) {
                $.ajax({
                    url: '/get-student-id/' + studentName,
                    type: 'GET',
                    success: function (response) {
                        $('#student_id').val(response.student_id);
                    },
                    error: function () {
                        alert('Student ID loading problem.');
                    }
                });
            }
        });
    </script> --}}

    <script>
    $(document).ready(function() {

        $('#student_id').select2({
            placeholder: "--Select Student--",
            allowClear: true,
            width: '100%',
            matcher: function(params, data) {
                if ($.trim(params.term) === '') return data;
                var term = params.term.toLowerCase();
                if (data.text.toLowerCase().indexOf(term) > -1) return data;
                if (data.id.toLowerCase().indexOf(term) > -1) return data;
                return null;
            }
        });

        function updateTotalCredit() {
            var studentId = $('#student_id').val();
            var semester = $('#course_semester').val();
            var year = $('#course_year').val();

            if (studentId && semester && year) {
                $.ajax({
                    url: '/enrollments/total-credit',
                    type: 'GET',
                    data: { student_id: studentId, semester: semester, year: year },
                    dataType: 'json',
                    success: function(data) {
                        $('#total_credit').val(data.total_credit);
                    },
                    error: function(xhr) {
                        console.error(xhr);
                        $('#total_credit').val('');
                    }
                });
            } else {
                $('#total_credit').val('');
            }
        }

        // Trigger on semester/year change
        $('#course_semester, #course_year').on('change', updateTotalCredit);

        // Optional: trigger on student change as well
        $('#student_id').on('change', function() {
            // reset total_credit if semester/year not selected yet
            $('#total_credit').val('');
        });

    });
    </script>



@endpush