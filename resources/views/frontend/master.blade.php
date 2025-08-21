<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>
    <meta charset="utf-8">
    
    <title>@yield('title')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    @include('frontend.include.style')
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
    <a href="{{ route('frontend.home') }}" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
        <img src="{{ asset('frontend/assets/img/s_u_o_b.png') }}" alt="Logo" style="height: 40px;">
    </a>
    <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto p-4 p-lg-0">
            <a href="{{ route('frontend.home') }}" class="nav-item nav-link active">Home</a>
            <a href="#about" class="nav-item nav-link">About</a>
            <a href="{{route('contact.us')}}" class="nav-item nav-link">Contact</a>

            @auth
                @if(auth()->user()->type == 3)
                    <a href="{{ route('student.dashboard') }}" class="nav-item nav-link">Dashboard</a>
                    <form method="GET" action="{{ route('student.logout') }}">
                        @csrf
                        <button type="submit" class="nav-item nav-link btn btn-link text-start" style="color: #000;">Logout</button>
                    </form>
                @endif
            @else
                <a href="{{ route('student.signin') }}" class="nav-item nav-link">Login</a>
                {{-- <a href="{{ route('student.register') }}" class="nav-item nav-link">Register</a> --}}
            @endauth
        </div>

        @auth
            @if(auth()->user()->type == 3)
                <a href="{{ route('student.dashboard') }}" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">
                    Dashboard <i class="fa fa-user ms-3"></i>
                </a>
            @endif
        @else
            <a href="{{ route('student.register') }}" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">
                Join Now <i class="fa fa-arrow-right ms-3"></i>
            </a>
        @endauth
    </div>
</nav>

    <!-- Navbar End -->

    @yield('content')
        

    <!-- Footer Start -->
    <div id="contact" class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-4 col-md-4">
                    <h4 class="text-white mb-3">Quick Link</h4>
                    <a class="btn btn-link" href="{{route('about.us')}}">About Us</a>
                    <a class="btn btn-link" href="{{route('contact.us')}}">Contact Us</a>
                </div>
                <div class="col-lg-4 col-md-4">
                    <h4 class="text-white mb-3">Contact</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>696 Kendua, Kanchan, Rupganj, Narayanganj, Dhaka-1461, Bangladesh</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+8801766663558</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>info@sub.edu.bd</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href="https://www.instagram.com/sub.ac.bd/"><i class="fab fa-instagram"></i>
</a>
                        <a class="btn btn-outline-light btn-social" href="https://web.facebook.com/subedubd?_rdc=1&_rdr#"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" href="https://www.youtube.com/@sub_edu_bd"><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-light btn-social" href="https://www.linkedin.com/checkpoint/challenge/AgHb3fwXOd2jswAAAZdYL8rXNWc1BD-InMgmiQAMHjAFIApdR2pQTtUDejzsiKi3SsTxOXI9AVyWN56Swh4m_UIPgurJ6Q?ut=3j_cuAiIz5XrM1"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <h4 class="text-white mb-3">Gallery</h4>
                    <div class="row g-2 pt-2">
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="{{asset('/')}}frontend/assets/img/gallary-1.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="{{asset('/')}}frontend/assets/img/gallary-2.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="{{asset('/')}}frontend/assets/img/gallary-3.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="{{asset('/')}}frontend/assets/img/gallary-4.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="{{asset('/')}}frontend/assets/img/gallary-5.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="{{asset('/')}}frontend/assets/img/gallary-6.jpeg" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="border-bottom" href="#">State University of Bangladesh</a>, All Right Reserved.

                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <div class="footer-menu">
                            <a href="{{route('frontend.home')}}">Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    @include('frontend.include.script')
</body>
</html>