@extends('admin.master')

@section('title')
<title>Payment List</title>
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Payment List</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Student ID</th>
                                <th>Semester</th>
                                <th>Year</th>
                                <th>Total Credit</th>
                                <th>Per Credit</th>
                                <th>Enrollment Fee</th>
                                <th>Waiver(%)</th>
                                <th>Total Amount</th>
                                <th>Total Paid</th>
                                <th>Total Due</th>
                                <th>Date</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $payment)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{ $payment->student_id}}</td>
                                <td>{{ $payment->course_semester }}</td>
                                <td>{{ $payment->course_year }}</td>
                                <td>{{ $payment->total_credit }}</td>
                                <td>{{ $payment->per_credit }}</td>
                                <td>{{ $payment->enrollment_fee }}</td>
                                <td>{{ $payment->waiver }}</td>
                                <td>{{ $payment->total_amount }}</td>
                                <td>{{ $payment->total_paid }}</td>
                                <td>{{ $payment->total_due }}</td>
                                <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d F Y') }}</td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <!-- Edit Button -->
                                        <a href="{{ route('payments.edit', $payment->id) }}" 
                                        class="btn btn-primary btn-sm" 
                                        data-bs-toggle="tooltip" 
                                        data-bs-placement="top" 
                                        title="Edit Payment">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <!-- Repayment Button (modal trigger) -->
                                        <button class="btn btn-warning btn-sm repayment-btn" 
                                                data-id="{{ $payment->id }}" 
                                                data-due="{{ $payment->total_due }}"
                                                data-bs-toggle="tooltip" 
                                                data-bs-placement="top" 
                                                title="Add Repayment">
                                            <i class="fas fa-hand-holding-dollar"></i>
                                        </button>

                                        <!-- Delete Button -->
                                        <a href="javascript:void(0)" 
                                        class="btn btn-danger btn-sm delete-btn" 
                                        data-id="{{ $payment->id }}" 
                                        data-bs-toggle="tooltip" 
                                        data-bs-placement="top" 
                                        title="Delete Payment">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>

                                    <!-- Hidden Delete Form -->
                                    <form id="delete-form-{{ $payment->id }}" action="{{ route('payments.destroy', $payment->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                            <!-- Repayment Modal -->
                            <div class="modal fade" id="repaymentModal" tabindex="-1" aria-labelledby="repaymentModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                <form id="repaymentForm" method="POST" action="{{ route('repayments.store') }}">
                                    @csrf
                                    <div class="modal-header">
                                    <h5 class="modal-title" id="repaymentModalLabel">Add Repayment</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                    
                                    <input type="hidden" name="payment_id" id="repayment_payment_id">

                                    <div class="mb-3">
                                        <label for="total_due_display" class="form-label">Total Due</label>
                                        <input type="number" id="total_due_display" class="form-control" readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label for="repayment_amount" class="form-label">Repayment Amount</label>
                                        <input type="number" id="repayment_amount" name="amount" class="form-control" step="0.01" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="repayment_date" class="form-label">Repayment Date</label>
                                        <input type="date" id="repayment_date" name="repayment_date" class="form-control" required>
                                    </div>

                                    </div>
                                    <div class="modal-footer">
                                    <button type="submit" id="repayment_submit_btn" class="btn btn-success">Submit Repayment</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </form>
                                </div>
                            </div>
                            </div>

                            @endforeach
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-center mt-3">
                        {!! $payments->withQueryString()->links('pagination::bootstrap-5') !!}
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
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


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
        // Bootstrap 5 tooltip enable
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
        })

        $('.repayment-btn').click(function() {
            var paymentId = $(this).data('id');
            var totalDue = parseFloat($(this).data('due')); // data-due attribute thakte hobe

            $('#repayment_payment_id').val(paymentId);
            $('#total_due_display').val(totalDue);

            if(totalDue <= 0) {
                $('#repayment_submit_btn').attr('disabled', true);
            } else {
                $('#repayment_submit_btn').attr('disabled', false);
            }

            $('#repaymentModal').modal('show');
        });

    </script>
    

@endpush