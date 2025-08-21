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

    .card-stats {
        padding: 25px;
        text-align: center;
        border-radius: 15px;
        background-color: #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .card-stats h3 {
        font-size: 36px;
        font-weight: bold;
    }

    .card-stats span {
        font-size: 14px;
        color: gray;
    }
    
    .card-hover {
        transition: transform 0.3s ease;
    }

    .card-hover:hover {
        transform: scale(1.03);
    }
</style>
@endpush

@section('content')
<div class="container-fluid mb-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 sidebar">
            <h6 class="text-muted">WELCOME, <strong>{{ $student->name }}</strong></h6>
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
                    <a href="{{ route('student.payment') }}" class="nav-link">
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
            <h4 class="my-4 text-primary fw-bold d-flex align-items-center">
                <i class="fas fa-trophy me-2"></i> My Enrollments Course
            </h4>

            <div class="row">
                @foreach($groupedEnrollments as $semesterYear => $semesterEnrollments)
                    <div class="col-md-12 mb-4">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-primary text-white fw-bold">
                                <i class="fas fa-calendar-alt"></i> {{ $semesterYear }}
                            </div>

                            <div class="card-body p-0">
                                @php $totalCredits = 0; @endphp
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover align-middle m-0">
                                        <thead class="text-white" style="background: linear-gradient(90deg, #667eea, #764ba2);">
                                            <tr class="text-center">
                                                <th>#</th>
                                                <th>Course Name</th>
                                                {{-- <th>Course ID</th> --}}
                                                <th>Credit</th>
                                                {{-- <th>Type</th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($semesterEnrollments as $index => $enrollment)
                                                @php
                                                    $course = $courses->where('course_id', $enrollment->course_id)
                                                                    ->where('course_semester', $enrollment->course_semester)
                                                                    ->where('course_year', $enrollment->course_year)
                                                                    ->first();
                                                @endphp
                                                <tr class="text-center">
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $course->course_name ?? $enrollment->course_name }}</td>
                                                    {{-- <td>{{ $course->course_id ?? 'N/A' }}</td> --}}
                                                    <td>
                                                        {{ $course->course_credit ?? $enrollment->course_credit }}
                                                        @php $totalCredits += (float) ($course->course_credit ?? $enrollment->course_credit); @endphp
                                                    </td>
                                                    {{-- <td>{{ $course->course_type ?? 'N/A' }}</td> --}}
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr class="fw-bold text-center bg-light">
                                                <td colspan="2" class="text-end">Total Credit:</td>
                                                <td colspan="1" class="text-primary fs-5">{{ $totalCredits }}</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection


