@extends('admin.master')

@section('title')
    <title>Teacher Edit | State University of Bangladesh</title>
@endsection
@push('style')
    

    <style>
    input.form-control::placeholder {
    color: red;
}
</style>

@endpush
@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="checkout-tabs">
            <div class="row">
                <div class="col-xl-10 col-sm-9 mx-auto">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="card-title pb-3" style="font-size: 20px">Edit Teacher</h2>

                            <form method="POST" action="{{ route('teachers.update', $teacher->id) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <!-- Teacher Name -->
                                <div class="form-group row mb-4">
                                    <label class="col-md-2 col-form-label">Name</label>
                                    <div class="col-md-10">
                                        <input type="text" name="name" class="form-control" value="{{ old('name', $teacher->name) }}" required>
                                        @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="form-group row mb-4">
                                    <label for="billing-date-address" class="col-md-2 col-form-label"> Teacher Id</label>
                                    <div class="col-md-10">
                                        <input type="text" id="teacher_id" name="teacher_id" class="form-control" placeholder="Enter Teacher Id" value="{{ $teacher->teacher_id }}" required />
                                        @error('teacher_id')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="form-group row mb-4">
                                    <label class="col-md-2 col-form-label">Email</label>
                                    <div class="col-md-10">
                                        <input type="email" name="email" class="form-control" value="{{ old('email', $teacher->email) }}" required>
                                        @error('email') <div class="text-danger">{{ $message }}</div> @enderror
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
                                        @error('password') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <!-- Confirm New Password -->
                                <div class="form-group row mb-4">
                                    <label class="col-md-2 col-form-label">Confirm New Password</label>
                                    <div class="col-md-10">
                                        <input type="password" name="password_confirmation" class="form-control" placeholder="Leave blank to keep current password">
                                        @error('password_confirmation') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <!-- Status -->
                                <div class="form-group row mb-4">
                                    <label class="col-md-2 col-form-label">Status</label>
                                    <div class="col-md-10">
                                        <select name="status" class="form-control" required>
                                            <option value="1" {{ old('status', $teacher->status) == '1' ? 'selected' : '' }}>Active</option>
                                            <option value="2" {{ old('status', $teacher->status) == '2' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('status') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <!-- Submit -->
                                <div class="row my-4">
                                    <div class="col-sm-6"></div>
                                    <div class="col-sm-6 text-end">
                                        <button type="submit" class="btn btn-primary">Update Teacher</button>
                                    </div>
                                </div>

                            </form> <!-- End Form -->
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- container-fluid -->
    </div>
</div>
@endsection
