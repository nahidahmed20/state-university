@extends('admin.master')

@section('title')
<title>Profile</title>
@endsection

@section('content')

<div class="page-content">
    <div class="container-fluid">
        <div class="checkout-tabs">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10">
                    <div class="card shadow border-0 rounded-4">
                        <div class="card-header bg-primary text-white rounded-top-4">
                            <h4 class="mb-0">👤 Profile Information</h4>
                        </div>
                        <div class="card-body p-4">
                            @if($data)
                                <div class="row mb-4 text-center">
                                    <div class="col-12">
                                        @if($data->image)
                                            <img src="{{ asset($data->image) }}" width="120" height="120" class="rounded-circle border" alt="Profile Image">
                                        @else
                                            <img src="{{ asset('default-avatar.png') }}" width="120" height="120" class="rounded-circle border" alt="No Image">
                                        @endif
                                        <h5 class="mt-3">{{ $data->name ?? 'N/A' }}</h5>
                                        <p class="text-muted">{{ $data->email ?? 'N/A' }}</p>
                                    </div>
                                </div>

                                <table class="table table-bordered table-striped">
                                    <tbody>
                                        @php $type = Auth::user()->type; @endphp

                                        @if($type == 1)
                                            <tr>
                                                <th>User Type</th>
                                                <td>Admin/User</td>
                                            </tr>

                                        @elseif($type == 2)
                                            <tr>
                                                <th>Slug</th>
                                                <td>{{ $data->slug }}</td>
                                            </tr>
                                            <tr>
                                                <th>Teacher ID</th>
                                                <td>{{ $data->Teacher_id }}</td>
                                            </tr>
                                            <tr>
                                                <th>Phone</th>
                                                <td>{{ $data->phone }}</td>
                                            </tr>
                                            <tr>
                                                <th>Gender</th>
                                                <td>{{ $data->gender }}</td>
                                            </tr>
                                            <tr>
                                                <th>Address</th>
                                                <td>{{ $data->address }}</td>
                                            </tr>
                                            <tr>
                                                <th>Designation</th>
                                                <td>{{ $data->designation }}</td>
                                            </tr>
                                            <tr>
                                                <th>Status</th>
                                                <td><span class="badge bg-{{ $data->status == 'active' ? 'success' : 'danger' }}">{{ ucfirst($data->status) }}</span></td>
                                            </tr>

                                        @elseif($type == 3)
                                            <tr>
                                                <th>Student ID</th>
                                                <td>{{ $data->student_id }}</td>
                                            </tr>
                                            <tr>
                                                <th>Phone</th>
                                                <td>{{ $data->phone }}</td>
                                            </tr>
                                            <tr>
                                                <th>Syllabus</th>
                                                <td>{{ $data->syllabus }}</td>
                                            </tr>
                                            <tr>
                                                <th>Batch</th>
                                                <td>{{ $data->batch }}</td>
                                            </tr>
                                            <tr>
                                                <th>Login Status</th>
                                                <td><span class="badge bg-{{ $data->login_status == 'online' ? 'success' : 'secondary' }}">{{ ucfirst($data->login_status) }}</span></td>
                                            </tr>
                                            <tr>
                                                <th>Studentship</th>
                                                <td><span class="badge bg-info">{{ ucfirst($data->studentship_status) }}</span></td>
                                            </tr>
                                            <tr>
                                                <th>Address</th>
                                                <td>{{ $data->address }}</td>
                                            </tr>
                                            <tr>
                                                <th>Comment</th>
                                                <td>{{ $data->comment }}</td>
                                            </tr>
                                            <tr>
                                                <th>Status</th>
                                                <td><span class="badge bg-{{ $data->status == 'active' ? 'success' : 'danger' }}">{{ ucfirst($data->status) }}</span></td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            @else
                                <div class="alert alert-danger text-center">
                                    No profile data found.
                                </div>
                            @endif
                        </div>
                        <div class="card-footer text-end">
                            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-secondary">⬅ Back to Dashboard</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> 
</div>

@endsection
