@extends('frontend.master')

@section('title')
    Home - State University of Bangladesh
@endsection

@section('content')

    
    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-5">
        <div class="owl-carousel header-carousel position-relative">
            <!-- Slide 1 -->
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="{{asset('/')}}frontend/assets/img/carousel-1.jpeg" alt="State University of Bangladesh">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3 animated slideInDown">State University of Bangladesh</h5>
                                <h1 class="display-3 text-white animated slideInDown">Leading Education in Dhaka</h1>
                                <p class="fs-5 text-white mb-4 pb-2">
                                    Providing excellence in education since 2002. Enroll in top-quality programs in Engineering, Business, Pharmacy, Law, English & more.
                                </p>
                                <a href="{{route('about.us')}}" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">About Us</a>
                                <a href="{{route('student.register')}}" class="btn btn-light py-md-3 px-md-5 animated slideInRight">Apply Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="{{asset('/')}}frontend/assets/img/carousel-2.jpg" alt="Join State University of Bangladesh">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3 animated slideInDown">SUB – Student Portal</h5>
                                <h1 class="display-3 text-white animated slideInDown">Learn Online from Anywhere</h1>
                                <p class="fs-5 text-white mb-4 pb-2">
                                    Join our flexible online programs and advance your career with industry-ready skills and global certification.
                                </p>
                                <a href="{{route('about.us')}}" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">About Us</a>
                                <a href="{{route('student.register')}}" class="btn btn-light py-md-3 px-md-5 animated slideInRight">Apply Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Carousel End -->


    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                <!-- Experienced Faculty -->
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-user-graduate text-primary mb-4"></i>
                            <h5 class="mb-3">Experienced Faculty</h5>
                            <p>
                                At SUB, our professors hold advanced degrees from top institutions and bring both academic rigor and industry experience into every classroom.
                            </p>
                        </div>
                    </div>
                </div>
                <!-- Modern Labs & Facilities -->
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-flask text-primary mb-4"></i>
                            <h5 class="mb-3">Modern Labs & Facilities</h5>
                            <p>
                                State-of-the-art science and engineering labs, computer centers, and multimedia classrooms equip students with hands-on learning opportunities.
                            </p>
                        </div>
                    </div>
                </div>
                <!-- Online & Blended Learning -->
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-globe text-primary mb-4"></i>
                            <h5 class="mb-3">Online & Blended Learning</h5>
                            <p>
                                Flexible online course offerings and hybrid classes allow you to learn from anywhere, supported by virtual labs and digital resources.
                            </p>
                        </div>
                    </div>
                </div>
                <!-- Comprehensive Library -->
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-book-open text-primary mb-4"></i>
                            <h5 class="mb-3">Comprehensive Library</h5>
                            <p>
                                Our central library houses thousands of print volumes, subscriptions to international journals, and a vast e-library collection for research and study.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Service End -->


    <!-- About Start -->
    <div id="about" class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="img-fluid position-absolute w-100 h-100" src="{{asset('/')}}frontend/assets/img/about.jpg" alt="" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <h6 class="section-title bg-white text-start text-primary pe-3">About Us</h6>
                    <h1 class="mb-4">Welcome to State University of Bangladesh</h1>
                    <p class="mb-4">
                        State University of Bangladesh (SUB) is a renowned private university located in Dhaka, Bangladesh. Established in 2002, SUB is committed to providing quality higher education to prepare students for leadership roles in the global community. The university offers a wide range of undergraduate and postgraduate programs in disciplines including Business, Engineering, Pharmacy, Public Health, English, Journalism, and more.
                    </p>
                    <p class="mb-4">
                        With a strong emphasis on innovation, research, and practical learning, SUB fosters an environment that encourages creativity and critical thinking. The university is equipped with modern laboratories, digital classrooms, and a vibrant campus life that supports extracurricular and cultural development. Our dedicated faculty members bring both academic expertise and real-world experience to the classroom.
                    </p>
                    <div class="row gy-2 gx-4 mb-4">
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Experienced Faculty</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Modern Campus Facilities</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>International Collaborations</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Career-Oriented Programs</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Research Opportunities</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Interactive Learning</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Categories Start -->
    <div class="container-xxl py-5 category">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Categories</h6>
                <h1 class="mb-5">Course Categories at SUB</h1>
            </div>
            <div class="row g-3">
                <div class="col-lg-7 col-md-6">
                    <div class="row g-3">
                        <!-- Computer Science & Engineering -->
                        <div class="col-lg-12 col-md-12 wow zoomIn" data-wow-delay="0.1s">
                            <a class="position-relative d-block overflow-hidden" href="#">
                                <img class="img-fluid" src="{{ asset('/') }}frontend/assets/img/cse.jpg" alt="CSE">
                                <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                                    <h5 class="m-0">CSE</h5>
                                </div>
                            </a>
                        </div>
                        <!-- Business Administration -->
                        <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="0.3s">
                            <a class="position-relative d-block overflow-hidden" href="#">
                                <img class="img-fluid" src="{{ asset('/') }}frontend/assets/img/bba.jpg" alt="BBA">
                                <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                                    <h5 class="m-0">BBA</h5>
                                </div>
                            </a>
                        </div>
                        <!-- Pharmacy -->
                        <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="0.5s">
                            <a class="position-relative d-block overflow-hidden" href="#">
                                <img class="img-fluid" src="{{ asset('/') }}frontend/assets/img/phermacy.jpg" alt="Pharmacy">
                                <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                                    <h5 class="m-0">Pharmacy</h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- English & Humanities -->
                <div class="col-lg-5 col-md-6 wow zoomIn" data-wow-delay="0.7s" style="min-height: 350px;">
                    <a class="position-relative d-block h-100 overflow-hidden" href="#">
                        <img class="img-fluid position-absolute w-100 h-100" src="{{ asset('/') }}frontend/assets/img/english.jpg" alt="English & Humanities" style="object-fit: cover;">
                        <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                            <h5 class="m-0">English & Humanities</h5>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Start -->


    <!-- Courses Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Courses</h6>
                <h1 class="mb-5">Programs Offered at State University of Bangladesh</h1>
            </div>
            <div class="row g-4 justify-content-center">
                {{-- BSc in Computer Science and Engineering --}}
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="course-item bg-light">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid" src="{{asset('/')}}frontend/assets/img/cse.jpg" alt="CSE">
                            <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                                <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 0 0 30px;">Read More</a>
                                <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3" style="border-radius: 0 30px 30px 0;">Apply Now</a>
                            </div>
                        </div>
                        <div class="text-center p-4 pb-0">
                            <h5 class="mb-4">B.Sc. in Computer Science & Engineering (CSE)</h5>
                        </div>
                        <div class="d-flex border-top">
                            <small class="flex-fill text-center py-2"><i class="fa fa-clock text-primary me-2"></i>4 Years</small>
                            <small class="flex-fill text-center py-2"><i class="fa fa-user text-primary me-2"></i>150+ Students</small>
                        </div>
                    </div>
                </div>

                {{-- BBA Program --}}
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="course-item bg-light">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid" src="{{asset('/')}}frontend/assets/img/bba.jpg" alt="BBA">
                            <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                                <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 0 0 30px;">Read More</a>
                                <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3" style="border-radius: 0 30px 30px 0;">Apply Now</a>
                            </div>
                        </div>
                        <div class="text-center p-4 pb-0">
                            <h5 class="mb-4">MSC in Data Science and Machine learning</h5>
                        </div>
                        <div class="d-flex border-top">
                            <small class="flex-fill text-center py-2"><i class="fa fa-clock text-primary me-2"></i>4 Years</small>
                            <small class="flex-fill text-center py-2"><i class="fa fa-user text-primary me-2"></i>200+ Students</small>
                        </div>
                    </div>
                </div>

                {{-- B.Pharm Program --}}
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="course-item bg-light">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid" src="{{asset('/')}}frontend/assets/img/phermacy.jpg" alt="Pharmacy">
                            <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                                <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 0 0 30px;">Read More</a>
                                <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3" style="border-radius: 0 30px 30px 0;">Apply Now</a>
                            </div>
                        </div>
                        <div class="text-center p-4 pb-0">
                            <h5 class="mb-4">Bachelor of Pharmacy (B.Pharm)</h5>
                        </div>
                        <div class="d-flex border-top">
                            <small class="flex-fill text-center py-2"><i class="fa fa-clock text-primary me-2"></i>4 Years</small>
                            <small class="flex-fill text-center py-2"><i class="fa fa-user text-primary me-2"></i>100+ Students</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Courses End -->


    <!-- Team Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Teachers</h6>
                <h1 class="mb-5">Our Teachers</h1>
            </div>
            <div class="row g-4">
                @foreach ($teachers as $teacher)
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="team-item bg-light">
                            <div class="overflow-hidden">
                                <img class="img-fluid" src="{{asset($teacher->image)}}" alt="">
                            </div>
                            <div class="text-center p-4">
                                <h5 class="mb-0">{{$teacher->name}}</h5>
                                <small>{{$teacher->designation}}</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Team End -->


    <!-- Testimonial Start -->
    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="text-center">
                <h6 class="section-title bg-white text-center text-primary px-3">Testimonial</h6>
                <h1 class="mb-5">Our Students Say!</h1>
            </div>
            <div class="owl-carousel testimonial-carousel position-relative">
                <!-- Testimonial 1 -->
                <div class="testimonial-item text-center">
                    <img
                        class="border rounded-circle p-2 mx-auto mb-3"
                        src="{{ asset('/') }}frontend/assets/img/testimonial-1.jpg"
                        style="width: 80px; height: 80px;"
                        alt="Ayesha Rahman"
                    >
                    <h5 class="mb-0">Ayesha Rahman</h5>
                    <p>Computer Science, Class of 2024</p>
                    <div class="testimonial-text bg-light text-center p-4">
                        <p class="mb-0">
                            “SUB’s CSE department provided me with hands-on projects and mentorship that prepared me for a job at a top software firm. The faculty’s guidance and the state-of-the-art labs truly made a difference in my learning journey.”
                        </p>
                    </div>
                </div>
                <!-- Testimonial 2 -->
                <div class="testimonial-item text-center">
                    <img
                        class="border rounded-circle p-2 mx-auto mb-3"
                        src="{{ asset('/') }}frontend/assets/img/testimonial-2.jpg"
                        style="width: 80px; height: 80px;"
                        alt="Imran Hossain"
                    >
                    <h5 class="mb-0">Imran Hossain</h5>
                    <p>BBA, Class of 2023</p>
                    <div class="testimonial-text bg-light text-center p-4">
                        <p class="mb-0">
                            “The business curriculum at SUB was very practical, with case studies and internships built-in. I’ve gained real-world experience and strong networking opportunities that helped me secure a marketing analyst role immediately after graduation.”
                        </p>
                    </div>
                </div>
                <!-- Testimonial 3 -->
                <div class="testimonial-item text-center">
                    <img
                        class="border rounded-circle p-2 mx-auto mb-3"
                        src="{{ asset('/') }}frontend/assets/img/testimonial-3.jpg"
                        style="width: 80px; height: 80px;"
                        alt="Farhana Sultana"
                    >
                    <h5 class="mb-0">Farhana Sultana</h5>
                    <p>B.Pharm, Class of 2025</p>
                    <div class="testimonial-text bg-light text-center p-4">
                        <p class="mb-0">
                            “SUB’s pharmacy program offers excellent lab facilities and research opportunities. My professors encouraged me to present at conferences, and the collaborative environment boosted my confidence to pursue further studies abroad.”
                        </p>
                    </div>
                </div>
                <!-- Testimonial 4 -->
                <div class="testimonial-item text-center">
                    <img
                        class="border rounded-circle p-2 mx-auto mb-3"
                        src="{{ asset('/') }}frontend/assets/img/testimonial-4.jpg"
                        style="width: 80px; height: 80px;"
                        alt="Mohammad Karim"
                    >
                    <h5 class="mb-0">Mohammad Karim</h5>
                    <p>MBA (Part-time), Class of 2024</p>
                    <div class="testimonial-text bg-light text-center p-4">
                        <p class="mb-0">
                            “As a working professional, SUB’s part-time MBA allowed me to balance work and study. The evening classes and experienced faculty made it possible to apply new marketing strategies directly in my job. Highly recommend SUB’s program!”
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Testimonial End -->

@endsection

