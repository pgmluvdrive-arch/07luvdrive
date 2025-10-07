
      <div class="row text-center">
      <h3 class="col-12 mb-4 ">{{ __('home.title_why_book_a_rental_car_with_luvdrive') }} 
        @if(app()->getLocale()!='cn')
          <span class="color-main">Luvdrive?</span>
        @endif
      </h3>
      <div class="col-4 p-3" data-aos="fade-up">
        <img class="width-80 mb-3" src="{{url('public/assets/images/icon/icon-1.png')}}">
        <h4 class="text-orange">{{ __('home.title_good_price_free_membership') }}</h4>
        <h6>{{ __('home.detail_good_price_free_membership') }}</h6>
      </div>
      <div class="col-4 p-3" data-aos="fade-up">
        <img class="width-80 mb-3" src="{{url('public/assets/images/icon/icon-2.png')}}">
        <h4 class="text-orange">{{ __('home.title_no_credit_card_you_can_rent_a_car') }}</h4>
        <h6>{{ __('home.detail_no_credit_card_you_can_rent_a_car') }}</h6>
      </div>
      <div class="col-4 p-3" data-aos="fade-up">
        <img class="width-80 mb-3" src="{{url('public/assets/images/icon/icon-4.png')}}">
        <h4 class="text-orange">{{ __('home.title_clean_car_safe_from_covid_19') }}</h4>
        <h6>{{ __('home.detail_clean_car_safe_from_covid_19') }}</h6>
      </div>
      <div class="col-4 p-3" data-aos="fade-up">
        <img class="width-80 mb-3" src="{{url('public/assets/images/icon/icon-3.png')}}">
        <h4 class="text-orange">{{ __('home.title_ready_to_take_care_of_you_every_problem') }}</h4>
        <h6>{{ __('home.detail_ready_to_take_care_of_you_every_problem') }}</h6>
      </div>
      <div class="col-4 p-3" data-aos="fade-up">
        <img class="width-80 mb-3" src="{{url('public/assets/images/icon/icon-5.png')}}">
        <h4 class="text-orange">{{ __('home.title_collect_points_and_redeem_discounts') }}</h4>
        <h6>{{ __('home.detail_collect_points_and_redeem_discounts') }}</h6>
      </div>
      <div class="col-4 p-3" data-aos="fade-up">
        <img class="width-80 mb-3" src="{{url('public/assets/images/icon/icon-6.png')}}">
        <h4 class="text-orange">{{ __('home.title_return_the_car_refund_immediately') }}</h4>
        <h6>{{ __('home.detail_return_the_car_refund_immediately') }}</h6>
      </div>
      </div>
      <div class="row mt-lg-5 pt-lg-5" >
        <img class="col-12 col-lg-6 " src="{{url('public/assets/images/carbg2.png')}}" alt="รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, โปรโมชั่นรถเช่า, โปรโมชั่นรถเช่ารายเดือน, รถเช่ากรุงเทพรายเดือน, เช่ารถกรุงเทพขับเอง" data-aos="fade-right">
        <div class="col-12 col-lg-6" align="center" data-aos="fade-left">
          <h3 class="font-weight-bold"> {{ __('home.title_box_contact') }} <span class="text-orange"> {{ __('home.title_box_contact_2_channels') }}</span>{{ __('home.title_box_contact_for_contact') }}</h3>
          <h6 class="mb-3">{{ __('home.detail_box_contact') }}</h6>
          <div class="row justify-content-around">
            <div class="col-4">
              <a href="tel:091-545-3939">
                <div class="img-size-80 p-3 bg-color-gd rounded-circle home-contact"><i class="fa-solid fa-phone text-white fontsize40"></i></div>
                <label class="mt-3">{{ __('main.text_booking_call_center') }}</label>
                <h6>084-515-3939</h6>
              </a>
            </div>
            <div class="col-4">
              <a href="https://line.me/R/ti/p/@Luvdrive?from=page" target="_blank">
                <h4 class="img-size-80 bg-color-gd rounded-circle text-white font-weight-bold home-contact fontsize28 pt-1">LINE</h4>
                <label class="mt-2">{{ __('main.text_booking_line') }}</label>
                <h6>@Luvdrive</h6>
              </a>
            </div>
          </div>
        </div>
      </div>