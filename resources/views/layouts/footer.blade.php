@if((new \Jenssegers\Agent\Agent())->isDesktop())
<footer class="bg-light-gray p-4 mt-5">
    <div class="container">
        <div class="row footer-wrap">
            <div class="col-12 col-lg-9">
                <div class="row">
                    <div class="col-lg-5">
                        <img class="mr-2 pb-1 mb-1" src="{{url('public/assets/images/logo-luvdrive-new.png')}}" style="width: 135px;"><span class="font-weight-bold">{{ __('main.text_head_office') }}</span>
                        <div class="break-footer-toppic pt-0 pb-2">
                            <div class="break-footer-box"></div>
                        </div>
                        <div class="mt-2">
                            <span class="font-weight-bold">{{ __('main.text_bliss_asset') }}</span><br>
                            {{ __('main.text_address_bliss_asset') }}<br>
                            <span class="font-weight-bold">{{ __('main.text_call') }}:</span> 084-515-3939<br>
                            <span class="font-weight-bold">{{ __('main.text_open') }}:</span> {{ (app()->getLocale()=='th')?'08.00 น. - 20.00 น.':'8:00 am - 8:00 pm' }}
                        </div>
                    </div>
                    <div class="col-7 col-md-8 col-lg-7">
                        <div class="font-weight-bold">{{ (app()->getLocale()=='cn')?'网站地图':'SITEMAP' }}</div>
                        <div class="break-footer-toppic py-2">
                            <div class="break-footer-box"></div>
                        </div>
                        <div class="row mt-2 no-gutters justify-content-between">
                            <div class="col-lg-5 col-6">
                                <a href="{{ url('promotion/'.app()->getLocale()) }}" class="{{ (request()->segment(1) == 'promotion')?'active':'' }}">{{ __('main.text_promotion') }}</a><br>
                                <a href="{{ url('long-term/'.app()->getLocale()) }}" class="{{ (collect(request()->segments())->last() == 'long-term')?'active':'' }}">{{ __('main.title_weekly_monthly_rental') }}</a><br>
                                <a href="{{ url('about-us/'.app()->getLocale()) }}" class="{{ (request()->segment(1) == 'about-us')?'active':'' }}">{{ __('main.title_about_us') }}</a><br>
                                <a href="{{ url('privacy-policy/'.app()->getLocale()) }}" class="{{ (request()->segment(1) == 'privacy-policy')?'active':'' }}">{{ __('main.title_privacy_policy') }}</a><br>
                                <a href="{{ url('join-us/'.app()->getLocale()) }}" class="{{ (request()->segment(1) == 'join-us')?'active':'' }}">{{ __('about.title_work_with_us') }}</a>
                            </div>
                            <div class="col-lg-7 col-6">
                                <a href="{{ url('luvdrive-guide/'.app()->getLocale()) }}" class="{{ (request()->segment(1) == 'luvdrive-guide')?'active':'' }}">{{ __('main.title_luvdrive_guide') }}</a><br>
                                <a href="{{ url('car-rental-document/'.app()->getLocale()) }}" class="{{ (request()->segment(1) == 'car-rental-document')?'active':'' }}">{{ __('main.title_car_rental_documents') }}</a><br>
                                <a href="{{ url('contact-us/'.app()->getLocale()) }}" class="{{ (request()->segment(1) == 'contact-us')?'active':'' }}">{{ __('main.title_contact_us') }}</a><br>
                                <a href="{{ url('condition-rent-car/'.app()->getLocale()) }}" class="{{ (request()->segment(1) == 'condition-rent-car')?'active':'' }}">{{ __('main.title_condition_rent_car') }}</a><br>
                                <a href="{{ url('partner-register/'.app()->getLocale()) }}" class="{{ (request()->segment(1) == 'partner-register')?'active':'' }}">{{ __('main.title_partner') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-5 col-md-4 col-lg-3 px-0" >
                <div class="font-weight-bold">{{ __('main.title_footer_contact') }}</div>
                <div class="break-footer-toppic py-2">
                    <div class="break-footer-box"></div>
                </div>
                <div class="mt-2">
                    <div class="mb-2">
                        <a href="https://www.facebook.com/luvdrive" target="_blank"><img class="w-10 mr-2" src="{{url('public/assets/images/icon/facebook-footer.png')}}" alt="">luvdrive</a>
                    </div>
                    <div class="mb-2">
                        <a href="mailto:mr.luvdrive@gmail.com?subject=feedback" target="_blank"><img class="w-10 mr-2" src="{{url('public/assets/images/icon/mail-footer.png')}}">mr.luvdrive@gmail.com</a>
                    </div>
                    <div class="mb-2">
                        <a href="https://www.instagram.com/luvdrivecarrent/" target="_blank"><img class="w-10 mr-2" src="{{url('public/assets/images/icon/ig-footer.png')}}">@luvdrivecarrent</a>
                    </div>
                    <div class="mb-2">
                        <!---<a href="https://line.me/R/ti/p/@Luvdrive?from=page" target="_blank"><img class="w-10 mr-2" src="{{url('public/assets/images/icon/line-footer.png')}}">@Luvdrive</a>-->
                        <a href="https://lin.ee/IScREC0" target="_blank"><img class="w-10 mr-2" src="{{url('public/assets/images/icon/line-footer.png')}}">@Luvdrive</a>
                    </div>
                    <div class="mb-2">
                        <a href="https://www.youtube.com/@luvdrive" target="_blank"><img class="w-10 mr-2" src="{{url('public/assets/images/icon/youtube-footer.png')}}">LuvDrive Guide</a>
                    </div>
                </div>
            </div>
            <div class="col-12 font-weight-bold text-orange"><i class="fa-solid fa-location-dot mr-1"></i>{{ __('main.text_our_branch') }}</div>
            <div class="col-12">{{ __('main.text_bangkok_car_rental') }} | {{ __('main.text_don_mueang_rental') }} | {{ __('main.text_suvarnabhumi_car_rental') }} | {{ __('main.text_samutprakan_rental') }} | {{ __('main.text_chiang_mai_car_rental') }} | {{ __('main.text_phuket_car_rental') }}</div>
        </div>
    </div>
</footer>
<div class="container">
    <div class="row no-gutters fontsize14 my-3">
        <div class="col-6">Copyright © 2020 | Luvdrive.com All Rights Reserved</div>
        <div class="col-6">
            <div class="row text-right">
                <div class="col">
                    <img src="{{ url('public/assets/images/wttc-x-sha.png') }}" class="w-25" alt="sha">
                    <div class="mt-1 fontsize11 pl-2">{{ (app()->getLocale()=='cn')?'徽记号码':'หมายเลขตราสัญลักษณ์' }} : D4635</div>
                    
                </div>
                {{---<div class="col-4">
                    <script id="dbd-init" src="https://www.trustmarkthai.com/callbackData/initialize.js?t=0b39-15-5-cbdab2b08a293893da67414816cf6d3313fa59a8a"></script>
                    <div id="Certificate-banners" class="float-left w-50 mr-2"></div>
                    <div id="ssl_logo">
                       <span id="ss_zcom_img_wrapper_115-57_image_en">
                       <a href="https://jp.globalsign.com/" target="_blank" rel="nofollow">
                        <img alt="CLICK TO VERIFY: This site uses a GlobalSign SSL Certificate to secure your personal information." border="0" id="ss_img" src="//seal.globalsign.com/SiteSeal/images/gs_noscript_115-55_en.gif"/>
                       </a>
                       </span>
                       <script type="text/javascript" src="//seal.globalsign.com/SiteSeal/zcom/zcom_image_115-57.js" defer="defer"></script>
                    </div>
                </div>---}}
            </div>
        </div>
    </div>
</div>
@else
<div class="col-12 pb-5 mt-lg-0 pt-lg-3"></div>
<section class="container-fluid bg-light-gray d-flex box-shadow-gray position-fixed z-5 bottom-0 pt-2 justify-content-between">
    <div class="text-center menu_footer col-auto">
        <a href="{{ url('profile/'.app()->getLocale()) }}">
            <i class="fa-solid fa-user text-orange fontsize28"></i>
        <div class="fontsize10 mt-1"><span class="{{ (request()->segment(1) == 'profile')?'border-bottom-orange-2':'' }}">{{ __('main.text_footer_menu_member') }}</span></div>
        </a>
    </div>
    <div class="text-center menu_footer col-auto">
        <a href="{{ url('promotion/'.app()->getLocale()) }}">
            <i class="fa-solid fa-tags text-orange fontsize28"></i>
            <div class="fontsize10 mt-1"><span class="{{ (request()->segment(1) == 'promotion')?'border-bottom-orange-2':'' }}">{{ __('main.text_promotion') }}</span></div>
        </a>
    </div>
    <div class="text-center menu_footer col-auto">
        <a href="{{ url('/'.app()->getLocale()) }}">
            <i class="fa-solid fa-car text-orange fontsize28"></i>
        <div class="fontsize10 mt-1"><span class="{{ (request()->segment(1) == '')?'border-bottom-orange-2':'' }}">{{ __('main.text_footer_menu_select_car') }}</span></div>
        </a>
    </div>
    <div class="text-center menu_footer col-auto">
        <a href="{{ url('long-term/'.app()->getLocale()) }}">
            <i class="fa-solid fa-calendar-days text-orange fontsize28"></i>
        <div class="fontsize10 mt-1"><span class="{{ (request()->segment(1) == 'long-term')?'border-bottom-orange-2':'' }}">{{ __('main.text_footer_menu_long_term') }}</span></div>
        </a>
    </div>
    <div class="text-center menu_footer col-auto">
        <a href="https://lin.ee/IScREC0" target="_blank">
            <i class="fa-brands fa-line text-orange fontsize28"></i>
            <div class="fontsize10 mt-1">{{ __('main.title_contact_us') }}</div>
        </a>
    </div>
</section>
@endif