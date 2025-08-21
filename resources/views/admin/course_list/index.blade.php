@extends('admin.master')

@section('title')
    <title>Course List | State University of Bangladesh</title>
@endsection
@section('content')
<div class="container-fluid py-2">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Course List</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Semester</th>
                                <th>Year</th>
                                <th>Course Name</th>
                                <th>Course ID</th>
                                <th>Course Credit</th>
                                <th>Course Type</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($courseLists as $course)
                            <tr>
                                <td>{{ $loop->iteration}}</td>
                                <td>{{ $course->course_semester }}</td>
                                <td>{{ $course->course_year }}</td>
                                <td>{{ $course->course_name }}</td>
                                <td>{{ $course->course_id }}</td>
                                <td>{{ $course->course_credit }}</td>
                                <td>{{ $course->course_type }}</td>
                                <td style="text-align: center; vertical-align: middle;">
                                    @if($course->status == 'active')
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('course-list.edit', $course->id) }}" class="btn btn-primary">
                                    <i class="fas fa-edit"></i> 
                                </a>

                                <a href="javascript:void(0)" class="btn btn-danger delete-btn" data-id="{{ $course->id }}">
                                    <i class="fas fa-trash-alt"></i> 
                                </a>

                                    <!-- Hidden Delete Form -->
                                    <form id="delete-form-{{ $course->id }}" action="{{ route('course-list.destroy', $course->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>

                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center mt-3">
                        {!! $courseLists->withQueryString()->links('pagination::bootstrap-5') !!}
                    </div>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->
    
</div>
@endsection

@push('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).on('click', '.delete-btn', function (e) {
            e.preventDefault();
            var studentId = $(this).data('id');

            Swal.fire({
                title: 'Are you sure?',
                text: "You want to delete this student?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#delete-form-' + studentId).submit();
                }
            });
        });
    </script>
@endpush