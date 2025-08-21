
<!doctype html>
<html lang="en">
<head>
        
        <meta charset="utf-8" />
        @yield('title')
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
        <meta content="Themesbrand" name="author" />
        @include('admin.include.style')

    </head>

    <body data-sidebar="dark">

        <!-- Begin page -->
        <div id="layout-wrapper">

            
            <header id="page-topbar">
                <div class="navbar-header">
                    <div class="d-flex">
                        <!-- LOGO -->
                        <div class="navbar-brand-box">
                            <a href="{{route('dashboard')}}" class="logo logo-dark">
                                <span class="logo-sm">
                                    <img src="{{asset('/')}}backend/assets/images/logo.svg" alt="" height="22">
                                </span>
                            </a>

                            <a href="{{route('dashboard')}}" class="logo logo-light">
                                <span class="logo-lg">
                                    <img src="{{asset('/')}}backend/assets/images/state_university_of_bangladesh.jpg" alt="" height="50" width="100%">
                                </span>
                            </a>
                        </div>

                        <button type="button" class="btn btn-sm px-3 font-size-16 header-item waves-effect" id="vertical-menu-btn">
                            <i class="fa fa-fw fa-bars"></i>
                        </button>

                        <!-- App Search-->
                        <form class="app-search d-none d-lg-block">
                            <div class="position-relative">
                                <input type="text" id="studentSearch" class="form-control" placeholder="Search student name...">
                                <span class="bx bx-search-alt"></span>
                            </div>
                        </form>
                    </div>

                    <div class="d-flex">
                        <div class="dropdown d-inline-block d-lg-none ms-2">
                            <button type="button" class="btn header-item noti-icon waves-effect" id="page-header-search-dropdown"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="mdi mdi-magnify"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                                aria-labelledby="page-header-search-dropdown">
        
                                <form class="p-3">
                                    <div class="form-group m-0">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Search ..." aria-label="Recipient's username">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary" type="submit"><i class="mdi mdi-magnify"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        </div>


                        <div class="dropdown d-none d-lg-inline-block ms-1">
                            <button type="button" class="btn header-item noti-icon waves-effect" data-bs-toggle="fullscreen">
                                <i class="bx bx-fullscreen"></i>
                            </button>
                        </div>


                        <div class="dropdown d-inline-block">
                            <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img class="rounded-circle header-profile-user" 
                            src="{{ Auth::user()->image ? asset(Auth::user()->image) : asset('/backend/assets/images/dummy-user.png') }}" 
                            alt="Header Avatar">                       
                                <span class="d-none d-xl-inline-block ms-1" key="t-henry">{{Auth::user()->name}}</span>
                                <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <!-- item-->
                                <a class="dropdown-item" href="{{route('my.profile')}}"><i class="bx bx-user font-size-16 align-middle me-1"></i> <span key="t-profile">Profile</span></a>
           
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger" style="background: none; border: none; width: 100%; text-align: left; padding: 0.25rem 1rem;">
                                        <i class="bx bx-power-off font-size-16 align-middle me-1"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>                              
                            </div>
                        </div>

                    </div>
                </div>
            </header>
            <div class="main-content">
                @yield('content')
            </div>

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <script>document.write(new Date().getFullYear())</script> © State University of Bangladesh..
                        </div>
                        <div class="col-sm-6">
                            <div class="text-sm-end d-none d-sm-block">
                                Design & Develop by Dipto and Tamim
                            </div>
                        </div>
                    </div>
                </div>
            </footer>

            <div class="vertical-menu">

                <div data-simplebar class="h-100">

                    <!--- Sidemenu -->
                    <div id="sidebar-menu">
                        <ul class="metismenu list-unstyled" id="side-menu">
                            <li class="menu-title" key="t-menu">Menu</li>

                            <li>
                                <a href="{{ route('dashboard') }}" class="waves-effect">
                                    <i class="bx bx-home-circle"></i>
                                    <span key="t-dashboards">Dashboards</span>
                                </a>
                            </li>

                            @php
                                $userType = Auth::user()->type;
                            @endphp

                            @if($userType == 1)

                                {{-- Assign a Course --}}
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                                        <i class="bx bx-book"></i>
                                        <span>Manage Course</span>
                                    </a>
                                    <ul class="sub-menu" aria-expanded="false">
                                        <li><a href="{{ route('courses.index') }}"> Course List</a></li>
                                        <li><a href="{{ route('courses.create') }}"> Course Add</a></li>
                                    </ul>
                                </li>

                               
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                                        <i class="bx bx-book"></i>
                                        <span>Offered Course</span>
                                    </a>
                                    <ul class="sub-menu" aria-expanded="false">
                                        <li><a href="{{ route('offered-courses.index') }}"> Offer Course List</a></li>
                                        <li><a href="{{ route('offered-courses.create') }}"> Offer Course Add</a></li>
                                    </ul>
                                </li>

                                
                                {{-- Manage Enrollment --}}
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                                        <i class="bx bx-bell"></i>
                                        <span>Manage Enrollment</span>
                                    </a>
                                    <ul class="sub-menu" aria-expanded="false">
                                        <li><a href="{{ route('enrollments.index') }}">Enrollment List</a></li>
                                        <li><a href="{{ route('enrollments.create') }}">Enrollment Add</a></li>
                                    </ul>
                                </li>

                                {{-- Manage Payments --}}
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                                        <i class="bx bx-credit-card"></i>
                                        <span>Fee Setups</span>
                                    </a>
                                    <ul class="sub-menu" aria-expanded="false">
                                        <li><a href="{{ route('fee-setups.index') }}">Fee Setup List</a></li>
                                        <li><a href="{{ route('fee-setups.create') }}">Fee Setup Add</a></li>
                                    </ul>
                                </li>

                                {{-- Manage Payments --}}
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                                        <i class="bx bx-credit-card"></i>
                                        <span>Payment Info</span>
                                    </a>
                                    <ul class="sub-menu" aria-expanded="false">
                                        <li><a href="{{ route('payment-infos.index') }}">Payment Info List</a></li>
                                        <li><a href="{{ route('payment-infos.create') }}">Payment Info Add</a></li>
                                    </ul>
                                </li>

                                {{-- Manage Results --}}
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                                        <i class="bx bx-bar-chart-alt-2"></i>
                                        <span>Manage Results</span>
                                    </a>
                                    <ul class="sub-menu" aria-expanded="false">
                                        <li><a href="{{ route('results.index') }}">Result List</a></li>
                                        <li><a href="{{ route('results.create') }}">Result Add</a></li>
                                    </ul>
                                </li>

                                {{-- Teachers --}}
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                                        <i class="bx bx-group"></i>
                                        <span>Teachers</span>
                                    </a>
                                    <ul class="sub-menu" aria-expanded="false">
                                        <li><a href="{{ route('teachers.index') }}">Teacher List</a></li>
                                        <li><a href="{{ route('teachers.create') }}">Teacher Add</a></li>
                                    </ul>
                                </li>

                                {{-- Manage Students --}}
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                                        <i class="bx bx-user"></i>
                                        <span>Manage Students</span>
                                    </a>
                                    <ul class="sub-menu" aria-expanded="false">
                                        <li><a href="{{ route('students.index') }}">Student List</a></li>
                                        <li><a href="{{ route('students.create') }}">Student Add</a></li>
                                    </ul>
                                </li>


                                {{-- User Contacts --}}
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                                        <i class="bx bx-group"></i>
                                        <span>User Contacts</span>
                                    </a>
                                    <ul class="sub-menu" aria-expanded="false">
                                        <li><a href="{{ route('contacts.allContact') }}">Contact List</a></li>
                                    </ul>
                                </li>

                            {{-- Type 2 = Limited User --}}
                            @elseif($userType == 2)
                                {{-- Manage Course --}}
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                                        <i class="bx bx-book"></i>
                                        <span>Manage Course</span>
                                    </a>
                                    <ul class="sub-menu" aria-expanded="false">
                                        <li><a href="{{ route('course-list.index') }}">Course List</a></li>
                                        <li><a href="{{ route('course-list.create') }}">Course Create</a></li>
                                    </ul>
                                </li>

                                {{-- Manage Students --}}
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                                        <i class="bx bx-user"></i>
                                        <span>Manage Students</span>
                                    </a>
                                    <ul class="sub-menu" aria-expanded="false">
                                        <li><a href="{{ route('students.index') }}">Student List</a></li>
                                        <li><a href="{{ route('students.create') }}">Student Add</a></li>
                                    </ul>
                                </li>

                            {{-- Type 4 = Only Manage Admin --}}
                            @elseif($userType == 4)
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                                        <i class="bx bx-book"></i>
                                        <span>Manage Admin</span>
                                    </a>
                                    <ul class="sub-menu" aria-expanded="false">
                                        <li><a href="{{ route('admins.index') }}">Admin List</a></li>
                                        <li><a href="{{ route('admins.create') }}">Admin Create</a></li>
                                    </ul>
                                </li>
                            @endif
                        </ul>
                    </div>

                    <!-- Sidebar -->
                </div>
            </div>
        </div>

        
       
        <div class="right-bar">
            <div data-simplebar class="h-100">
                <div class="rightbar-title d-flex align-items-center px-3 py-4">
            
                    <h5 class="m-0 me-2">Settings</h5>

                    <a href="javascript:void(0);" class="right-bar-toggle ms-auto">
                        <i class="mdi mdi-close noti-icon"></i>
                    </a>
                </div>

                <!-- Settings -->
                <hr class="mt-0" />
                <h6 class="text-center mb-0">Choose Layouts</h6>

                <div class="p-4">
                    <div class="mb-2">
                        <img src="{{asset('/')}}backend/assets/images/layouts/layout-1.jpg" class="img-thumbnail" alt="layout images">
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input theme-choice" type="checkbox" id="light-mode-switch" checked>
                        <label class="form-check-label" for="light-mode-switch">Light Mode</label>
                    </div>
    
                    <div class="mb-2">
                        <img src="{{asset('/')}}backend/assets/images/layouts/layout-2.jpg" class="img-thumbnail" alt="layout images">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input theme-choice" type="checkbox" id="dark-mode-switch">
                        <label class="form-check-label" for="dark-mode-switch">Dark Mode</label>
                    </div>
    
                    <div class="mb-2">
                        <img src="{{asset('/')}}backend/assets/images/layouts/layout-3.jpg" class="img-thumbnail" alt="layout images">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input theme-choice" type="checkbox" id="rtl-mode-switch">
                        <label class="form-check-label" for="rtl-mode-switch">RTL Mode</label>
                    </div>

                    <div class="mb-2">
                        <img src="{{asset('/')}}backend/assets/images/layouts/layout-4.jpg" class="img-thumbnail" alt="layout images">
                    </div>
                    <div class="form-check form-switch mb-5">
                        <input class="form-check-input theme-choice" type="checkbox" id="dark-rtl-mode-switch">
                        <label class="form-check-label" for="dark-rtl-mode-switch">Dark RTL Mode</label>
                    </div>

            
                </div>

            </div> <!-- end slimscroll-menu-->
        </div>
        <!-- /Right-bar -->

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        

        @include('admin.include.script')
        <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
        <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

        <script>
            $(function () {
                $('#studentSearch').autocomplete({
                    source: function (request, response) {
                        $.ajax({
                            url: "{{ route('students.search') }}",
                            data: {
                                term: request.term
                            },
                            success: function (data) {
                                response(data);
                            }
                        });
                    },
                    select: function (event, ui) {
                        // Redirect to student list with query
                        window.location.href = "{{ route('students.index') }}" + "?search=" + encodeURIComponent(ui.item.value);
                    },
                    minLength: 1
                });
            });
        </script>
    </body>
</html>