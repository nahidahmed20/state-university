@extends('admin.master')

@section('title')
    <title>Admin Edit | State University of Bangladesh</title>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="checkout-tabs">
            <div class="row">
                <div class="col-xl-10 col-sm-9 mx-auto">
                    <div class="card">
                        <div class="card-body">
                            <div class="tab-content" id="v-pills-tabContent">
                                <div class="tab-pane fade show active" id="v-pills-shipping" role="tabpanel" aria-labelledby="v-pills-shipping-tab">
                                    <div>
                                        <h2 class="card-title pb-3" style="font-size: 20px">Admin Edit</h2>

                                        <form method="POST" action="{{ route('admins.update',$user->id) }}" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')

                                            {{-- Name --}}
                                            <div class="form-group row mb-4">
                                                <label for="name" class="col-md-2 col-form-label">Name</label>
                                                <div class="col-md-10">
                                                    <input type="text" id="admin_name" name="name" value="{{ old('name',$user->name) }}" class="form-control" placeholder="Admin Name">
                                                    @error('name')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            {{-- Email --}}
                                            <div class="form-group row mb-4">
                                                <label for="email" class="col-md-2 col-form-label">Email</label>
                                                <div class="col-md-10">
                                                    <input type="email" id="admin_email" name="email" value="{{ old('email',$user->email) }}" class="form-control" placeholder="Admin Email">
                                                    @error('email')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            {{-- Password (Optional) --}}
                                            <div class="form-group row mb-4">
                                                <label class="col-md-2 col-form-label">Password</label>
                                                <div class="col-md-10">
                                                    <div class="input-group">
                                                        <input type="password" id="password" name="password" class="form-control" placeholder="Enter New Password (optional)" />
                                                        <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#password">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    </div>
                                                    <small id="passwordHelp" class="text-danger"></small>
                                                    @error('password')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            {{-- Confirm Password (Optional) --}}
                                            <div class="form-group row mb-4">
                                                <label class="col-md-2 col-form-label">Confirm Password</label>
                                                <div class="col-md-10">
                                                    <div class="input-group">
                                                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Re-enter Password (optional)" />
                                                        <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#password_confirmation">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    </div>
                                                    <small id="confirmPasswordMessage" class="text-danger"></small>
                                                    @error('password_confirmation')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="form-group row mb-4">
                                                <label for="billing-status" class="col-md-2 col-form-label">Status</label>
                                                <div class="col-md-10">
                                                    <select name="status" id="billing-status" class="form-control">
                                                        <option value="" disabled>--Select Status--</option>
                                                        <option value="1" {{ old('status', $user->status) == '1' ? 'selected' : '' }}>Active</option>
                                                        <option value="2" {{ old('status', $user->status) == '2' ? 'selected' : '' }}>Inactive</option>
                                                    </select>
                                                    @error('status')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="row my-4">
                                                <div class="col-sm-6"></div>
                                                <div class="col-sm-6">
                                                    <div class="text-end">
                                                        <button type="submit" class="btn btn-success">
                                                            Admin Update
                                                        </button>
                                                    </div>
                                                </div>
                                            </div> 
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- container-fluid -->
    </div>
</div>
@endsection

@push('script')
<script>
    // Show/hide password
    $('.toggle-password').click(function () {
        var input = $($(this).data('target'));
        var icon = $(this).find('i');

        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    // Password length validation (only if user types something)
    $('#password').on('keyup', function () {
        var password = $(this).val();
        if (password && password.length < 8) {
            $('#passwordHelp').text('Password must be at least 8 characters.');
        } else {
            $('#passwordHelp').text('');
        }
    });

    // Confirm password match check
    $('#password, #password_confirmation').on('keyup', function () {
        var password = $('#password').val();
        var confirmPassword = $('#password_confirmation').val();

        if (confirmPassword && password !== confirmPassword) {
            $('#confirmPasswordMessage').text('Passwords do not match.');
        } else {
            $('#confirmPasswordMessage').text('');
        }
    });
</script>
@endpush
