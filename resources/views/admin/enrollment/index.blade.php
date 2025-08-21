@extends('admin.master')

@section('title')
<title>Enrollment List</title>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid py-2">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" >
                        <h3 class="card-title">Enrollment List</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Student ID</th>
                                    <th>Course</th>
                                    <th>Syllabus</th>
                                    <th>Year</th>
                                    <th>Result Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($enrollments as $enrollment)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $enrollment->student->student_id }}</td>
                                    <td>{{ $enrollment->course->title }}</td>
                                    <td>
                                        @if($enrollment->syllabus_id == 1)
                                            OBE
                                        @elseif($enrollment->syllabus_id == 2)
                                            UG
                                        @elseif($enrollment->syllabus_id == 3)
                                            PG
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>{{ $enrollment->year }}</td>
                                    <td>
                                        @if($enrollment->result_status == 0) Pending
                                        @elseif($enrollment->result_status == 1) Passed
                                        @elseif($enrollment->result_status == 2) Failed
                                        @elseif($enrollment->result_status == 3) Incomplete
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('enrollments.edit', $enrollment->id) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="javascript:void(0)" class="btn btn-sm btn-danger delete-btn" data-id="{{ $enrollment->id }}">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                        <form id="delete-form-{{ $enrollment->id }}" action="{{ route('enrollments.destroy', $enrollment->id) }}" method="POST" style="display:none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center mt-3">
                            {!! $enrollments->withQueryString()->links('pagination::bootstrap-5') !!}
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
</div>
<!-- /.container-fluid -->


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