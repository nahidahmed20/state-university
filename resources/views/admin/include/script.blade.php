<!-- JAVASCRIPT -->
        <script src="{{asset('/')}}backend/assets/libs/jquery/jquery.min.js"></script>
        <script src="{{asset('/')}}backend/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="{{asset('/')}}backend/assets/libs/metismenu/metisMenu.min.js"></script>
        <script src="{{asset('/')}}backend/assets/libs/simplebar/simplebar.min.js"></script>
        <script src="{{asset('/')}}backend/assets/libs/node-waves/waves.min.js"></script>

        <!-- apexcharts -->
        <script src="{{asset('/')}}backend/assets/libs/apexcharts/apexcharts.min.js"></script>

        <!-- dashboard init -->
        <script src="{{asset('/')}}backend/assets/js/pages/dashboard.init.js"></script>

        <!-- App js -->
        <script src="{{asset('/')}}backend/assets/js/app.js"></script>

        <!-- Toastr JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        <style>
                /* Override toastr success message color */
                .toast-success {
                        background-color: #4CAF50 !important; /* Custom green */
                        color: #fff !important; /* Text color */
                        font-weight: bold;
                        border-radius: 8px;
                        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
                }
                </style>

        <script>
                @if(Session::has('success'))
                toastr.success("{{ Session::get('success') }}");
                @endif

                @if(Session::has('error'))
                toastr.error("{{ Session::get('error') }}");
                @endif

                @if(Session::has('info'))
                toastr.info("{{ Session::get('info') }}");
                @endif

                @if(Session::has('warning'))
                toastr.warning("{{ Session::get('warning') }}");
                @endif
        </script>

        @stack('script')