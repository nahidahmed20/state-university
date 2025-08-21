@extends('frontend.master')
@section('title')
    Student Dashboard - State University Of Bangladesh
@endsection
@section('content')
@push('frontend_style')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f3f5;
        }

        .profile-header {
            background: linear-gradient(90deg, #4a00e0, #8e2de2);
            color: white;
            border-radius: 20px;
            padding: 30px;
            position: relative;
        }

        .profile-header img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px solid white;
            margin-bottom: 10px;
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

        .btn-instructor {
            position: absolute;
            top: 30px;
            right: 30px;
        }
        
    </style>
@endpush


<div class="container-fluid mb-5">
    <div class="row">
        <!-- Sidebar (col-md-3) -->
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
                    <a href="{{route('student.enrolled-courses')}}" class="nav-link">
                        <i class="fas fa-book"></i> Enrolled Courses
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('student.payment')}}" class="nav-link">
                        <i class="fas fa-credit-card"></i> Payment
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('student.result')}}" class="nav-link">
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

        <!-- Main Content (col-md-9) -->
        <div class="col-md-9 py-2">
            @if(request()->routeIs('student.profile'))
                <!-- Profile Edit Form (fills col-md-9) -->
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title pb-3" style="font-size: 20px">Edit My Profile</h2>
                        <form method="POST" action="{{ route('student-profile.update', $student->id) }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $student->id }}">

                            <!-- Student Name -->
                            <div class="form-group row mb-4">
                                <label for="username-input" class="col-md-2 col-form-label">Student Name</label>
                                <div class="col-md-10">
                                    <input type="text" id="username-input" name="name" class="form-control" placeholder="Enter Name" value="{{ old('name', $student->name) }}" required />
                                    @error('name')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="form-group row mb-4">
                                <label for="email-input" class="col-md-2 col-form-label">Email</label>
                                <div class="col-md-10">
                                    <input type="email" id="email-input" name="email" class="form-control" placeholder="Enter Email" value="{{ old('email', $student->email) }}" required />
                                    @error('email')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Current Image -->
                            <div class="form-group row mb-4">
                                <label class="col-md-2 col-form-label">Current Image</label>
                                <div class="col-md-10">
                                    @if($student->image)
                                        <img src="{{ asset($student->image) }}" alt="Student Image" style="max-height: 100px;">
                                    @else
                                        <p>No image uploaded.</p>
                                    @endif
                                </div>
                            </div>

                            <!-- New Image -->
                            <div class="form-group row mb-4">
                                <label for="image" class="col-md-2 col-form-label">Change Image</label>
                                <div class="col-md-10">
                                    <input type="file" id="image" class="form-control" name="image" />
                                    @error('image')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="form-group row mb-4">
                                <label for="phone-input" class="col-md-2 col-form-label">Phone</label>
                                <div class="col-md-10">
                                    <input type="number" id="phone-input" name="phone" class="form-control" placeholder="Enter Phone" value="{{ old('phone', $student->phone) }}" required />
                                    @error('phone')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Batch -->
                            <div class="form-group row mb-4">
                                <label for="batch-input" class="col-md-2 col-form-label">Batch</label>
                                <div class="col-md-10">
                                    <input type="text" id="batch-input" name="batch" class="form-control" placeholder="Enter Batch" value="{{ old('batch', $student->batch) }}" required />
                                    @error('batch')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Address -->
                            <div class="form-group row mb-4">
                                <label for="billing-address" class="col-md-2 col-form-label">Address</label>
                                <div class="col-md-10">
                                    <textarea class="form-control" id="billing-address" rows="3" name="address" placeholder="Enter full address">{{ old('address', $student->address) }}</textarea>
                                    @error('address')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Comment -->
                            <div class="form-group row mb-4">
                                <label for="billing-comment" class="col-md-2 col-form-label">Comment</label>
                                <div class="col-md-10">
                                    <textarea class="form-control" id="billing-comment" rows="3" name="comment" placeholder="Enter full comment">{{ old('comment', $student->comment) }}</textarea>
                                    @error('comment')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Syllabus -->
                            <div class="form-group row mb-4">
                                <label for="billing-syllabus" class="col-md-2 col-form-label">Syllabus</label>
                                <div class="col-md-10">
                                    <select name="syllabus" id="billing-syllabus" class="form-control" required>
                                        <option value="" disabled {{ old('syllabus', $student->syllabus) ? '' : 'selected' }}>--Select Syllabus--</option>
                                        <option value="1" {{ old('syllabus', $student->syllabus) == '1' ? 'selected' : '' }}>OBE</option>
                                        <option value="2" {{ old('syllabus', $student->syllabus) == '2' ? 'selected' : '' }}>UG</option>
                                        <option value="3" {{ old('syllabus', $student->syllabus) == '3' ? 'selected' : '' }}>PG</option>
                                    </select>
                                    @error('syllabus')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Login Status -->
                            <div class="form-group row mb-4">
                                <label for="billing-login_status" class="col-md-2 col-form-label">Login Status</label>
                                <div class="col-md-10">
                                    <select name="login_status" id="billing-login_status" class="form-control">
                                        <option value="" disabled {{ $student->login_status ? '' : 'selected' }}>--Select Login Status--</option>
                                        <option value="1" {{ old('login_status', $student->login_status) == 1 ? 'selected' : '' }}>Online</option>
                                        <option value="2" {{ old('login_status', $student->login_status) == 2 ? 'selected' : '' }}>Offline</option>
                                    </select>
                                    @error('login_status')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Studentship Status -->
                            <div class="form-group row mb-4">
                                <label for="billing-status" class="col-md-2 col-form-label">Studentship Status</label>
                                <div class="col-md-10">
                                    <select name="studentship_status" id="billing-status" class="form-control">
                                        <option value="" disabled {{ $student->studentship_status ? '' : 'selected' }}>--Select Studentship Status--</option>
                                        <option value="1" {{ old('studentship_status', $student->studentship_status) == 1 ? 'selected' : '' }}>Regular</option>
                                        <option value="2" {{ old('studentship_status', $student->studentship_status) == 2 ? 'selected' : '' }}>Irregular</option>
                                        <option value="3" {{ old('studentship_status', $student->studentship_status) == 3 ? 'selected' : '' }}>Dropout</option>
                                    </select>
                                    @error('studentship_status')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Old Password (readonly) -->
                            <div class="form-group row mb-4">
                                <label class="col-md-2 col-form-label">Old Password</label>
                                <div class="col-md-10">
                                    <input type="text" class="form-control" value="{{ $user->raw_password ?? 'Hidden' }}" readonly>
                                </div>
                            </div>

                            <!-- New Password -->
                            <div class="form-group row mb-4">
                                <label class="col-md-2 col-form-label">New Password</label>
                                <div class="col-md-10">
                                    <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password">
                                    @error('password')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Confirm New Password -->
                            <div class="form-group row mb-4">
                                <label class="col-md-2 col-form-label">Confirm New Password</label>
                                <div class="col-md-10">
                                    <input type="password" name="password_confirmation" class="form-control" placeholder="Leave blank to keep current password">
                                    @error('password_confirmation')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="form-group row mb-4">
                                <label for="billing-status" class="col-md-2 col-form-label">Status</label>
                                <div class="col-md-10">
                                    <select name="status" id="billing-status" class="form-control">
                                        <option value="" disabled {{ $student->status ? '' : 'selected' }}>--Select Status--</option>
                                        <option value="active" {{ old('status', $student->status) == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status', $student->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="form-group row">
                                <div class="col-md-10 offset-md-2">
                                    <button type="submit" class="btn btn-primary btn-lg btn-block">Update My Profile</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            @else
                <!-- Dashboard Content (fills col-md-9 when not on My Profile) -->
                <div class="profile-header mt-3">
                    <div class="text-center">
                        <img src="{{ asset($student->image) }}" alt="Profile" style="max-width: 150px; border-radius: 50%;">
                        <h2>{{ Auth::user()->name }}</h2>
                        <p>
                            <i class="fas fa-graduation-cap"></i> {{ $student->courses_count }} Courses Enrolled |
                            <i class="fas fa-certificate"></i> {{ $student->certificates_count }} Certificates
                        </p>
                    </div>
                </div>

                <div class="mt-5 px-4">
                    <h4><i class="fas fa-tachometer-alt"></i> Dashboard</h4>
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card-stats">
                                <h3>{{ $student->courses_count }}</h3>
                                <span><i class="fas fa-book-reader"></i> Enrolled Courses</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card-stats">
                                <h3>{{ $student->active_courses_count }}</h3>
                                <span><i class="fas fa-play-circle"></i> Active Courses</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card-stats">
                                <h3>{{ $student->completed_courses_count }}</h3>
                                <span><i class="fas fa-check-circle"></i> Completed Courses</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if(request()->routeIs('student.enrolled-courses'))
                <!-- Enrolled Courses Section -->
                <div class="mt-5 px-4">
                    <h4><i class="fas fa-book-reader"></i> My Enrolled Courses</h4>
                    <div class="row mt-4">
                        @forelse($enrollments as $enrollment)
                            <div class="col-md-4 mb-4">
                                <div class="card-stats text-center p-3 border rounded shadow-sm">
                                    <h5 class="mb-2">{{ $enrollment->course->course_name ?? 'N/A' }}</h5>
                                    <p class="mb-1"><strong>Course ID:</strong> {{ $enrollment->course->course_id ?? 'N/A' }}</p>
                                    <p class="mb-1"><strong>Credit:</strong> {{ $enrollment->course->credit ?? 'N/A' }}</p>
                                    <p class="mb-1"><strong>Type:</strong> {{ $enrollment->course->coursetype ?? 'N/A' }}</p>
                                    <p class="mb-1"><strong>Status:</strong> 
                                        @if($enrollment->status == 1)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-info text-center">
                                    You have not enrolled in any courses yet.
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>

    </div>
</div>


@endsection

