@extends('frontend.master')
@section('title')
    Register Student - State University Of Bangladesh
@endsection
@section('content')

    <div class="page-content">
        <div class="container-fluid">
            <div class="checkout-tabs">
                <div class="row" >
                    <div class="col-xl-8 col-lg-7 mx-auto pt-3" >
                        <div class="card" style="background-color: #f0f8ff;">
                            <div class="card-body" >
                                <div class="tab-content" id="v-pills-tabContent">
                                    <div class="tab-pane fade show active" id="v-pills-shipping" role="tabpanel" aria-labelledby="v-pills-shipping-tab">
                                        <div>
                                        <h2 class="card-title py-2" style="font-size: 20px; color: #0878f7; font-weight: 600; ">Student Register</h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row pt-1">
                    <div class="col-xl-8 col-sm-7 mx-auto">
                        <div class="card">
                            <div class="card-body">
                                <div class="tab-content" id="v-pills-tabContent">
                                    <div class="tab-pane fade show active" id="v-pills-shipping" role="tabpanel" aria-labelledby="v-pills-shipping-tab">
                                        <div>
                                            <form method="POST" action="{{ route('register.student') }}" enctype="multipart/form-data">
                                                @csrf
                                            
                                                <!-- Student Name -->
                                                <div class="form-group row mb-4">
                                                    <label for="username-input" class="col-md-2 col-form-label">Student Name</label>
                                                    <div class="col-md-10">
                                                        <input type="text" id="username-input" name="name" class="form-control" placeholder="Enter Name" value="{{ old('name') }}" required />
                                                        @error('name')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="form-group row mb-4">
                                                    <label for="student_id" class="col-md-2 col-form-label">Student ID</label>
                                                    <div class="col-md-10">
                                                        <input type="text" id="student_id" name="student_id" class="form-control" placeholder="Enter Student ID" value="{{ old('student_id') }}" required />
                                                        @error('student_id')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            
                                                <!-- Email -->
                                                <div class="form-group row mb-4">
                                                    <label for="email-input" class="col-md-2 col-form-label">Email</label>
                                                    <div class="col-md-10">
                                                        <input type="email" id="email-input" name="email" class="form-control" placeholder="Enter Email" value="{{ old('email') }}" required />
                                                        @error('email')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            
                                                <!-- Image -->
                                                <div class="form-group row mb-4">
                                                    <label for="image-input" class="col-md-2 col-form-label">Image</label>
                                                    <div class="col-md-10">
                                                        <input type="file" id="image-input" class="form-control" name="image" required />
                                                        @error('image')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            
                                                <!-- Phone -->
                                                <div class="form-group row mb-4">
                                                    <label for="phone-input" class="col-md-2 col-form-label">Phone</label>
                                                    <div class="col-md-10">
                                                        <input type="number" id="phone-input" name="phone" class="form-control" placeholder="Enter Phone" value="{{ old('phone') }}" required />
                                                        @error('phone')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            
                                                <!-- Batch -->
                                                <div class="form-group row mb-4">
                                                    <label for="batch-input" class="col-md-2 col-form-label">Batch</label>
                                                    <div class="col-md-10">
                                                        <input type="text" id="batch-input" name="batch" class="form-control" placeholder="Enter Batch" value="{{ old('batch') }}" required />
                                                        @error('batch')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            
                                                <!-- Address -->
                                                <div class="form-group row mb-4">
                                                    <label for="address-input" class="col-md-2 col-form-label">Address</label>
                                                    <div class="col-md-10">
                                                        <textarea class="form-control" id="address-input" rows="3" name="address" placeholder="Enter full address">{{ old('address') }}</textarea>
                                                        @error('address')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Captcha Section -->
                                                <div class="form-group row mb-4">
                                                    <label class="col-md-2 col-form-label">Captcha</label>
                                                    <div class="col-md-10">
                                                        <div class="d-flex align-items-center gap-3 mb-2">
                                                            <img src="{{ captcha_src('easy') }}" id="captcha-img" alt="Captcha Image" style="cursor:pointer;">
                                                            <input type="text" name="captcha" id="captcha-input" class="form-control mt-2" placeholder="Enter Captcha" required />
                                                        </div>
                                                        
                                                        @error('captcha') <div class="text-danger">{{ $message }}</div> @enderror
                                                    </div>
                                                </div>


                                                <!-- Submit Button -->
                                                <div class="form-group row">
                                                    <div class="col-md-10 offset-md-2 ">
                                                        <button type="submit" class="btn btn-primary">Register</button>
                                                    </div>
                                                </div>
                                            </form>

                                        </div>
                                    </div>
                                </div> <!-- tab-content -->
                            </div> <!-- card-body -->
                        </div> <!-- card -->
                    </div> <!-- col -->
                </div> <!-- row -->
            </div> <!-- checkout-tabs -->
        </div> <!-- container-fluid -->
    </div> <!-- page-content -->

    <!-- Password Toggle Script -->
    <script>
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function () {
                const target = document.querySelector(this.dataset.target);
                const icon = this.querySelector('i');
                if (target.type === 'password') {
                    target.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    target.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Captcha Reload Script -->
    <script>
        $(document).ready(function() {
            $('#captcha-img').click(function () {
                reloadCaptcha();
            });

            $('#reload-captcha').click(function () {
                reloadCaptcha();
            });

            function reloadCaptcha() {
                $('#captcha-img').attr('src', '{{ captcha_src("easy") }}' + '?' + Date.now());
                $('#captcha-input').val('');
            }
        });
    </script>

@endsection
