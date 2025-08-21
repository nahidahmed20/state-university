@extends('frontend.master')
@section('title')
    Login Student - State University Of Bangladesh
@endsection
@section('content')

    <div class="page-content">
        <div class="container-fluid">
            <div class="checkout-tabs">
                <div class="row">
                    <div class="col-xl-8 col-lg-7 mx-auto pt-4">
                        <div class="card" style="background-color: #f0f8ff;">
                            <div class="card-body">
                                <div class="tab-content" id="v-pills-tabContent">
                                    <div class="tab-pane fade show active" id="v-pills-shipping" role="tabpanel" aria-labelledby="v-pills-shipping-tab">
                                        <div>
                                        <h2 class="card-title py-2" style="font-size: 20px; color: #0878f7; font-weight: 600; ">Student Login</h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row pt-1">
                    <div class="col-xl-8 col-sm-7 mx-auto pb-5">
                        <div class="card">
                            <div class="card-body">
                                <div class="tab-content" id="v-pills-tabContent">
                                    <div class="tab-pane fade show active" id="v-pills-shipping" role="tabpanel" aria-labelledby="v-pills-shipping-tab">
                                        <div>
                                            <form method="POST" action="{{ route('student.login') }}" enctype="multipart/form-data">
                                                @csrf
                                                <!-- Email -->
                                                <div class="form-group row mb-4">
                                                    <label for="email-input" class="col-md-2 col-form-label">Student ID</label>
                                                    <div class="col-md-10">
                                                        <input type="text" id="email-input" name="student_id" class="form-control" placeholder="Enter Student ID" value="{{ old('student_id') }}" required />
                                                        @error('student_id')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Password -->
                                                <div class="form-group row mb-4">
                                                    <label for="password-input" class="col-md-2 col-form-label">Password</label>
                                                    <div class="col-md-10">
                                                        <input type="password" id="password-input" name="password" class="form-control" placeholder="Enter Password" required />
                                                        @error('password')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Submit Button -->
                                                <div class="form-group row">
                                                    <div class="col-md-10 offset-md-2 ">
                                                        <button type="submit" class="btn btn-primary">Login</button>
                                                    </div>
                                                </div>
                                            </form>

                                        </div>
                                    </div>
                                </div> <!-- tab-content -->
                            </div> 
                        </div> 
                    </div> 
                </div> 
            </div> 
        </div> 
    </div> 


@endsection
