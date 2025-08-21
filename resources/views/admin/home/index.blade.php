@extends('admin.master')

@section('title')
<title>Dashboard | State University of Bangladesh</title>
@endsection
@section('content')
<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #1e3c72, #2a5298);
    }
</style>
    
<div class="page-content">
    <div class="container-fluid">

        <!-- Page Title -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="font-weight-bold mb-0">🎓 Admin Dashboard</h4>
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Welcome Card -->
        <div class="row mb-4">
            <div class="col-lg-12">
                <div class="card shadow rounded-4 border-0 bg-gradient-primary text-white">
                    <div class="card-body d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="mb-2">Welcome back, <strong>{{ Auth::user()->name }}</strong> 👋</h5>
                            <p class="mb-0">Here's a quick overview of the system.</p>
                        </div>
                        <img src="{{ asset('/backend/assets/images/profile-img.png') }}" alt="Profile" width="80" class="ms-3 rounded-circle border border-white">
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row">
            <!-- Total Students -->
            <div class="col-md-6 col-xl-3 mb-4">
                <div class="card shadow border-0 rounded-4 bg-light">
                    <div class="card-body text-center">
                        <div class="mb-2">
                            <i class="fas fa-users fa-2x text-primary"></i>
                        </div>
                        <h6 class="mb-0">Total Students</h6>
                        <h3 class="fw-bold text-dark">{{ $studentCount }}</h3>
                    </div>
                </div>
            </div>

            <!-- Total Courses -->
            <div class="col-md-6 col-xl-3 mb-4">
                <div class="card shadow border-0 rounded-4 bg-light">
                    <div class="card-body text-center">
                        <div class="mb-2">
                            <i class="fas fa-book-open fa-2x text-success"></i>
                        </div>
                        <h6 class="mb-0">Total Courses</h6>
                        <h3 class="fw-bold text-dark">{{ $courseCount }}</h3>
                    </div>
                </div>
            </div>

            <!-- Optional: Add more cards later -->
            <div class="col-md-6 col-xl-3 mb-4">
                <div class="card shadow border-0 rounded-4 bg-light">
                    <div class="card-body text-center">
                        <div class="mb-2">
                            <i class="fas fa-chalkboard-teacher fa-2x text-warning"></i>
                        </div>
                        <h6 class="mb-0">Teachers</h6>
                        <h3 class="fw-bold text-dark">{{$teacherCount}}</h3>
                    </div>
                </div>
            </div>

            

        </div>

    </div>
</div>

@endsection