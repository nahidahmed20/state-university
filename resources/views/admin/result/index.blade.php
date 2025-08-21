@extends('admin.master')

@section('title')
<title>Create List</title>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid py-2">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Create List</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Student ID</th>
                                    <th>Course</th>
                                    <th>Year</th>
                                    <th>Semester</th>
                                    <th>CCPA</th>
                                    <th>Letter Grade</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($results as $result)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $result->student->student_id }}</td>
                                    <td>{{ $result->course->title }}</td>
                                    <td>{{ $result->year }}</td>
                                    <td>{{ $result->semester }}</td>
                                    <td>{{ $result->cgpa }}</td>
                                    <td>{{ $result->letter_grade }}</td>

                                    <td class="text-center">
                                        <a href="{{ route('results.edit', $result->id) }}" class="btn btn-primary">
                                        <i class="fas fa-edit"></i> 
                                    </a>

                                    <a href="javascript:void(0)" class="btn btn-danger delete-btn" data-id="{{ $result->id }}">
                                        <i class="fas fa-trash-alt"></i> 
                                    </a>

                                        <!-- Hidden Delete Form -->
                                        <form id="delete-form-{{ $result->id }}" action="{{ route('results.destroy', $result->id) }}" method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center mt-3">
                            {!! $results->withQueryString()->links('pagination::bootstrap-5') !!}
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