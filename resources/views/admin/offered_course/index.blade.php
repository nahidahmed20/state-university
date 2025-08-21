@extends('admin.master')

@section('title')
<title>Offered Course List</title>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid py-2">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Offered Course List</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Course</th>
                                    <th>Syllabus</th>
                                    <th>Teacher</th>
                                    <th>Semester</th>
                                    <th>Year</th>
                                    <th>Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($offered_courses as $offered_course)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $offered_course->course->title }}</td>
                                    <td>
                                        @if($offered_course->syllabus_id == 1)
                                            OBE
                                        @elseif($offered_course->syllabus_id == 2)
                                            UG
                                        @elseif($offered_course->syllabus_id == 3)
                                            PG
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>{{ $offered_course->teacher->name }}</td>
                                    <td>{{ $offered_course->semester }}</td>
                                    <td>{{ $offered_course->year }}</td>
                                    <td>
                                        @if($offered_course->status == 1)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <!-- Edit Button -->
                                        <a href="{{ route('offered-courses.edit', $offered_course->id) }}"  
                                        class="btn btn-primary btn-sm"  
                                        title="Edit Course">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <!-- Delete Button -->
                                        <a href="javascript:void(0)"  
                                        class="btn btn-danger btn-sm delete-btn"  
                                        data-id="{{ $offered_course->id }}" 
                                        title="Delete Course">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>

                                        <!-- Hidden Delete Form -->
                                        <form id="delete-form-{{ $offered_course->id }}" 
                                            action="{{ route('offered-courses.destroy', $offered_course->id) }}" 
                                            method="POST" 
                                            style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="d-flex justify-content-center mt-3">
                            {!! $offered_courses->withQueryString()->links('pagination::bootstrap-5') !!}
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
        var courseId = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "You want to delete this course?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#delete-form-' + courseId).submit();
            }
        });
    });
</script>
@endpush
