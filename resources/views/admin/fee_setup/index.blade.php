@extends('admin.master')

@section('title')
<title>Fee Setup List</title>
@endsection

@section('content')

<div class="page-content">
    <div class="container-fluid py-2">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Payment List</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="feeTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Student</th>
                                    <th>Semester</th>
                                    <th>Year</th>
                                    <th>Total Credit</th>
                                    <th>Per Credit</th>
                                    <th>Enrollment Fee</th>
                                    <th>Waiver</th>
                                    <th>Total Amount</th>
                                    <th>Comment</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($fees as $fee)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $fee->student->student_id ?? '' }} </td>
                                    <td>{{ $fee->semester }}</td>
                                    <td>{{ $fee->year }}</td>
                                    <td>{{ $fee->total_credit }}</td>
                                    <td>{{ $fee->per_credit }}</td>
                                    <td>{{ $fee->enrollment_fee }}</td>
                                    <td>{{ $fee->waiver }}</td>
                                    <td>{{ $fee->total_amount }}</td>
                                    <td>{{ $fee->comment }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <!-- Edit Button -->
                                            <a href="{{ route('fee-setups.edit', $fee->id) }}" 
                                            class="btn btn-primary btn-sm" 
                                            title="Edit Fee">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <!-- Delete Button -->
                                            <a href="javascript:void(0)" 
                                            class="btn btn-danger btn-sm delete-btn" 
                                            data-id="{{ $fee->id }}" 
                                            title="Delete Fee">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>

                                            <!-- Hidden Delete Form -->
                                            <form id="delete-form-{{ $fee->id }}" action="{{ route('fee-setups.destroy', $fee->id) }}" method="POST" style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="d-flex justify-content-center mt-3">
                            {!! $fees->withQueryString()->links('pagination::bootstrap-5') !!}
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