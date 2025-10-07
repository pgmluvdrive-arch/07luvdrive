@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | โปรโมชั่นทั้งหมด')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
<section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-5 mb-4 pt-3' }}">
    <div class="row mt-3">
    	<div id="content" class="row">
    		<div class="col-12 mb-5"><h3 class="break-border-bottom">{{ __('car_with_driver.text_title')}}</h3></div>
    		@if(isset($data['car_model'])&&$data['car_model'])
    			@foreach($data['car_model'] as $item_model)
    				@foreach($item_model as $item)
    					@php
    						$url_car_brand = str_replace(' ', '-', $item['car_model_data']->car_title);
							$url_car_model = str_replace(' ', '-', $item['car_model_data']->car_model_title);
							$url_car_model = str_replace('.', '-', $url_car_model);
    					@endphp
	    			<div class="col-6 col-lg-4 mb-4">
						<div class="bg-white rounded box-shadow-gray-hover d-inline-block">
							<img src="{{ url('public/'.$item['car_model_data']->car_model_year_image) }}" class="card-img-fix pr-3" alt="รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, โปรโมชั่นรถเช่า, โปรโมชั่นรถเช่ารายเดือน, รถเช่ากรุงเทพรายเดือน, เช่ารถกรุงเทพขับเอง">
							<div class="bg-light text-center pt-2 pb-1">
								<h5 class="mb-0">{{ $item['car_model_data']->car_title }} {{ $item['car_model_data']->car_model_title }}</h5>
								<div class="text-orange">ผู้โดยสาร {{ $item['car_model_data']->car_model_year_user-1 }} คน</div>
							</div>
							<div class="col-12 text-orange text-center fontsize12 mt-1">ราคาเฉพาะการเดินทางภายในกรุงเทพฯ เท่านั้น</div>
							<div class="col-12 fontsize18 fontsize-xl-30 text-orange text-center mt-3">{{ (isset($item['price']['all_price'])&&$item['price']['all_price'])?'฿'.(number_format($item['price']['all_price'])):'ติดต่อแอดมิน' }}</div>
							<div class="col-12 text-center my-4">
								<form action="{{ url('car-with-driver/booking/'.app()->getLocale().'/'.strtolower($url_car_brand).'/'.strtolower($url_car_model)) }}" method="post">
								  	{{ csrf_field() }}
								  	<input type="hidden" name="id_branch" value="{{ $item['car_model_data']->id_branch }}">
								  	<input type="hidden" name="pickup_date" value="{{ date('Y-m-d') }}">
								  	<input type="hidden" name="return_date" value="{{ date('Y-m-d') }}">
								  	<input type="hidden" name="pickup_time" value="{{ date('H:i', strtotime('+2 hours')) }}">
								  	<input type="hidden" name="return_time" value="{{ date('H:i', strtotime('+6 hours')) }}">       
								  	<input type="hidden" name="id_brand" value="{{ $item['car_model_data']->id_brand }}">
								  	<input type="hidden" name="id_car_model" value="{{ $item['car_model_data']->id_car_model }}">
								  	<input type="hidden" name="id_car_model_year" value="{{ $item['car_model_data']->id_car_model_year }}">
								  	<input type="hidden" name="price_all" value="{{ $item['price']['all_price'] }}">
								  	<input type="hidden" name="step" value="1"> 
								  	<button type="submit" class="btn box-shadow-gray-hover rounded-pill fontsize20 px-5 bg-dark-gray-hover border-0 text-white">เลือกรุ่นนี้</button>
								</form>
							</div>
						</div>
					</div>
					@endforeach
    			@endforeach
    		@else
    			<div class="col-12">
    				<div class="border py-5 mt-3 text-center rounded shadow">
					    <h3>ขออภัยคะ!! ยังไม่เปิดให้บริการ</h3>
						<img src="https://luvdrive.com/public/assets/images/mascot-sad.png" class="w-20">
					</div>
				</div>
    		@endif
    	</div>
    </div>
</section>
@endsection