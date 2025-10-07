<html lang="{{ app()->getLocale() }}">
   <head>
        <title>Luv Drive Car Rent - @yield('title')</title>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, user-scalable=no, maximum-scale=1">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="@yield('description')">
        <meta name="keyword" content="@yield('keyword')">
        <meta name="facebook-domain-verification" content="zhotokr1mu6fl7ubb3fy0ccbixborq" />
        <meta property="og:title" content="LuvDrive Car Rent - @yield('title')"/>
        <meta property="og:url" content="{{url()->current()}}"/>
        <meta property="og:image" content="{{ url('public/assets/images/favicon-luvdrive.png') }}"/>
        <meta property="og:description" content="@yield('description')"/>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- Favicon -->
        <link rel="icon" type="image/png" sizes="32x32" href="{{url('public/assets/images/favicon-luvdrive.png')}}">
        <!--Bootstrap css-->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css" integrity="sha384-zCbKRCUGaJDkqS1kPbPd7TveP5iyJE0EjAuZQTgFLD2ylzuqKfdKlfG/eSrtxUkn" crossorigin="anonymous">
        <!--jQuery UI-->
        <link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="{{ url('public/assets/plugins/fontawesome-free/css/all.min.css')}}">
        <!-- Date picker -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.css">
        <link rel="stylesheet" href="{{ url('public/assets/plugins/calendar/css/duDatepicker-theme.css') }}">
        <link rel="stylesheet" href="{{ url('public/assets/plugins/calendar/css/duDatepicker.min.css') }}">
        <!-- Time picker -->
        <link rel="stylesheet" href="{{ url('public/assets/css/jquery.timepicker.css') }}">
        <!--Select2-->
        <link rel="stylesheet" href="{{ url('public/assets/plugins/select2/css/select2.min.css') }}">
        <link rel="stylesheet" href="{{ url('public/assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
        <!--Effect-->
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <!--animate-->
        <link rel="stylesheet" href="{{url('public/assets/css/animate.min.css')}}">
        <!--Owl-Carousel css-->
        <link rel="stylesheet" href="{{ url('public/assets/css/owl.carousel.min.css') }}">
        <link rel="stylesheet" href="{{ url('public/assets/css/owl.theme.default.min.css') }}">
        <!--lightbox-->
        <link href="{{ url('public/assets/plugins/lightbox2-2.11.5/dist/css/lightbox.css') }}" rel="stylesheet" />
        @if((new \Jenssegers\Agent\Agent())->isDesktop())
        <!--Main css-->
        <link rel="stylesheet" href="{{ url('public/assets/css/style-main.css?ver=1.6.6') }}">
        <link rel="stylesheet" href="{{ url('public/assets/css/custom.css?ver=1.10.0') }}">
        @else
        <!--Main moblie6css-->
        <link rel="stylesheet" href="{{ url('public/assets/css/style-mb-main.css?ver=1.6.4') }}">
        <link rel="stylesheet" href="{{ url('public/assets/css/custom-mobile.css?ver=1.9.5') }}">
        @endif

        @if(isset($data['css'])&&$data['css'])
            @foreach($data['css'] as $item)
                <link rel="stylesheet" href="{{url('public/assets/css/'.$item)}}">
            @endforeach
        @endif

        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-Z2S5LLG68F"></script>
        <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-Z2S5LLG68F');
        </script>

        <script async src="https://www.googletagmanager.com/gtag/js?id=AW-952315356"></script>
        <script>
          window.dataLayer = window.dataLayer || [];
          function gtag(){dataLayer.push(arguments);}
          gtag('js', new Date());

          gtag('config', 'AW-952315356');
        </script>

        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-856S42W3QR">
        </script>
        <script>
          window.dataLayer = window.dataLayer || [];
          function gtag(){dataLayer.push(arguments);}
          gtag('js', new Date());

          gtag('config', 'G-856S42W3QR');
        </script>

        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-1ZNS5BMK33">
        </script>
        <script>
          window.dataLayer = window.dataLayer || [];
          function gtag(){dataLayer.push(arguments);}
          gtag('js', new Date());

          gtag('config', 'G-1ZNS5BMK33');
        </script>
    
        <!-- Hotjar Tracking Code for https://luvdrive.com/ -->
        <script>
            (function(h,o,t,j,a,r){
                h.hj=h.hj||function(){(h.hj.q=h.hj.q||[]).push(arguments)};
                h._hjSettings={hjid:2007758,hjsv:6};
                a=o.getElementsByTagName('head')[0];
                r=o.createElement('script');r.async=1;
                r.src=t+h._hjSettings.hjid+j+h._hjSettings.hjsv;
                a.appendChild(r);
            })(window,document,'https://static.hotjar.com/c/hotjar-','.js?sv=');
        </script>

        <!-- LINE Tag Base Code -->
        <!-- Do Not Modify -->
        <script>
            (function(g,d,o){
              g._ltq=g._ltq||[];g._lt=g._lt||function(){g._ltq.push(arguments)};
              var h=location.protocol==='https:'?'https://d.line-scdn.net':'http://d.line-cdn.net';
              var s=d.createElement('script');s.async=1;
              s.src=o||h+'/n/line_tag/public/release/v1/lt.js';
              var t=d.getElementsByTagName('script')[0];t.parentNode.insertBefore(s,t);
                })(window, document);
            _lt('init', {
              customerType: 'account',
              tagId: 'd03a4dd3-b383-4e2a-a902-01b1b6cf7d56'
            });
            _lt('send', 'pv', ['d03a4dd3-b383-4e2a-a902-01b1b6cf7d56']);
        </script>

        <!-- LINE Tag Base Code -->
        <!-- Do Not Modify -->
        <script>
        (function(g,d,o){
          g._ltq=g._ltq||[];g._lt=g._lt||function(){g._ltq.push(arguments)};
          var h=location.protocol==='https:'?'https://d.line-scdn.net':'http://d.line-cdn.net';
          var s=d.createElement('script');s.async=1;
          s.src=o||h+'/n/line_tag/public/release/v1/lt.js';
          var t=d.getElementsByTagName('script')[0];t.parentNode.insertBefore(s,t);
            })(window, document);
        _lt('init', {
          customerType: 'lap',
          tagId: '28220bdb-c99b-4888-b7a1-599dfeb8252d'
        });
        _lt('send', 'pv', ['28220bdb-c99b-4888-b7a1-599dfeb8252d']);
        </script>

        <noscript>
          <img height="1" width="1" style="display:none"
               src="https://tr.line.me/tag.gif?c_t=lap&t_id=28220bdb-c99b-4888-b7a1-599dfeb8252d&e=pv&noscript=1" />
        </noscript>
        <!-- End LINE Tag Base Code -->
        <noscript>
          <img height="1" width="1" style="display:none"
               src="https://tr.line.me/tag.gif?c_t=lap&t_id=d03a4dd3-b383-4e2a-a902-01b1b6cf7d56&e=pv&noscript=1" />
        </noscript>
        <!-- End LINE Tag Base Code -->
        <script>
            _lt('send', 'cv', {
              type: 'Conversion'
            },['d03a4dd3-b383-4e2a-a902-01b1b6cf7d56']);
        </script>
        <script>
            _lt('send', 'cv', {
              type: 'Conversion'
            },['28220bdb-c99b-4888-b7a1-599dfeb8252d']);
        </script>
        <script>
            _lt('send', 'cv', {
              type: 'CompleteReservation'
            },['28220bdb-c99b-4888-b7a1-599dfeb8252d']);
        </script>

        <!--TikTok-->
        <script>
            !function (w, d, t) {
              w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var i="https://analytics.tiktok.com/i18n/pixel/events.js";ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=i,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};var o=document.createElement("script");o.type="text/javascript",o.async=!0,o.src=i+"?sdkid="+e+"&lib="+t;var a=document.getElementsByTagName("script")[0];a.parentNode.insertBefore(o,a)};

              ttq.load('CHO7UKBC77U4TTM8T98G');
              ttq.page();
            }(window, document, 'ttq');
            </script>
   </head>
   <body id="transcroller-body">
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NTV3CPN"
        height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
        
        <!--loading-->
        <div class="load-wrap"></div>
        <!--end loading-->

        <!--header-->
        @include('layouts.menu')
        <!--end header-->
        <?php /*
        @if(strtotime(date('Y-m-d 23:59:59')) <= strtotime('2022-12-31 23:59:59'))
        <div class="snow"></div>
        @endif
        */?>
        <!-- Main Header Area End -->
        @yield('content')

        @if( (strtotime(date('Y-m-d 23:59:59')) >= strtotime('2023-11-06 00:00:00')) && (strtotime(date('Y-m-d 23:59:59')) <= strtotime('2023-11-12 23:59:59')) )
            <a href="{{ url('promotion/random/'.app()->getLocale().'/11-11-spin-game') }}" target="_blank"><img src="{{ url('public/assets/images/random/11-11-spin-game/icon-11-11.gif') }}" class="mascot-fix mascot-fix-icon position-fixed z-5"></a>
        @endif

        @if(isset(session('customer')->id_customer)&&session('customer')->id_customer)
            @if( (isset(session('customer')->birthday)&&(session('customer')->birthday== '1970-01-01')) || (isset(session('customer')->id_customer)&&(session('customer')->id_customer== '7428')) )
            @else
                @if((isset(session('customer')->birthday))&&((date('m') == date('m', strtotime(session('customer')->birthday)))))
                    <div class="modal-hbd"></div>
                @endif
            @endif
        @endif

        <!---@if((new \Jenssegers\Agent\Agent())->isDesktop())
        <img src="{{ url('public/assets/images/mascot.gif') }}" class="mascot-fix position-fixed z-5"></a>
        @endif--->

        <!-- top button -->
        <button id="scrollToTop" class="img-size-40 pt-1 border-0 bg-color-gd-hover text-white text-center rounded-circle position-fixed right-2 bottom-2 z-5 " onclick='window.scrollTo({top: 0, behavior: "smooth"});'><i class="fa-solid fa-angle-up nav-up"></i></button>

        <!-- Footer Area Start -->
        @include('layouts.footer')

        <!--Jquery js-->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <!--jQuery UI-->
        <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
        <!--cookie-->
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
        <!--Bootstrap js-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
        <!--fontawesome
        <script src="https://kit.fontawesome.com/28b4782788.js" crossorigin="anonymous"></script>-->
        <script src="{{ url('assets/plugins/fontawesome-free-6.7.2-web/js/all.min.js') }}"></script> 
        <!--Owl-Carousel js-->
        <script src="{{url('public/assets/js/owl.carousel.min.js')}}"></script>
        <!--Moment-->
        <script src="{{url('public/assets/plugins/moment/moment.min.js')}}"></script>
        <!--Select2-->
        <script src="{{url('public/assets/plugins/select2/js/select2.full.min.js')}}"></script>
        <!--Date Range Picker-->
        <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
        <script src="{{url('public/assets/plugins/calendar/js/duDatepicker.min.js')}}"></script>
        <!--Time picker-->
        <script src="{{url('public/assets/js/jquery.timepicker.js')}}"></script>
        <!--Effect-->
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <!--Omise-->
        <script type="text/javascript" src="https://cdn.omise.co/omise.js"></script>
        <!--lightbox-->
        <script src="{{ url('public/assets/plugins/lightbox2-2.11.5/dist/js/lightbox.js') }}"></script>
        <!--chained-->
        <script src="{{ url('public/assets/js/admin/jquery.chained.js?v=1.0.0') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

        <script>
            var getUrl = window.location;
            var baseUrl = getUrl .protocol+"//"+getUrl.host;
            var lang = document.documentElement.lang;
            
            if (!$("#modal-data").length) 
                $("body").append('<div id="modal-data"></div>');
        </script>

        <!--Main js-->
        @if((new \Jenssegers\Agent\Agent())->isDesktop())
        <script src="{{url('public/assets/js/main.js?ver=1.3.7')}}"></script>
        @else
        <script src="{{url('public/assets/js/main-mobile.js?ver=1.4.4')}}"></script>
        @endif

        @if(isset($data['js'])&&$data['js'])
            @foreach($data['js'] as $item)
                @if(request()->segment(2) == 'balloon-pop-game')
                    <script type="module" src="{{ url('public/assets/js/'.$item) }}"></script>
                @else
                    <script src="{{ url('public/assets/js/'.$item) }}"></script>
                @endif
            @endforeach
        @endif
   </body>
</html>