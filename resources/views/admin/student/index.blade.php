@extends('admin.master')

@section('title')
<title>Student List</title>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid py-2">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Student List</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Studnt ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Batch</th>
                                    <th>Syllabus</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $student)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $student->student_id }}</td>
                                    <td>{{ $student->name }}</td>
                                    <td>{{ $student->email }}</td>
                                    <td>{{ $student->batch }}</td>
                                    <td>
                                        @if($student->syllabus_id == 1)
                                            OBE
                                        @elseif($student->syllabus_id == 2)
                                            UG
                                        @elseif($student->syllabus_id == 3)
                                            PG
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td style="text-align: center; vertical-align: middle;">
                                        @if($student->status == '1')
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary">
                                        <i class="fas fa-edit"></i> 
                                    </a>

                                    {{-- <a href="javascript:void(0)" class="btn btn-info view-btn" data-id="{{ $student->id }}">
                                        <i class="fas fa-eye"></i> 
                                    </a> --}}

                                    <a href="javascript:void(0)" class="btn btn-danger delete-btn" data-id="{{ $student->id }}">
                                        <i class="fas fa-trash-alt"></i> 
                                    </a>

                                        <!-- Hidden Delete Form -->
                                        <form id="delete-form-{{ $student->id }}" action="{{ route('students.destroy', $student->id) }}" method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center mt-3">
                            {!! $students->withQueryString()->links('pagination::bootstrap-5') !!}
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
    <!-- /.container-fluid -->

    <!-- Student View Modal -->
    <div class="modal fade" id="studentViewModal" tabindex="-1" aria-labelledby="studentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Student Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <table class="table table-bordered">
            <tbody id="student-details">
                <!-- AJAX data will load here -->
            </tbody>
            </table>
        </div>
        </div>
    </div>
    </div>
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
    <script>
    $(document).on('click', '.view-btn', function () {
        var studentId = $(this).data('id');
        $.ajax({
            url: "{{ url('students/show') }}/" + studentId,
            type: 'GET',
            success: function (res) {
                let html = `
                    <tr><th>Name</th><td>${res.name}</td></tr>
                    <tr><th>Student ID</th><td>${res.student_id}</td></tr>
                    <tr><th>Email</th><td>${res.email}</td></tr>
                    <tr><th>Phone</th><td>${res.phone ?? ''}</td></tr>
                    <tr><th>Batch</th><td>${res.batch ?? ''}</td></tr>
                    <tr><th>Address</th><td>${res.address ?? ''}</td></tr>
                    <tr><th>Comment</th><td>${res.comment ?? ''}</td></tr>
                    <tr><th>Syllabus</th><td>${res.syllabus}</td></tr>
                    <tr><th>Login Status</th><td>${res.login_status}</td></tr>
                    <tr><th>Studentship Status</th><td>${res.studentship_status}</td></tr>
                    <tr><th>Status</th><td>${res.status}</td></tr>
                    <tr><th>Photo</th><td><img src="${res.image ? '{{ asset('') }}' + res.image : ''}" width="100" alt="Student Photo"></td></tr>
                `;
                $('#student-details').html(html);
                $('#studentViewModal').modal('show');
            }
        });
    });
</script>

@endpush