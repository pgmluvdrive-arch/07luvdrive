@extends('layouts.masterNoHeader')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | E-Voucher/E-Coupon-ชำระค่าบริการ')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า,บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, คูปองรถเช่า, โปรโมชั่นรถเช่า, E-Voucher, E-Coupon, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
<section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-5 mb-4 pt-3' }}">
    <div class="row mt-4 text-center">
    	<div class="col-12">
    		<img src="{{ url('/public/assets/images/logo-luvdrive.png') }}" width="200px">
			<img src="{{ url('/public/assets/images/logo-omise.png') }}" width="200px">
		</div>
		<div class="col-12 mt-3"><img src="{{ url('/public/assets/images/payment-carditcard.png') }}" width="250px"></div>
		<div class="col-12 mt-3">
			<div class="mb-3">กรุณาคลิกปุ่ม <span class="text-orange fontsize16">"ชำระเงิน"</span> เพื่อเริ่มทำรายการ</h5>
			<div class="mb-3">ชำระค่าบริการผ่าน บัตรเครดิต/บัตรเดบิต, Visa, Master Card, American Express</div>
		</div>
		<div class="col-12 mt-3">
			<div class="mb-3">ยอดเงินที่ต้องชำระ <span class="fontsize20 text-orange font-weight-500">{{ number_format($data['total_all_price'], 2) }}</span> บาท (THB)</div>
			<form id="frm-checkout" method="post" action="{{ url('order-thankyou/'.app()->getLocale()) }}">
				{{ csrf_field() }}
				<input type="hidden" id="total_all_price" name="total_all_price" value="{{ $data['total_all_price'] }}">
				<button type="submit" id="btn-pay-now" class="my-3 btn rounded-pill bg-color-gd-hover border-0 text-white px-5">ชำระเงิน</button>
			</form>
			<div class="mt-4"><i class="fa-solid fa-lock text-orange fontsize12"></i> This Payment Form Secured by OMISE</div>
		</div>
	</div>
</section>
