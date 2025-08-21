@extends('admin.master')

@section('title')
<title>Notification List</title>
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Notification List</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Student</th>
                                <th>Student ID</th>
                                <th>Batch</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($notifications as $notification)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{ $notification->name }}</td>
                                <td>{{ $notification->student_id }}</td>
                                <td>{{ $notification->batch }}</td>
                                <td>{{ $notification->message }}</td>
                                <td>{{ \Carbon\Carbon::parse($notification->date)->format('d F Y') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('notifications.edit', $notification->id) }}" class="btn btn-primary">
                                    <i class="fas fa-edit"></i> 
                                </a>

                                <a href="javascript:void(0)" class="btn btn-danger delete-btn" data-id="{{ $notification->id }}">
                                    <i class="fas fa-trash-alt"></i> 
                                </a>

                                    <!-- Hidden Delete Form -->
                                    <form id="delete-form-{{ $notification->id }}" action="{{ route('notifications.destroy', $notification->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>

                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center mt-3">
                        {!! $notifications->withQueryString()->links('pagination::bootstrap-5') !!}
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