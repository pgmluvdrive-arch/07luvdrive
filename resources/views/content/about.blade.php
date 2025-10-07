@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | เกี่ยวกับเลิฟไดร์ฟ')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
@if((new \Jenssegers\Agent\Agent())->isDesktop())
<div class="bg-car-aboutme"></div>
<div class="bg-car-aboutme-2"></div>
@endif
<section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-5 mb-4 pt-2' }}">
    <div class="row mt-lg-5 mt-5">
        <div class="col-12 mb-3" data-aos="fade-right">
          <h5>{{ __('about.title_about_us') }}</h5>
        </div>
        <div class="col-12">
          	<div class="text-orange-gd mr-2 float-left"> 
          		<div class="font-weight-bold text-luv">LUV</div>
          		<div class="font-weight-normal text-drive">Drive</div>
          	</div>
			<p class="text-justify">{{ __('about.text_about_us') }}</p>
			<p class="text-justify">{{ __('about.text_about_us2') }}</p>
			<p class="text-justify">{{ __('about.text_about_us3') }}</p>
		</div>
    </div>
    <div class="col-12 mt-lg-4 pt-lg-4 text-center" data-aos="fade-up">
      	<div class="col-12 fontsize90 font-weight-bold"><i class="fa-solid fa-quote-left"></i></div>
      	<div class="col-12 mt-2">
            <h2 class="text-orange font-weight-bold mb-4">{{ __('about.title_our_founder_vision') }}</h2>
            <h4 class="font-weight-500">{{ __('about.text_our_founder_vision') }}</h4>
            <h4 class="font-weight-500 mb-4 ">{{ __('about.text_our_founder_vision2') }}</h4>
      	</div>
    </div>
    <div class="break-border-bottom-center my-2"></div>
    <div class="col-12 mt-3">
      <div class="row">
        <div class="col-12 text-center pb-3 ">
          <h5 class="lh-2">{{ __('about.text_our_founder_vision3') }}<br>{{ __('about.text_our_founder_vision4') }}</h5>
        </div>
        <div class="col-12 col-md-5 text-center ">
          <img src="{{ url('public/assets/images/icon/thai-map.png') }}" class="w-75">
        </div>
        <div class="col-12 col-md-7 d-flex align-items-center">
          	<div class="lh-2">
                1. {{ __('about.text_brach_car_detail') }}<br>
                2. {{ __('about.text_brach_car_detail2') }}<br>
                3. {{ __('about.text_brach_car_detail3') }}<br>
                4. {{ __('about.text_brach_car_detail4') }}<br>
                5. {{ __('about.text_brach_car_detail5') }}</div>
        	</div>
      </div>
</section>
<div class="bg-light py-5 mt-5">
	<section class="container" data-aos="fade-up">
		<div class="row">
			<div class="col-12 text-center"><h3>{{ __('about.title_company_core_values') }}</h3></div>
			<div data-aos="fade-up" class="break-border-bottom-center mb-4"></div>
		  	<div class="col-lg-3 col-6 text-center">
		    	<img src="{{ url('public/assets/images/icon/icon-7.png') }}" class="img-size-80 mb-2">
		    	<h5 class="font-weight-500">{{ (app()->getLocale()=='cn')?'诚实':'Integrity' }}</h5>
		    	<h6>(ความซื่อสัตย์)</h6>
		      	<div class="fontsize14 line-height-1-5">{{ __('about.text_detail_integrity') }}</div>
		  	</div>
		  	<div class="col-lg-3 col-6 text-center">
		    	<img src="{{ url('public/assets/images/icon/icon-8.png') }}" class="img-size-80 mb-2" alt="">
		    	<h5 class="font-weight-500">{{ (app()->getLocale()=='cn')?'主动性':'Proactivity' }}</h5>
		    	<h6>(เชิงรุก)</h6>
		      	<div class="fontsize14 line-height-1-5">{{ __('about.text_detail_proactivity') }}</div>
		  	</div>
		  	<div class="col-lg-3 col-6 text-center">
		    	<img src="{{ url('public/assets/images/icon/icon-9.png') }}" class="img-size-80 mb-2" alt="">
		    	<h5 class="font-weight-500">{{ (app()->getLocale()=='cn')?'合作':'Cooperation' }}</h5>
		    	<h6>(การทำงานร่วมกัน)</h6>
		      	<div class="fontsize14 line-height-1-5">{{ __('about.text_detail_collaboration') }}</div>
		  	</div>
		  	<div class="col-lg-3 col-6 text-center">
		    	<img src="{{ url('public/assets/images/icon/icon-10.png') }}" class="img-size-80 mb-2" alt="">
		    	<h5 class="font-weight-500">{{ (app()->getLocale()=='cn')?'创新':'Innovation' }}</h5>
		    	<h6>(นวัตกรรม)</h6>
		      	<div class="fontsize14 line-height-1-5">{{ __('about.text_detail_innovation') }}</div>
		  	</div>
		</div>
	</section>
</div>
<section class="container my-5 text-center" data-aos="fade-up">
  	<h3>{{ __('about.title_service') }}</h3>
  	<div class="break-border-bottom-center"></div>
  	<div class="mt-3 fontsize18">{{ __('about.text_detail_service') }}</div>
  	<div class="fontsize18">{{ __('about.text_detail_service2') }}</div>
    <div class="col-12 mt-5 pt-5 text-center " data-aos="fade-up">
      	<h3>{{ __('about.title_3_service') }}</h3>
      	<div class="break-border-bottom-center"></div>
      	<div class="row">
        <div class="col-lg-4 col-12 mt-3">
          	<img src="{{ url('public/assets/images/icon/shot-booking-icon.png') }}" class="img-size-80">
          	<h5 class="mt-3">{{ __('about.title_short_term_rental') }}</h5>
          	<div class="text-line-clamp">{{ __('about.text_detail_short_term_rental') }}</div>
        </div>
        <div class="col-lg-4 col-12 mt-3">
          	<img src="{{ url('public/assets/images/icon/long-booking-icon.png') }}" class="img-size-80">
          	<h5 class="mt-3">{{ __('about.title_long_term_rental') }}</h5>
          	<div>{{ __('about.text_detail_long_term_rental') }}</div>
        </div>
        <div class="col-lg-4 col-12 mt-3">
          	<img src="{{ url('public/assets/images/icon/driver-booking-icon.png') }}" class="img-size-80">
          	<h5 class="mt-3">{{ __('about.title_car_rental_with_driver') }}</h5>
          	<div>{{ __('about.text_detail_car_rental_with_driver') }}</div>
        </div>
    </div>
  </div>
</section>
<section class="container my-5 text-center" data-aos="fade-up">
    <div class="col-12 mt-5 py-5 text-center">
      	<h3>{{ __('about.title_work_with_us') }}</h3>
      	<div class="break-border-bottom-center"></div>
      	<div class="fontsize18">{{ __('about.text_detail_work_with_us') }} <span class="text-orange">volada.luvdrive@gmail.com</span></div>
    </div>
</section>
@endsection