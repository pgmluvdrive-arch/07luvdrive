@if((new \Jenssegers\Agent\Agent())->isDesktop())
<div class="row mt-5">
  @if(isset($data['car_price'])&&$data['car_price'])
    @php
    $car_other_info = (isset($data['car_price']->car_other_info)&&$data['car_price']->car_other_info)?$data['car_price']->car_other_info:'';
    $car_feature = (isset($data['car_price']->booking_info->car_model_year_feature)&&$data['car_price']->booking_info->car_model_year_feature)?$data['car_price']->booking_info->car_model_year_feature:'';
    @endphp
  <div class="col-12 p-0">
    @php
    $message_booking = (app()->getLocale()=='th')?$data['car_price']->booking_info->message_th:$data['car_price']->booking_info->message_en;
    @endphp
    <h2 class="font-weight-500 break-border-bottom">{{ $data['car_price']->booking_info->car_title }} {{ $data['car_price']->booking_info->car_model_title }} <span class="fontsize14 text-red">{{ ($data['car_price']->booking_info->is_booking==0)?$message_booking:'' }}</span></h2>
  </div>
  <div class="col-12  col-lg-6 car-bg-cart text-center">
    <img src="{{ url('public/'.$data['car_price']->booking_info->car_model_year_image) }}" class="w-75" title="{{ $data['car_price']->booking_info->car_title }} {{ $data['car_price']->booking_info->car_model_title }}">
  </div>
  <div class="col-12  col-lg-6">
    <h4 class="mb-3">{{ __('booking.title_booking_car_detail') }}</h4>
    <div class="row fontsize14">
      <div class="col-4 mb-3">
        <img src="{{ url('public/assets/images/icon/year.png') }}" class="img-size-30"><span class="ml-2">{{ $data['car_price']->booking_info->car_generation }}</span>
      </div>
      <div class="col-4 mb-3">
        <img src="{{ url('public/assets/images/icon/car.png') }}" class="img-size-30"><span class="ml-2">{{ $data['car_price']->booking_info->car_model_type_th }}</span>
      </div>
      <div class="col-4 mb-3">
        <img src="{{ url('public/assets/images/icon/gear.png') }}" class="img-size-30"><span class="ml-2">Automatic</span>
      </div>
      @if(isset($car_other_info)&&$car_other_info)
      <div class="col-4 mb-3">
        <img src="{{ url('public/assets/images/icon/bag.png') }}" class="img-size-30"><span class="ml-2">{{ $car_other_info->car_bag }} ใบ</span>
      </div>
      @endif
      @if(isset($car_other_info)&&$car_other_info)
      <div class="col-4 mb-3">
        <img src="{{url('public/assets/images/icon/user.png')}}" class="img-size-30"><span class="ml-2">{{$car_other_info->car_user}} คน</span>
      </div>
      @endif

      @if(isset($car_feature)&&$car_feature)
        @foreach($car_feature as $val)
          @if($val=='Bluetooth')
          <div class="col-4 mb-3">
            <img src="{{url('public/assets/images/icon/bluetooth.png')}}" class="img-size-30"><span class="ml-2">{{$val}}</span>
          </div>
          @elseif($val=='AppleCarPlay')
          <div class="col-4 mb-3">
            <img src="{{url('public/assets/images/icon/apple-car-play.png')}}" class="img-size-30"><span class="ml-2">{{$val}}</span>
          </div>
          @elseif($val=='Android Auto')
          <div class="col-4 mb-3">
            <img src="{{url('public/assets/images/icon/android-auto.png')}}" class="img-size-30"><span class="ml-2">{{$val}}</span>
          </div>
          @elseif($val=='FM/AM Radio')
          <div class="col-4 mb-3">
            <img src="{{url('public/assets/images/icon/play.png')}}" class="img-size-30"><span class="ml-2">{{$val}}</span>
          </div>
          @elseif($val=='CD/MP3')
          <div class="col-4 mb-3">
            <img src="{{url('public/assets/images/icon/play.png')}}" class="img-size-30"><span class="ml-2">{{$val}}</span>
          </div>
          @elseif($val=='USB/AUX')
          <div class="col-4 mb-3">
            <img src="{{url('public/assets/images/icon/usb.png')}}" class="img-size-30"><span class="ml-2">{{$val}}</span>
          </div>
          @elseif(($val=='เบาะหนัง')||($val=='เบาะผ้า'))
          <div class="col-4 mb-3">
            <img src="{{url('public/assets/images/icon/seat.png')}}" class="img-size-30"><span class="ml-2">
              @if(app()->getLocale()=='cn')
                {{ ($val=='เบาะหนัง')?'真皮座椅':'布座椅' }}
              @else
                {{ $val}}
              @endif
            </span>
          </div>
          @endif
        @endforeach
      @endif
    </div>
  </div>
  <div class="col-12 box-shadow-gray rounded py-3 text-center">
    <div class="row">
      <div class="col-3">
        <img src="{{url('public/assets/images/icon/icon-2.png')}}" class="img-size-30 img-size-lg-45 mb-2">
        <h5 class="text-orange">{{ __('home.title_no_credit_card_you_can_rent_a_car') }}</h5>
      </div>
      <div class="col-3">
        <img src="{{url('public/assets/images/icon/icon-3.png')}}" class="img-size-30 img-size-lg-45 mb-2">
        <h5 class="text-orange">{{ __('home.title_ready_to_take_care_of_you_every_problem') }}</h5>
      </div>
      <div class="col-3">
        <img src="{{url('public/assets/images/icon/icon-5.png')}}" class="img-size-30 img-size-lg-45 mb-2">
        <h5 class="text-orange">{{ __('home.title_collect_points_and_redeem_discounts') }}</h5>
      </div>
      <div class="col-3">
        <img src="{{url('public/assets/images/icon/icon-6.png')}}" class="img-size-30 img-size-lg-45 mb-2">
        <h5 class="text-orange">{{ __('home.title_return_the_car_refund_immediately') }}</h5>
      </div>
    </div>
  </div>

  <div  class="col-12 mt-5 pt-4 px-0 border-top-orange">
    <div class="box-loading" style="top:25%"></div>
    <div class="show-box-popup"></div>
    @php
    $url_car_brand = str_replace(' ', '-', $data['car_price']->booking_info->car_title);
    $url_car_model = str_replace(' ', '-', $data['car_price']->booking_info->car_model_title);
    $url_car_model = str_replace('.', '-', $url_car_model);
    @endphp
    <form id="frm-booking" novalidate action="{{ url('thankyou/'.app()->getLocale().'/'.strtolower($url_car_brand).'/'.strtolower($url_car_model).'/'.$data['car_price']->booking_info->car_generation) }}" method="post">
      <div class="row">
        <div  class="col-lg-6 pr-2 d-none d-lg-block" >
          @include('booking/boxCustomer')
        </div>
        <div class="col-12 col-lg-6 pl-lg-2" >
          @include('booking/boxPriceCar')
        </div>
      </div>
    </form>
  </div>
  @else
  <div class="col-12 py-5 mt-3 border text-center box-shadow-main">
    <h3><span class="text-orange"><i class="fa-solid fa-magnifying-glass text-orange mr-2"></i>ไม่พบรถเช่า</span> ในวันที่ท่านค้นหา</h3>
    <img src="{{url('public/assets/images/login-car.png')}}" class="w-50" alt="">
  </div>
  @endif
</div>
@else
<div class="col-12 px-0 m-0 booking-bg"></div>
<div class="col-12 pt-4 text-center">
  <img src="{{ url('public/'.$data['car_price']->booking_info->car_model_year_image) }}" class="booking-img" title="{{ $data['car_price']->booking_info->car_title }} {{ $data['car_price']->booking_info->car_model_title }}">
</div>
<div class="col-12 bg-white box-shadow-gray booking-content">
  <div class="box-loading" style="top:25%"></div>
  <div class="show-box-popup"></div>
  @php
  $url_car_brand = str_replace(' ', '-', $data['car_price']->booking_info->car_title);
  $url_car_model = str_replace(' ', '-', $data['car_price']->booking_info->car_model_title);
  $url_car_model = str_replace('.', '-', $url_car_model);
  @endphp
  <form id="frm-booking" novalidate action="{{ url('thankyou/'.app()->getLocale().'/'.strtolower($url_car_brand).'/'.strtolower($url_car_model).'/'.$data['car_price']->booking_info->car_generation) }}" method="post">
    @if(isset($data['car_price'])&&$data['car_price'])
      @include('booking/boxPriceCar')
    @else
      <div class="col-12 pt-5 text-center">
        <h4 class="pt-5"><span class="text-orange"><i class="fa-solid fa-magnifying-glass text-orange mr-2"></i>ไม่พบรถเช่า</span> ในวันที่ท่านค้นหา</h4>
        <img src="{{url('public/assets/images/login-car.png')}}" class="w-50">
      </div>
    @endif
  </form>
</div>
@endif