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
        padding: 30px 20px;
        border-right: 1px solid #dee2e6;
        height: 100%;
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

    @media (max-width: 768px) {
        .sidebar {
            border-right: none;
            border-bottom: 1px solid #dee2e6;
            min-height: auto;
        }

        .sidebar .nav-link {
            padding: 8px 0;
            font-size: 15px;
        }

        .sidebar h6 {
            text-align: center;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid mb-5">
    <div class="row flex-column flex-md-row">
        <!-- Sidebar -->
        <div class="col-md-3 sidebar mb-3 mb-md-0">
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
            @if(isset($groupedResults) )
                <div class="mt-4 px-3 px-md-4">
                    <h4 class="mb-4 text-primary fw-bold d-flex align-items-center">
                        <i class="fas fa-trophy me-2"></i> My Academic Results
                    </h4>

                    @foreach($groupedResults as $semesterKey => $results)
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-gradient text-white" style="background: linear-gradient(45deg, #4a00e0, #8e2de2);">
                                <h5 class="mb-0">
                                    {{ $semesterKey }} 
                                    @if($lastSemesterName && $lastSemesterName === $semesterKey)
                                        <span class="badge bg-warning text-dark ms-2">Last Semester</span>
                                    @endif
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped text-center mb-0">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>#</th>
                                                <th>Course Name</th>
                                                <th>Credit</th>
                                                <th>Point</th>
                                                <th>Grade</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($results as $index => $result)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $result->course->course_name ?? 'N/A' }}</td>
                                                    <td>{{ number_format($result->course_credit, 2) }}</td>
                                                    <td>{{ number_format($result->point, 2) }}</td>
                                                    <td class="fw-bold">{{ $result->grade }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="p-3 text-end">
                                    <strong>SGPA ({{ $semesterKey }}):</strong> 
                                    <span class="text-success fw-bold">{{ $semesterWiseGpa[$semesterKey] ?? '0.00' }}</span> / 4.00
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{-- CGPA --}}
                    <div class="alert alert-info mt-4 text-end">
                        <h5 class="mb-0">Cumulative GPA (CGPA): 
                            <span class="fw-bold text-primary">{{ $cgpa }} / 4.00</span>
                        </h5>
                    </div>
                </div>
            @else
                <div class="alert alert-warning text-center">No result found.</div>
            @endif
        </div>
    </div>
</div>
@endsection
