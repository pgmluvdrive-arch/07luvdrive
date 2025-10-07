@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | สมาชิกสำเร็จ')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
<script>
  gtag('event', 'ads_conversion_Sign_Up_1', {
    // <event_parameters>
  });
</script>
@if((new \Jenssegers\Agent\Agent())->isDesktop())
<section class="container">
    <div class="col-12 text-center p-4 p-lg-5 px-3 mt-5 rounded box-shadow-gray">
      	<h3>{{ __('customer.text_register_success') }}</h3>
      	<div class="break-border-bottom-center"></div>
        <h5 class="mt-5">{{ __('customer.text_register_send_email') }}</h5>
    	<h5>{{ __('customer.text_check_inbox') }}</h5>
        <div class="col-12 mt-5 text-center">
            <a href="{{ url('sign-in/'.app()->getLocale()) }}" class="btn rounded-pill bg-color-gd-hover border-0 px-5 text-white fontsize20 font-weight-500" name="button">{{ __('main.text_login') }}</a>
      	</div>
      	<div class="col-12 mt-4">
        	<img src="{{ url('public/assets/images/car-bg/bg-car2.jpg') }}" class="w-50">
        </div>
    </div>
</section>
@else
<section class="container mt-5 mb-4 pt-3">
    <div class="col-12 text-center pt-4">
        <h3>{{ __('customer.text_register_success') }}</h3>
        <div class="break-border-bottom-center"></div>
        <h5 class="mt-5">{{ __('customer.text_register_send_email') }}</h5>
        <h5>{{ __('customer.text_check_inbox') }}</h5>
        <div class="col-12 mt-5 text-center">
            <a href="{{ url('sign-in/'.app()->getLocale()) }}" class="btn rounded-pill bg-color-gd-hover border-0 px-5 text-white fontsize20 font-weight-500" name="button">{{ __('main.text_login') }}</a>
        </div>
        <div class="col-12 mt-4">
            <img src="{{ url('public/assets/images/car-bg/bg-car2.jpg') }}" class="w-50">
        </div>
    </div>
</section>
@endif
@endsection