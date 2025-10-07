@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | ติดต่อเรา')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
<script>
  gtag('event', 'ads_conversion_Contact_Us_1', {
    // <event_parameters>
  });
</script>
@if((new \Jenssegers\Agent\Agent())->isDesktop())
@else
<section class="container mt-5 pt-3">
    <div class="row mt-4">
        <div class="col-12">
          <h4 class="font-weight-500">{{ __('main.title_contact_us') }}</h4>
        </div>
    </div>
</section>
@endif
    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d1140.2259127817917!2d100.52664891571932!3d13.828268037883777!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30e29b7f0911dfeb%3A0xafa383869b8c64af!2z4Lit4Liy4LiE4Liy4Lij4Lij4Lix4LiK4LiO4Liy4Liq4Lin4Li14LiX!5e0!3m2!1sth!2sth!4v1655969517214!5m2!1sth!2sth" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    <section class="container">
        <div class="row mt-lg-5 pb-5 no-gutters" data-aos="fade-up">
            <div class="col-12 col-lg-6 mt-5 mt-lg-0">
                <h3 class="mb-4 break-border-bottom">{{ (app()->getLocale()=='cn')?'':'Luv Drive' }} {{ __('contact.text_title_contact') }}</h3>
                <h6 class="font-weight-normal lh-2">{{ __('contact.text_detail_contact') }}</h6>
                <h6 class="font-weight-normal lh-2">{{ __('contact.text_detail_contact2') }}</h6>
            </div>
            <div class="col-12 col-lg-6 mt-5 mt-lg-0" data-aos="fade-up">
                <img src="{{ url('public/assets/images/map.jpg') }}" class="w-100" title="แผนที่บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด">
            </div>

            <div class="mt-5 col-12 aos-init aos-animate" data-aos="fade-up">
                <h3 class="col-12 text-center">{{ __('main.title_contact_us') }}</h3>
                <div class="break-border-bottom-center"></div>
            </div>
            <div class="col-12 col-lg-6 mb-3 d-flex justify-content-lg-start aos-init mt-4" data-aos="fade-up">
                <img src="{{ url('public/assets/images/icon/location.png') }}" class="img-size-40 mr-3 float-left">
                <h6 class="float-left">{{ __('main.text_bliss_asset') }}
                    <div class="mt-2">{{ __('main.text_address_bliss_asset') }}</div>
                </h6>
            </div>
            <div class="col-12 col-lg-6 mb-3 d-flex justify-content-lg-center aos-init mt-4" data-aos="fade-up">
                <img src="{{ url('public/assets/images/icon/time.png') }}" class="img-size-40 mr-3 float-left">
                <div class="float-left">
                    <h5>{{ __('main.text_open') }} ({{ __('main.text_everyday') }})</h5>
                    <div>{{ (app()->getLocale()=='th')?'08.00 น. - 20.00 น.':'8:00 am - 8:00 pm' }}</div>
                </div>
            </div>
        </div>
    </section>
    <!---
    <div class="bg-light py-5 mt-5 aos-init aos-animate" data-aos="fade-up">
        <section class="container">
            <div class="row text-dark text-center aos-init aos-animate">
                <div class="col-12 aos-init aos-animate" data-aos="fade-up">
                    <h3 class="col-12 text-center">{{ __('contact.text_title_questions_service_problems') }}</h3>
                    <div class="break-border-bottom-center"></div>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-5">
                    <i class="fa-solid fa-car fontsize60 text-orange"></i>
                    <h5 class="font-weight-bold">{{ __('contact.text_press_1') }}</h5>
                    <h6>{{ __('contact.text_detail_press_1') }}</h6>
                    <h6>{{ __('main.text_call') }} : 091-545-3939</h6>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-5">
                    <i class="fa-solid fa-car-burst fontsize60 text-orange"></i>
                    <h5 class="font-weight-bold">{{ __('contact.text_press_2') }}</h5>
                    <h6>{{ __('contact.text_detail_press_2') }}</h6>
                    <h6>{{ __('main.text_call') }} : 091-545-3939</h6>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-5">
                    <i class="fa-solid fa-comments-dollar fontsize60 text-orange"></i>
                    <h5 class="font-weight-bold">{{ __('contact.text_press_3') }}</h5>
                    <h6>{{ __('contact.text_detail_press_3') }}</h6>
                    <h6>{{ __('main.text_call') }} : 091-545-3939</h6>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-5">
                    <i class="fa-solid fa-user-group fontsize60 text-orange"></i>
                    <h5 class="font-weight-bold">{{ __('contact.text_press_4') }}</h5>
                    <h6>{{ __('contact.text_detail_press_4') }}</h6>
                    <h6>{{ __('main.text_call') }} : 091-545-3939</h6>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-5">
                    <i class="fa-solid fa-circle-info fontsize60 text-orange"></i>
                    <h5 class="font-weight-bold">{{ __('contact.text_press_5') }}</h5>
                    <h6>{{ __('contact.text_detail_press_5') }}</h6>
                    <h6>{{ __('main.text_call') }} : 091-545-3939</h6>
                </div>
                <div class="col-12 col-md-4 col-lg-4 mb-5">
                    <i class="fa-solid fa-circle-question fontsize60 text-orange"></i>
                    <h5 class="font-weight-bold mt-2">{{ __('contact.text_other_contact') }}</h5>
                    <h6>{{ __('customer.text_email') }} : <a href="mailto:mr.luvdrive@gmail.com">mr.luvdrive@gmail.com</a> </h6>
                    <h6>{{ __('main.text_call') }} : 091-545-3939</h6>
                </div>
            </div>
        </section>
    </div>
    -->
    <section class="container aos-init aos-animate" data-aos="fade-up">
        <form id="frm-contact-us" novalidate>
            <div class="row">
                <div class="col-12 pt-5 pb-4">
                    <h3 class="break-border-bottom">{{ __('contact.text_title_more_information') }}</h3>
                    <div class="box-alert-message"></div>
                </div>
                <div class="col-12"><div class="box-loading"></div></div>
                <div class="col-12 col-lg-6">
                    <div class="row">
                        <div class="col-lg-6 col-12 form-group">
                            <label class="request font-weight-500">{{ __('customer.text_name') }}</label>
                            <input type="text" id="contact_name" class="form-control rounded-0  input-border-buttom" placeholder="{{ __('customer.text_name') }}" required>
                            <div class="invalid-feedback">{{ __('customer.text_alert_message_name') }}</div>
                        </div>
                        <div class="col-lg-6 col-12 form-group">
                            <label class="request font-weight-500">{{ __('customer.text_lastname') }}</label>
                            <input type="text" id="contact_lastname" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_lastname') }}" required>
                            <div class="invalid-feedback">{{ __('customer.text_alert_message_lastname') }}</div>
                        </div>
                        <div class="col-lg-6 col-12 form-group">
                            <label class="font-weight-500">{{ __('customer.text_email') }}</label>
                            <input type="text" id="contact_email" class="form-control rounded-0  input-border-buttom" placeholder="{{ __('customer.text_email') }}">
                        </div>
                        <div class="col-lg-6 col-12 form-group">
                            <label class="request font-weight-500">{{ __('customer.text_phone') }} <span class="font-weight-normal fontsize14">(08xxxxxxxx)</span></label>
                            <input type="text" id="contact_phone" class="form-control rounded-0  input-border-buttom" placeholder="{{ __('customer.text_phone') }} 08xxxxxxxx" pattern="[0-9]*" required>
                            <div class="invalid-feedback">{{ __('customer.text_alert_message_phone') }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6 form-group">
                    <label class="request font-weight-500">{{ __('contact.text_description') }}</label>
                    <textarea id="contact_remark" class="form-control rounded input-border mt-4" placeholder="{{ __('contact.text_description') }}" rows="5" required></textarea>
                    <div class="invalid-feedback">{{ __('contact.text_description') }}</div>
                </div>
                <div class="col-12 py-4 text-center">
                    <script src="https://www.google.com/recaptcha/api.js?render=6Lc1SZkhAAAAAFpy1kmSRufPTrlrgK652lUzPQOD"></script>
                    <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response" value="">
                    <button type="button" id="btn-send-message" class="btn w-50 border-0 rounded-pill bg-color-gd-hover fontsize20 text-white font-weight-500"><i class="fa-solid fa-paper-plane"></i> {{ __('main.text_btn_send_message') }}</button>
                </div>
            </div>
        </form>
    </section>
@endsection