@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | จองรถยนต์สำเร็จ')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า,บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, หรู, กรุงเทพ, กทม, ขับเอง, พร้อมคนขับ, ดอนเมือง, รายเดือน, นนทบุรี, ราคาถูก, รายวัน, รายปี, สมุทรปราการ, สุวรรณภูมิ')@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')

@section('content')
<script>
  gtag('event', 'conversion', {'send_to': 'AW-952315356/4wq7CKzQkdYBENzbjMYD'});
</script>
@if((new \Jenssegers\Agent\Agent())->isDesktop())
    <section class="container mt-5">
    	<div class="col-12">
			<ul class="progressbar">
				<li class="active" id="status-step-1"><h6>{{ __('booking.title_booking_status1') }}</h6></li>
				<li class="active" id="status-step-2">
					<h6>{{ __('booking.title_booking_status2') }}</h6>
					<div class="mascot-img"><img src="{{ url('public/assets/images/mascot-car.gif') }}"></div>
				</li>
				<li class="active">
					<h6>{{ __('booking.title_booking_status3') }}</h6>
				</li>
			</ul>
		</div>
		<div class="col-12 p-3 mt-5 text-center bg-light rounded border box-shadow-gray ">
		    <h5>{{ __('booking.text_thankyou_message') }}</h5>
		    <h5>{{ __('booking.text_thankyou_message_2') }}</h5>
		    <h5 class="text-orange">{{ __('booking.text_thankyou_message_3') }}</h5>
		    <h5 class="text-orange">{{ __('booking.text_thankyou_message_4') }}</h5>
		</div>
		@include('booking.boxConfirmBooking')
    </section>
@else
	<section class="container mt-5 mb-4 pt-3">
		@include('booking.boxConfirmBooking')
    </section>
@endif
@endsection
