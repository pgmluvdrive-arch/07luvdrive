@php
  $url = url()->full();
  $pos = strpos($url, app()->getLocale());
@endphp
@if((new \Jenssegers\Agent\Agent())->isDesktop())
<section class="col-12 bg-light-gray d-flex box-shadow-gray py-2 position-fixed z-5 top-0">
  <div class="container">
    <nav class="navbar mt-2">
      <div class="row align-items-center">
        <div class="col-lg-2 col-3 px-0">
          <a href="{{URL::to('/')}}">
            <img src="{{ url('public/assets/images/logo-luvdrive-new.png') }}" class="w-80 img-logo">
          </a>
        </div>
        <div class="col-lg-10 col-9">
          <div class="row no-gutters">
            <div class="col-lg-9 d-none d-lg-block fontsize-lg-14 fontsize-xl-16">
              <!--desktop-->
              <div id="menu_nav">
                <ul class="nav d-flex justify-content-around text-orange menu">
                  <li class="nav-item"><a href="{{ url('promotion/'.app()->getLocale()) }}" class="nav-link {{ (request()->segment(1) == 'promotion')?'active':'' }}">{{ __('main.text_promotion') }}</a></li>
                  <li class="nav-item"><a href="{{ url('about-us/'.app()->getLocale()) }}" class="nav-link {{ (request()->segment(1) == 'about-us')?'active':'' }}">{{ __('main.title_about_us') }}</a></li>
                  <li class="nav-item"><a href="{{url('long-term/'.app()->getLocale())}}" class="nav-link {{ (collect(request()->segments())->last() == 'long-term')?'active':'' }}">{{ __('main.title_weekly_monthly_rental') }}</a></li>
                  <li class="nav-item"><a href="{{ url('car-rental-document/'.app()->getLocale()) }}" class="nav-link {{ (request()->segment(1) == 'car-rental-document')?'active':'' }}">{{ __('main.title_car_rental_documents') }}</a></li>          
                  @if(app()->getLocale() == 'th')
                  <li class="nav-item"><a href="{{ url('luvdrive-guide/'.app()->getLocale()) }}" class="nav-link {{ (request()->segment(1) == 'luvdrive-guide')?'active':'' }}">{{ __('main.title_luvdrive_guide') }}</a></li>
                  @endif
                  <li class="nav-item"><a href="{{ url('contact-us/'.app()->getLocale()) }}" class="nav-link {{ (request()->segment(1) == 'contact-us')?'active':'' }}">{{ __('main.title_contact_us') }}</a></li>
                </ul>
              </div>
              <!--end desktop-->
            </div>

            <div class="col-lg-3 col-12 d-flex align-items-end flex-column">
              <div class="row">
                <form class="form-inline my-2 my-lg-0">
                  <div class="row">
                    <div class="col-12 d-flex px-0">
                      @php
                      $flag = 'th';
                      if(app()->getLocale()=='en')
                        $flag = 'en';
                      else
                      if(app()->getLocale()=='cn')
                        $flag = 'cn';
                      @endphp
                      <ul class="nav mr-2">
                        <li class="nav-item dropdown">
                          <a class="nav-link dropdown-toggle text-orange" data-toggle="dropdown" href="#" role="button" aria-expanded="false"><img src="{{ url('public/assets/images/flag-'.$flag.'.png') }}" width="24px"></a>
                          <div class="dropdown-menu font-size-14">
                            <a class="dropdown-item" href="{{ substr_replace($url,'th',$pos,2) }}"><img src="{{ url('public/assets/images/flag-th.png') }}" width="24px" class="mr-2">Thai</a>
                            <a class="dropdown-item" href="{{ substr_replace($url,'en',$pos,2) }}"><img src="{{ url('public/assets/images/flag-en.png') }}" width="24px" class="mr-2">English(US)</a>
                            <a class="dropdown-item" href="{{ substr_replace($url,'cn',$pos,2) }}"><img src="{{ url('public/assets/images/flag-cn.png') }}" width="24px" class="mr-2">Chinese</a>
                          </div>
                        </li>
                      </ul>
                      <!--<a href="" data-toggle="tooltip" data-placement="bottom" title="ภาษาไทย"><img src="{{ url('public/assets/images/flag-th.png') }}" width="24px"></a>
                      <a href="" data-toggle="tooltip" data-placement="bottom" title="English(US)"><img src="{{ url('public/assets/images/flag-en.png') }}" width="24px" class="ml-2 mr-3"></a>-->
                    </div>
                  </div>
                </form>
                <ul class="nav nav-pills login {{ (session()->has('customer'))?'border-bottom-orange-2':'' }}">
                  @if(session()->has('customer'))
                  <input type="hidden" id="id_customer" value="{{ session('customer')->id_customer }}">
                  <li class="nav-item">
                    <div class="dropdown">
                      <div class="dropdown-toggle text-dark font-weight-500 text-right" type="button" id="dropdownMenuButton" data-toggle="dropdown">
                        <div class="text-truncate" style="max-width: 100px;">{{ session('customer')->name }} {{ session('customer')->lastname }}</div>
                      </div>
                      <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        <a class="dropdown-item" href="{{ url('profile/'.app()->getLocale()) }}">{{ __('main.text_profile') }}</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ url('sign-out/'.app()->getLocale()) }}">{{ __('main.text_logout') }}</a>
                      </div>
                    </div>
                  </li>
                  @else 
                  <li class="nav-item">
                    <a class="nav-link" href="{{url('register/'.app()->getLocale())}}">{{ __('main.text_register') }}</a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('sign-in/'.app()->getLocale())}}" class="nav-link bg-color-gd-hover border-0 text-white font-weight-500 btn">{{ __('main.text_login') }}</a>
                  </li>
                  @endif
                </ul>
              </div>
            </div>
          </div>
        </div>
        <!--tabel-->
        <div id="menu_nav_mb" class="col-12 d-lg-none border-top mt-3 px-0 ">
          {{ Request::segment(0) }}
          <ul class="nav d-flex justify-content-center text-orange menu pt-3">
            <li class="nav-item"><a href="{{ url('promotion/'.app()->getLocale()) }}" class="nav-link {{ (request()->segment(1) == 'promotion')?'active':'' }}">{{ __('main.text_promotion') }}</a></li>
            <li class="nav-item"><a href="{{ url('about-us/'.app()->getLocale()) }}" class="nav-link {{ (request()->segment(1) == 'about-us')?'active':'' }}">{{ __('main.title_about_us') }}</a></li>
            <li class="nav-item"><a href="{{ url('long-term/'.app()->getLocale()) }}" class="nav-link {{ (collect(request()->segments())->last() == 'long-term')?'active':'' }}">{{ __('main.title_weekly_monthly_rental') }}</a></li>
            <li class="nav-item"><a href="{{ url('car-rental-document/'.app()->getLocale()) }}" class="nav-link {{ (request()->segment(1) == 'car-rental-document')?'active':'' }}">{{ __('main.title_car_rental_documents') }}</a></li>
            <li class="nav-item"><a href="{{ url('luvdrive-guide/'.app()->getLocale()) }}" class="nav-link {{ (collect(request()->segments())->last() == 'luvdrive-guide')?'active':'' }}">{{ __('main.title_luvdrive_guide') }}</a></li>
            <li class="nav-item"><a href="{{ url('contact-us/'.app()->getLocale()) }}" class="nav-link {{ (request()->segment(1) == 'contact-us')?'active':'' }}">{{ __('main.title_contact_us') }}</a></li>
          </ul>
        </div>
        <!--end tabel-->    
      </div>
    </nav>
  </div>
</section>
<div class="col-12 py-5 mt-4 mt-lg-0 mt-sm-5"></div>
@else
 <section class="col-12 bg-light-gray d-flex box-shadow-gray position-fixed z-5 top-0">
    <nav class="container navbar px-0 pb-0">
      <div class="row no-gutters align-items-center">
        <div class="col">
          <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="38" height="35" viewBox="0 0 38 35" id="menu_open">
            <defs>
              <linearGradient id="linear-gradient" x1="0.053" y1="-0.478" x2="0.836" y2="1.842" gradientUnits="objectBoundingBox">
                <stop offset="0" stop-color="#f15a21"/>
                <stop offset="1" stop-color="#ff465f"/>
              </linearGradient>
              <filter id="Rectangle_39" x="0" y="0" width="38" height="22" filterUnits="userSpaceOnUse">
                <feOffset dy="3" input="SourceAlpha"/>
                <feGaussianBlur stdDeviation="3" result="blur"/>
                <feFlood flood-color="#ff0034" flood-opacity="0.161"/>
                <feComposite operator="in" in2="blur"/>
                <feComposite in="SourceGraphic"/>
              </filter>
              <filter id="Rectangle_40" x="0" y="6" width="38" height="23" filterUnits="userSpaceOnUse">
                <feOffset dy="3" input="SourceAlpha"/>
                <feGaussianBlur stdDeviation="3" result="blur-2"/>
                <feFlood flood-color="#ff0034" flood-opacity="0.161"/>
                <feComposite operator="in" in2="blur-2"/>
                <feComposite in="SourceGraphic"/>
              </filter>
              <filter id="Rectangle_41" x="0" y="13" width="38" height="22" filterUnits="userSpaceOnUse">
                <feOffset dy="3" input="SourceAlpha"/>
                <feGaussianBlur stdDeviation="3" result="blur-3"/>
                <feFlood flood-color="#ff0034" flood-opacity="0.161"/>
                <feComposite operator="in" in2="blur-3"/>
                <feComposite in="SourceGraphic"/>
              </filter>
            </defs>
            <g id="Group_150" data-name="Group 150" transform="translate(9 6.001)">
              <g transform="matrix(1, 0, 0, 1, -9, -6)" filter="url(#Rectangle_39)">
                <rect id="Rectangle_39-2" data-name="Rectangle 39" width="20" height="4" rx="2" transform="translate(9 6)" fill="url(#linear-gradient)"/>
              </g>
              <g transform="matrix(1, 0, 0, 1, -9, -6)" filter="url(#Rectangle_40)">
                <rect id="Rectangle_40-2" data-name="Rectangle 40" width="20" height="5" rx="2.5" transform="translate(9 12)" fill="url(#linear-gradient)"/>
              </g>
              <g transform="matrix(1, 0, 0, 1, -9, -6)" filter="url(#Rectangle_41)">
                <rect id="Rectangle_41-2" data-name="Rectangle 41" width="20" height="4" rx="2" transform="translate(9 19)" fill="url(#linear-gradient)"/>
              </g>
            </g>
          </svg>      
        </div>
        <div class="col-5 text-center">
          <a href="{{ url('/'.app()->getLocale()) }}">
            <img src="{{ url('public/assets/images/logo-luvdrive-new.png') }}" style="width:95%">
          </a>
        </div>
        <div class="col-5 text-right">
          <div class="col-12 pr-2">
            <a href="{{ substr_replace($url,'th',$pos,2) }}" data-toggle="tooltip" data-placement="bottom" title="Thai"><img src="{{ url('public/assets/images/flag-th.png') }}" width="20px"></a>
            <a href="{{ substr_replace($url,'en',$pos,2) }}" data-toggle="tooltip" data-placement="bottom" title="English(US)"><img src="{{ url('public/assets/images/flag-en.png') }}" width="20px" class="ml-2"></a>
            <a href="{{ substr_replace($url,'cn',$pos,2) }}" data-toggle="tooltip" data-placement="bottom" title="Chinese"><img src="{{ url('public/assets/images/flag-cn.png') }}" width="20px" class="ml-2"></a>
          </div>
          <ul class="nav nav-pills d-flex text-right login justify-content-end">
            @if(session()->has('customer'))
            <input type="hidden" id="id_customer" value="{{ session('customer')->id_customer }}">
            <li class="nav-item">
              <div class="dropdown">
                    <div class="dropdown-toggle text-orange font-weight-normal" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <div class="text-user-wrap w-50">{{ session('customer')->name }} {{ session('customer')->lastname }}</div>
                    </div>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="right:0; left:unset;">
                      <a class="dropdown-item" href="{{ url('profile/'.app()->getLocale()) }}">{{ __('main.text_profile') }}</a>
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item" href="{{ url('sign-out/'.app()->getLocale()) }}">{{ __('main.text_logout') }}</a>
                    </div>
                  </div>
            </li>
            @else
            <li class="row nav-item fontsize14">
              <a class="nav-link" href="{{url('register/'.app()->getLocale())}}">{{ __('main.text_register') }}</a> <span class="text-orange mt-1">|</span> <a class="nav-link" href="{{url('sign-in/'.app()->getLocale())}}">{{ __('main.text_login') }}</a>
            </li>
            @endif
          </ul>
        </div>
      </div>
    </nav>
  </section>
@include('layouts.menuLeftSide')
@endif
