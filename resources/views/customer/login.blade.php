@extends('layouts.master')
 
@section('title', 'รถเช่าราคาถูกเริ่มต้น 900 บาทต่อวัน ไม่ต้องใช้บัตรเครดิต | เข้าสู่ระบบ')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
@if((new \Jenssegers\Agent\Agent())->isDesktop())
<section class="container">
  <div class="row pt-4 pt-lg-5 px-3 px-lg-5 pb-2 pb-lg-0 mt-5 rounded box-shadow-gray">
    <div class="col-12 col-lg-6 pr-lg-5">
      <h3 class="break-border-bottom">{{ __('main.text_login') }}</h3>
      <form id="frm-login" novalidate action="{{ url('profile/'.app()->getLocale()) }}" method="post">
        <div class="box-loading"></div>
        <div class="box-alert-message"></div>
        {{ csrf_field() }}  
        <div class="col-12 pl-0 form-group mt-4">
          <label class="m-0 font-weight-500 request">{{ __('customer.text_username') }}</label>
          <input type="text" id="customer_username" name="customer_username" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_username') }}">
          <div class="invalid-feedback">{{ __('customer.text_alert_message_username') }}</div>
          <div class="fontsize12 text-danger found-username"></div>
        </div>
        <div class="col-12 pl-0 form-group">
          <label class="request m-0 font-weight-500">{{ __('customer.text_password') }}</label>
          <input type="password" id="customer_password" name="customer_password" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_password') }}">
          <span class="position-absolute right-2 icon-show-password text-secondary"><i class="fa-solid fa-eye show-password mr-3"></i></span>
          <div class="invalid-feedback">{{ __('customer.text_alert_message_password') }}</div>            
          <div class="fontsize12 text-danger password-not-correct"></div>
        </div>
        <div class="col-12 py-4 text-center">
          <button type="submit" id="btn-customer-login" class="btn rounded-pill bg-color-gd-hover border-0 px-5 text-white font-weight-500 fontsize20 box-shadow-gray" data-page_type="login">{{ __('main.text_login') }}</button>
          <div class="float-right"><a href="{{ url('forgot-password/'.app()->getLocale()) }}" class="text-orange fontsize14">{{ __('customer.text_forgot_password') }}?</a></div>
        </div>
      </form>
    </div>
    <div class="col-12 col-lg-6 mt-5 mt-lg-0 px-5 border-lg-left text-center">
      <h3 class="break-border-bottom-center">
        <div class="col-12">{{ __('main.text_register') }}</div>
      </h3>
      <h6>มาเลือกรถที่ใช่ และออกเดินทางไปพร้อมกัน</h6>
      <div class="col-12 py-3"><hr class="w-50 d-inline-block"></div>
      <h6>{{ __('customer.text_not_yet_member') }}</h6>
      <h6>{{ __('customer.text_member_price_first_time') }}</h6>
      <div class="col-12">
        <a href="{{ url('register/'.app()->getLocale()) }}" class="btn border rounded-pill px-5 mt-5 bg-light text-orange box-shadow-gray font-weight-500 fontsize20">{{ __('main.text_register') }}</a>
      </div>
    </div>
    <div class="col-12 text-center my-4">
      <img src="{{ url('public/assets/images/car-bg/bg-car1.jpg') }}" class="w-50">
    </div>
  </div>
</section>
@else
<section class="container mt-5 mb-4 pt-3">
  <div class="row pt-4">
    <div class="col-12 col-lg-6 pr-lg-5">
      <h3 class="break-border-bottom">{{ __('main.text_login') }}</h3>
      <form id="frm-login" novalidate action="{{ url('profile/'.app()->getLocale()) }}" method="post">
        <div class="box-loading"></div>
        <div class="box-alert-message"></div>
        {{ csrf_field() }}  
        <div class="col-12 pl-0 form-group mt-4">
          <label class="m-0 font-weight-500 request">{{ __('customer.text_username') }}</label>
          <input type="text" id="customer_username" name="customer_username" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_username') }}">
          <div class="invalid-feedback">{{ __('customer.text_alert_message_username') }}</div>
          <div class="fontsize12 text-danger found-username"></div>
        </div>
        <div class="col-12 pl-0 form-group">
          <label class="request m-0 font-weight-500">{{ __('customer.text_password') }}</label>
          <input type="password" id="customer_password" name="customer_password" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_password') }}">
          <span class="position-absolute right-2 icon-show-password text-secondary"><i class="fa-solid fa-eye show-password mr-3"></i></span>
          <div class="invalid-feedback">{{ __('customer.text_alert_message_password') }}</div>            
          <div class="fontsize12 text-danger password-not-correct"></div>
        </div>
        <div class="col-12 py-4 text-center">
          <button type="submit" id="btn-customer-login" class="btn rounded-pill bg-color-gd-hover border-0 px-5 text-white font-weight-500 fontsize20 box-shadow-gray" data-page_type="login">{{ __('main.text_login') }}</button>
          <div class="float-right"><a href="{{ url('forgot-password/'.app()->getLocale()) }}" class="text-orange fontsize14">{{ __('customer.text_forgot_password') }}?</a></div>
        </div>
      </form>
    </div>
    <div class="col-12 col-lg-6 mt-5 mt-lg-0 px-5 border-lg-left text-center">
      <h3 class="break-border-bottom-center">
        <div class="col-12">{{ __('main.text_register') }}</div>
      </h3>
      <h6>มาเลือกรถที่ใช่ และออกเดินทางไปพร้อมกัน</h6>
      <div class="col-12 py-3"><hr class="w-50 d-inline-block"></div>
      <h6>{{ __('customer.text_not_yet_member') }}</h6>
      <h6>{{ __('customer.text_member_price_first_time') }}</h6>
      <div class="col-12">
        <a href="{{ url('register/'.app()->getLocale()) }}" class="btn border rounded-pill px-5 mt-5 bg-light text-orange box-shadow-gray font-weight-500 fontsize20">{{ __('main.text_register') }}</a>
      </div>
    </div>
    <div class="col-12 text-center my-4">
      <img src="{{ url('public/assets/images/car-bg/bg-car1.jpg') }}" class="w-50">
    </div>
  </div>
</section>
@endif
@endsection