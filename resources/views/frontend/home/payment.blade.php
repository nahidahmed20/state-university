@extends('frontend.master')

@section('title')
    Student Dashboard - State University Of Bangladesh
@endsection

@push('frontend_style')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
    body {
        background-color: #f1f3f5;
    }

    .sidebar {
        background-color: #ffffff;
        height: 100%;
        padding: 30px 20px;
        border-right: 1px solid #dee2e6;
        min-height: 100vh;
    }

    .sidebar .nav-link {
        color: #333;
        padding: 10px 5px;
        font-size: 16px;
    }

    .sidebar .nav-link i {
        width: 20px;
        text-align: center;
        margin-right: 8px;
    }

    .sidebar .nav-link:hover {
        background-color: #f0f0f0;
        border-radius: 5px;
    }

    .card-payment {
        border-radius: 15px;
        background-color: #ffffff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        padding: 25px;
        transition: transform 0.2s;
    }

    .card-payment:hover {
        transform: translateY(-3px);
    }

    .card-payment h5 {
        font-weight: bold;
        color: #4a00e0;
    }

    .card-payment p {
        margin-bottom: 6px;
        font-size: 17px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid mb-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 sidebar">
            <h6 class="text-muted">WELCOME, <strong>{{ Auth::user()->name }}</strong></h6>
            <ul class="nav flex-column mt-3">
                <li class="nav-item">
                    <a href="{{ route('student.dashboard') }}" class="nav-link">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('student.profile') }}" class="nav-link">
                        <i class="fas fa-user"></i> My Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('student.enrolled-courses') }}" class="nav-link">
                        <i class="fas fa-book"></i> Enrolled Courses
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('student.payment') }}" class="nav-link active">
                        <i class="fas fa-credit-card"></i> Payment
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('student.result') }}" class="nav-link">
                        <i class="fas fa-trophy"></i> Results
                    </a>
                </li>
                <hr>
                <li class="nav-item">
                    <form action="{{ route('student.logout') }}" method="GET" style="display: inline;">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link" style="padding: 0; border: none; background: none;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 py-2">
            <div class="mt-5 px-4">
                <h4 class="mb-4 text-primary fw-bold d-flex align-items-center">
                    <i class="fas fa-credit-card me-2"></i> My Payment History
                </h4>

                @if($payments->isNotEmpty())
                    @php
                        $totalPaid = 0;
                        $totalWaiverAmount = 0;
                        $totalDue = 0;
                        $totalCredit = 0;
                        $totalAmount = 0;
                    @endphp

                    <div class="table-responsive rounded shadow-sm">
                        <table class="table table-hover table-bordered align-middle bg-white">
                            <thead class="text-white" style="background: linear-gradient(90deg, #667eea, #764ba2);">
                                <tr class="text-center">
                                    <th>#</th>
                                    <th>Semester</th>
                                    <th>Year</th>
                                    <th>Total Credit</th>
                                    <th>Per Credit</th>
                                    <th>Total Amount (৳)</th>
                                    <th>Waiver (৳)</th>
                                    <th>Paid (৳)</th>
                                    <th>Due (৳)</th>
                                    <th>Payment Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payments as $key => $payment)
                                    @php
                                        // লুপের মধ্যে যোগফল হিসাব করা হচ্ছে
                                        $totalCredit += $payment->total_credit;
                                        $totalAmount += $payment->total_amount;
                                        $totalWaiverAmount += $payment->waiver;
                                        $totalPaid += $payment->total_paid;
                                        $totalDue += $payment->total_due;
                                    @endphp
                                    <tr class="text-center">
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $payment->course_semester ?? '-' }}</td>
                                        <td>{{ $payment->course_year ?? '-' }}</td>
                                        <td>{{ $payment->total_credit }}</td>
                                        <td>{{ $payment->per_credit }}</td>
                                        <td class="text-success">৳{{ number_format($payment->total_amount, 2) }}</td>
                                        <td class="text-warning">৳{{ number_format($payment->waiver, 2) }}</td>
                                        <td class="text-primary fw-bold">৳{{ number_format($payment->total_paid, 2) }}</td>
                                        <td class="text-danger fw-bold">৳{{ number_format($payment->total_due, 2) }}</td>
                                        <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M, Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="fw-bold text-center bg-light">
                                <tr>
                                    <td colspan="3" class="text-end">Total</td>
                                    <td>{{ number_format($totalCredit, 2) }}</td>
                                    <td>--</td>
                                    <td class="text-success">৳{{ number_format($totalAmount, 2) }}</td>
                                    <td class="text-warning">৳{{ number_format($totalWaiverAmount, 2) }}</td>
                                    <td class="text-primary">৳{{ number_format($totalPaid, 2) }}</td>
                                    <td class="text-danger">৳{{ number_format($totalDue, 2) }}</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info text-center shadow-sm mt-4">
                        <i class="fas fa-info-circle me-1"></i> No payment records found.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
