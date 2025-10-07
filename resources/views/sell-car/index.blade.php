@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | ซื้อรถ')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า,บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, คูปองรถเช่า, โปรโมชั่นรถเช่า, E-Voucher, E-Coupon, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
<section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-5 mb-4 pt-3' }}">
    <div class="row mt-4">
    	<div class="col-12 mb-3"><h3 class="break-border-bottom">ซื้อรถยนต์</h3></div>
    	@if(isset($data['car_info'])&&$data['car_info'])
    		@foreach($data['car_info'] as $item)
    		<div class="col-6 col-lg-4 mb-4">
				<div class="bg-white rounded box-shadow-gray-hover d-inline-block">
					<div class="py-1 px-3 bg-color-gd d-inline fontsize14 font-weight-bold text-white fix-tag-position">ลด 15,000 บาท</div>
					<img src="https://luvdrive.com/public/assets/images/nissan/almera/img_nissan_almera_2018_0.png" class="card-img-fix pr-3" alt="รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, โปรโมชั่นรถเช่า, โปรโมชั่นรถเช่ารายเดือน, รถเช่ากรุงเทพรายเดือน, เช่ารถกรุงเทพขับเอง">
					<h5 class="px-2 mt-1">Nissan Almera <span class="fontsize14">(2018)</span></h5>
					<div class="bg-light px-2 fontsize14"><span class="badge badge-orange fontsize10 font-weight-normal"><i class="fa-solid fa-car"></i> LUVDREIVE CERTIFIED</span> 178,680 กม. | Automatic</div>
					<div class="row my-3 mx-lg-0">
						<div class="col-12 px-0 text-center font-weight-500">
							<div class="fontsize22 fontsize-xl-28">188,900 <span class="fontsize14 text-dark"> บาท</span></div>							
						</div>
						<div class="col-12 text-center my-4">
							<form id="frm-3-2-2018-2019" action="https://luvdrive.com/booking/th/nissan/almera/2018-2019" method="post">
								{{ csrf_field() }}
								<input type="hidden" name="id_branch" value="1">
								<input type="hidden" name="id_pickup_location" value="1">
								<input type="hidden" name="id_return_location" value="1">
								<input type="hidden" name="pickup_date" value="2023-05-02">
								<input type="hidden" name="return_date" value="2023-05-03">
								<input type="hidden" name="pickup_time" value="16:30">
								<input type="hidden" name="return_time" value="16:30">       
								<input type="hidden" name="id_brand" value="3">
								<input type="hidden" name="id_car_model" value="2">
								<input type="hidden" name="id_car_model_year" value="19">
								<input type="hidden" name="price_all" value="1090">
								<input type="hidden" name="price_member" value="990">
								<input type="hidden" name="car_generation" value="2018-2019">
								<input type="hidden" name="id_model_type" value="2">
								<input type="hidden" name="pickup_location_title" value="บิ๊กซีวงศ์สว่าง ฟรี">
								<input type="hidden" name="return_location_title" value="บิ๊กซีวงศ์สว่าง ฟรี">
								<input type="hidden" name="step" value="1"> 
								<button type="submit" class="btn width-180 rounded-pill bg-color-gd-hover box-shadow-main text-white fontsize18 fontsize-lg-20 font-weight-bold">รายละเอียด</button>
							</form>
						</div>
						<div class="col-12 fontsize12 text-orange">202,123 บาท (ราคารวมภาษี 7%, ยังไม่รวมค่าธรรมเนียม)</div>	
					</div>
				</div>
			</div>
    		@endforeach
    	@endif
    </div>
</section>
@endsection