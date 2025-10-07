@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | สมัครสมาชิก')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
@if((new \Jenssegers\Agent\Agent())->isDesktop())
<section class="container">
  <div class="row p-4 p-lg-5 px-3 my-5 rounded box-shadow-gray">
    <div class="col-12 px-5">
      <h3 class="break-border-bottom">{{ __('main.text_register') }}</h3>
      <form id="frm-register" novalidate action="{{ url('complete-register/'.app()->getLocale()) }}" method="post">
        {{ csrf_field() }}        
        <div class="row form-group">
          <div class="col-lg-6 col-12">
            <label class="request m-0 font-weight-500">{{ __('customer.text_name') }}</label>
            <input type="text" id="customer_name" name="customer_name" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_name') }}">
            <div class="invalid-feedback">{{ __('customer.text_alert_message_name') }}</div>
          </div>
          <div class="col-lg-6 col-12">
            <label class="request m-0 font-weight-500">{{ __('customer.text_lastname') }}</label>
            <input type="text" id="customer_lastname" name="customer_lastname" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_lastname') }}">
            <div class="invalid-feedback">{{ __('customer.text_alert_message_lastname') }}</div>
          </div>
        </div>
        <div class="row form-group">
          <div class="col-lg-6 col-12">
            <label class="request m-0 font-weight-500">{{ __('customer.text_email') }}</label>
            <input type="email" id="customer_email" name="customer_email" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_email') }}">
            <div class="invalid-feedback">{{ __('customer.text_alert_message_email') }}</div>
            <div class="fontsize12 text-danger found-email"></div>
          </div>
          <div class="col-lg-6 col-12">
            <label class="request m-0 font-weight-500">{{ __('customer.text_phone') }} <span class="font-weight-normal fontsize14">{{ __('customer.text_only_numbers') }}</span></label>
            <input type="text" id="customer_mobile" name="customer_mobile" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_phone') }} 08xxxxxxxx" pattern="[0-9]*" required>
            <div class="invalid-feedback">{{ __('customer.text_alert_message_phone') }}</div>
          </div>
        </div>
        <div class="row form-group">
          <div class="col-lg-6 col-12">
            <label class="request m-0 font-weight-500">{{ __('customer.text_password') }}</label>
            <input type="password" id="customer_password" name="customer_password" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_password') }}">
            <span class="position-absolute right-2 icon-show-password text-secondary"><i class="fa-solid fa-eye show-password mr-3"></i></span>
            <div class="invalid-feedback">{{ __('customer.text_alert_message_password') }}</div>            
            <div class="fontsize12 text-danger password-not-correct"></div>
          </div>
          <div class="col-lg-6 col-12">
            <label class="request m-0 font-weight-500">{{ __('customer.text_confirm_password') }}</label>
            <input type="password" id="customer_confirm_password" name="customer_confirm_password" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_confirm_password') }}">
            <span class="position-absolute right-2 icon-show-password text-secondary"><i class="fa-solid fa-eye show-confirm-password mr-3"></i></span>
            <div class="invalid-feedback">{{ __('customer.text_alert_message_confirm_password') }}</div>
          </div>
        </div>
        <div class="row col-12">
          <p>{{ __('customer.text_please_read') }} <a href="{{ url('privacy-policy/'.app()->getLocale()) }}" class="text-orange font-weight-500">{{ __('customer.text_please_read2') }}</a> {{ __('customer.text_agree') }}</p>
          <div class="form-group">
            <div class="form-check font-weight-500">
              <input type="checkbox" name="subscribe" checked value="1"> {{ __('customer.text_agree_send_data') }}
            </div>
          </div>
          <div class="form-group">
            <div class="form-check font-weight-500">
              <input type="checkbox" name="consent_personal" checked value="1"> {{ __('customer.text_agree_subscribe') }}
          </div>
          <p class="my-3">{{ __('customer.text_cancel_data') }}</p>
        </div>
        <div class="col-12 text-center">
          <script src="https://www.google.com/recaptcha/api.js?render=6LeRofwgAAAAAOgzWuP_sIyNvyr_OIMYD1HNCpKr"></script>
          <input type="hidden" name="g-recaptcha-response-register" id="g-recaptcha-response-register" value="">
          <button type="submit" id="btn_submit" class="btn rounded-pill bg-color-gd-hover border-0 px-5 text-white fontsize20 font-weight-500">{{ __('main.text_btn_register') }}</button>
        </div>
      </form>
    </div>
  </div>
</section>
@else
<section class="container mt-5 mb-4 pt-3">
  <div class="row pt-4">
    <div class="col-12">
      <h3 class="break-border-bottom">{{ __('main.text_register') }}</h3>
      <form id="frm-register" novalidate action="{{ url('complete-register/'.app()->getLocale()) }}" method="post">
        {{ csrf_field() }}        
        <div class="row form-group">
          <div class="col-lg-6 col-12">
            <label class="request m-0 font-weight-500">{{ __('customer.text_name') }}</label>
            <input type="text" id="customer_name" name="customer_name" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_name') }}">
            <div class="invalid-feedback">{{ __('customer.text_alert_message_name') }}</div>
          </div>
          <div class="col-lg-6 col-12">
            <label class="request m-0 font-weight-500">{{ __('customer.text_lastname') }}</label>
            <input type="text" id="customer_lastname" name="customer_lastname" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_lastname') }}">
            <div class="invalid-feedback">{{ __('customer.text_alert_message_lastname') }}</div>
          </div>
        </div>
        <div class="row form-group">
          <div class="col-lg-6 col-12">
            <label class="request m-0 font-weight-500">{{ __('customer.text_email') }}</label>
            <input type="email" id="customer_email" name="customer_email" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_email') }}">
            <div class="invalid-feedback">{{ __('customer.text_alert_message_email') }}</div>
            <div class="fontsize12 text-danger found-email"></div>
          </div>
          <div class="col-lg-6 col-12">
            <label class="request m-0 font-weight-500">{{ __('customer.text_phone') }} <span class="font-weight-normal fontsize14">{{ __('customer.text_only_numbers') }}</span></label>
            <input type="text" id="customer_mobile" name="customer_mobile" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_phone') }}" pattern="[0-9]*" required>
            <div class="invalid-feedback">{{ __('customer.text_alert_message_phone') }}</div>
          </div>
        </div>
        <div class="row form-group">
          <div class="col-lg-6 col-12">
            <label class="request m-0 font-weight-500">{{ __('customer.text_password') }}</label>
            <input type="password" id="customer_password" name="customer_password" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_password') }}">
            <span class="position-absolute right-2 icon-show-password text-secondary"><i class="fa-solid fa-eye show-password mr-3"></i></span>
            <div class="invalid-feedback">{{ __('customer.text_alert_message_password') }}</div>            
            <div class="fontsize12 text-danger password-not-correct"></div>
          </div>
          <div class="col-lg-6 col-12">
            <label class="request m-0 font-weight-500">{{ __('customer.text_confirm_password') }}</label>
            <input type="password" id="customer_confirm_password" name="customer_confirm_password" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_confirm_password') }}">
            <span class="position-absolute right-2 icon-show-password text-secondary"><i class="fa-solid fa-eye show-confirm-password mr-3"></i></span>
            <div class="invalid-feedback">{{ __('customer.text_alert_message_confirm_password') }}</div>
          </div>
        </div>
        <div class="row col-12">
          <p>{{ __('customer.text_please_read') }} <a href="{{ url('privacy-and-cookies/'.app()->getLocale())}}" class="text-orange font-weight-500">{{ __('customer.text_please_read2') }} </a> {{ __('customer.text_agree') }}</p>
          <div class="form-group">
            <div class="form-check font-weight-500">
              <input type="checkbox" name="subscribe" checked value="1"> {{ __('customer.text_agree_send_data') }}
            </div>
          </div>
          <div class="form-group">
            <div class="form-check font-weight-500">
              <input type="checkbox" name="consent_personal" checked value="1"> {{ __('customer.text_agree_subscribe') }}
          </div>
          <p class="my-3">{{ __('customer.text_cancel_data') }}</p>
        </div>
        <div class="col-12 text-center">
          <script src="https://www.google.com/recaptcha/api.js?render=6LeRofwgAAAAAOgzWuP_sIyNvyr_OIMYD1HNCpKr"></script>
          <input type="hidden" name="g-recaptcha-response-register" id="g-recaptcha-response-register" value="">
          <button type="submit" id="btn_submit" class="btn rounded-pill bg-color-gd-hover border-0 px-5 text-white fontsize20 font-weight-500">{{ __('main.text_btn_register') }}</button>
        </div>
      </form>
    </div>
  </div>
</section>
@endif
@endsection