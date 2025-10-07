@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | จองรถยนต์')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')
@section('content')
	@if((new \Jenssegers\Agent\Agent())->isDesktop())
    <section class="container mt-5">
    	<div class="col-12">
			<ul class="progressbar">
				<li class="active" id="status-step-1">
					<h6>{{ __('booking.title_booking_status1') }}</h6>
					<div class="mascot-img"><img src="{{ url('public/assets/images/mascot-car.gif') }}"></div>
				</li>
				<li class="active" id="status-step-2">
					<h6>{{ __('booking.title_booking_status2') }}</h6>
					<div class="mascot-img"><img src="{{ url('public/assets/images/mascot-car.gif') }}"></div>
				</li>
				<li><h6>{{ __('booking.title_booking_status3') }}</h6></li>
			</ul>
		</div>
		<div class="show-box-search">
			<div class="show-box-search-close" style="display:none;">
				<div class="w-50 d-inline-block text-right px-0">
					<div class="bg-white fontsize18 px-2 rounded-top d-inline-block" style="width: fit-content;">
					    <a href="javascript:void(0)" class="close_search fontsize14"><i class="fa-solid fa-circle-xmark fontsize14 text-orange"></i> {{ __('main.text_close_popup') }}</a>
					</div>
				</div>
			</div>
			@include('layouts.boxSearch')
      	</div>
    </section>
    <section class="container">
    	@include('booking.bookingDetail')
    </section>
    @else
    <section class="container mt-5 mb-4 pt-3">
    	@include('booking.bookingDetail')
    </section>
    @endif
@endsection