@extends('admin.master')

@section('title')
    <title>Assignment Course Edit | State University of Bangladesh</title>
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
                                            <h2 class="card-title pb-3" style="font-size: 20px">Course Edit</h4>

                                                <form method="POST" action="{{ route('courses.update',$course->id) }}" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    {{-- Title --}}
                                                    <div class="form-group row mb-4">
                                                        <label for="title" class="col-md-2 col-form-label">Title</label>
                                                        <div class="col-md-10">
                                                            <input 
                                                                type="text" 
                                                                id="title" 
                                                                name="title" 
                                                                class="form-control" 
                                                                placeholder="Course Title" 
                                                                value="{{ old('title', $course->title) }}" 
                                                                required
                                                            >
                                                            @error('title')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    {{-- Credits --}}
                                                    <div class="form-group row mb-4">
                                                        <label for="credit" class="col-md-2 col-form-label">Credits</label>
                                                        <div class="col-md-10">
                                                            <input 
                                                                type="text" 
                                                                id="credit" 
                                                                name="credit" 
                                                                class="form-control" 
                                                                placeholder="Course Credit" 
                                                                value="{{ old('credit', $course->credit) }}" 
                                                                required
                                                            >
                                                            @error('credit')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    {{-- Syllabus --}}
                                                    <div class="form-group row mb-4">
                                                        <label for="billing-syllabus" class="col-md-2 col-form-label">Syllabus</label>
                                                        <div class="col-md-10">
                                                            <select name="syllabus_id" id="billing-syllabus" class="form-control" required>
                                                                <option value="" disabled>Select Syllabus</option>
                                                                <option value="1" {{ old('syllabus_id', $course->syllabus_id) == '1' ? 'selected' : '' }}>OBE</option>
                                                                <option value="2" {{ old('syllabus_id', $course->syllabus_id) == '2' ? 'selected' : '' }}>UG</option>
                                                                <option value="3" {{ old('syllabus_id', $course->syllabus_id) == '3' ? 'selected' : '' }}>PG</option>
                                                            </select>
                                                            @error('syllabus_id')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    {{-- Status --}}
                                                    <div class="form-group row mb-4">
                                                        <label for="billing-status" class="col-md-2 col-form-label">Status</label>
                                                        <div class="col-md-10">
                                                            <select name="status" id="billing-status" class="form-control">
                                                                <option value="" disabled>Select Status</option>
                                                                <option value="1" {{ old('status', $course->status) == '1' ? 'selected' : '' }}>Active</option>
                                                                <option value="2" {{ old('status', $course->status) == '2' ? 'selected' : '' }}>Inactive</option>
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
                                            Update Course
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
        $(document).ready(function() {
            $('#select_course').change(function() {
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
        });
    </script>

    <script>
    $(document).ready(function () {
        function loadCourses(year, semester, selectedCourseId = null) {
            if (year && semester) {
                $.ajax({
                    url: "{{ route('get.courses.by.year.semester') }}",
                    method: "GET",
                    data: {
                        year: year,
                        semester: semester
                    },
                    success: function (response) {
                        let $select = $('#select_course');
                        $select.empty().append('<option value="" disabled selected>-- Select Course Name --</option>');

                        $.each(response, function (index, course) {
                            const selected = (selectedCourseId && selectedCourseId == course.course_name) ? 'selected' : '';
                            $select.append(`<option value="${course.course_name}" ${selected}>${course.course_name}</option>`);
                        });
                    }
                });
            }
        }

        // Get values on page load (Edit form)
        let year = $('#course_year').val();
        let semester = $('#course_semester').val();
        let selectedCourseId = "{{ old('course_name', $course->course_name) }}";
        loadCourses(year, semester, selectedCourseId);

        // On change
        $('#course_year, #course_semester').on('change', function () {
            let year = $('#course_year').val();
            let semester = $('#course_semester').val();
            loadCourses(year, semester);
        });
    });
</script>



@endpush