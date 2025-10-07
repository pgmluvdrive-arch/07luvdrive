<html lang="{{ app()->getLocale() }}">
   <head>
        <title>Admin Luv Drive Car Rent - @yield('title')</title>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, user-scalable=no">
        <meta name="facebook-domain-verification" content="zhotokr1mu6fl7ubb3fy0ccbixborq" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta property="og:title" content="LuvDrive Car Rent - @yield('title')"/>
        <meta property="og:url" content="{{url()->current()}}"/>
        <meta property="og:image" content="{{ url('public/assets/images/favicon-luvdrive.png') }}"/>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- Favicon -->
        <link rel="icon" type="image/png" sizes="32x32" href="{{ url('public/assets/images/favicon-luvdrive1.jpg') }}">
        <!--Bootstrap css-->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css" integrity="sha384-zCbKRCUGaJDkqS1kPbPd7TveP5iyJE0EjAuZQTgFLD2ylzuqKfdKlfG/eSrtxUkn" crossorigin="anonymous">
        <!--jQuery UI-->
        <link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="{{ url('public/assets/plugins/fontawesome-free/css/all.min.css')}}">
        <!-- Date picker -->
        <link rel="stylesheet" href="{{ url('public/assets/plugins/calendar/css/duDatepicker-theme.css') }}">
        <link rel="stylesheet" href="{{ url('public/assets/plugins/calendar/css/duDatepicker.min.css') }}">
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
        <!-- Time picker -->
        <link rel="stylesheet" href="{{ url('public/assets/css/jquery.timepicker.css') }}">
        <!-- Time picker -->
        <link rel="stylesheet" href="{{url('public/assets/css/jquery.timepicker.css')}}">
        <!--Select2-->
        <link rel="stylesheet" href="{{url('public/assets/plugins/select2/css/select2.min.css')}}">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@x.x.x/dist/select2-bootstrap4.min.css">
        <!--Effect-->
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <!--Owl-Carousel css-->
        <link rel="stylesheet" href="{{url('public/assets/css/owl.carousel.min.css')}}">
        <link rel="stylesheet" href="{{url('public/assets/css/owl.theme.default.min.css')}}">
        <!--toggle-->
        <link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
        <!--Custom-->
        <link rel="stylesheet" href="{{url('public/assets/css/rs-spacing.css')}}">
        <link rel="stylesheet" href="{{url('public/assets/css/admin/custom.css?ver=2.7.0')}}">
        @if(isset($data['css'])&&$data['css'])
            @foreach($data['css'] as $item)
                <link rel="stylesheet" href="{{url('public/assets/css/admin/'.$item)}}">
            @endforeach
        @endif
   </head>
   <body>
        <input type="hidden" id="id_branch" name="id_branch" value="{{ isset($branch['id_branch'])?$branch['id_branch']:'' }}">
        @if(session()->has('admin_login'))
            @include('layouts.admin.menu')
        @endif

        @yield('content')

        <div class="clearfix"></div>

        <!-- Footer Area Start -->
        <footer id="footer">
            @include('layouts.admin.footer')
        </footer>
        
        <!--Jquery js-->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <!--jQuery UI-->
        <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
        <!--cookie-->
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
        <!--Bootstrap js-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
        <!--fontawesome-->
        <script src="https://kit.fontawesome.com/28b4782788.js" crossorigin="anonymous"></script>
        <!--Owl-Carousel js-->
        <script src="{{url('public/assets/js/owl.carousel.min.js')}}"></script>
        <!--Moment-->
        <script src="{{url('public/assets/plugins/moment/moment.min.js')}}"></script>
        <!--Select2-->
        <script src="{{url('public/assets/plugins/select2/js/select2.full.min.js')}}"></script>
        <!--Date Range Picker-->
        <script src="{{url('public/assets/plugins/calendar/js/duDatepicker.min.js')}}"></script>
        <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
        <!-- Time picker -->
        <script src="{{url('public/assets/js/jquery.timepicker.js')}}"></script>
        <!--Effect-->
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script> 
        <!--chained-->
        <script src="{{ url('public/assets/js/admin/jquery.chained.js?v=1.0.0') }}"></script>
        <!--toggle-->
        <script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>       
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <!--Custom-->
        <script src="{{ url('public/assets/js/admin/global-function.js?ver=1.5.4') }}"></script>   
        <script src="{{ url('public/assets/js/admin/main-custom.js?ver=1.4.9') }}"></script>      
        <script>
            var getUrl = window.location;
            var baseUrl = getUrl .protocol+"//"+getUrl.host+"/"+getUrl.pathname.split('/')[1];
            var csrf = $('meta[name="csrf-token"]').attr('content');
            var id_branch = $('#id_branch').val();
            var lang = document.documentElement.lang;
            
            if (!$("#modal-data").length) 
                $("body").append('<div id="modal-data"></div>');
        </script>

        @if(isset($data['js'])&&$data['js'])
            @foreach($data['js'] as $item)
                <script src="{{url('public/assets/js/admin/'.$item)}}"></script>
            @endforeach
        @endif
   </body>
</html>