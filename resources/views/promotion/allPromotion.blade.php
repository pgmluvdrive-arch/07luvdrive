@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | โปรโมชั่นทั้งหมด')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
<section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-5 mb-4 pt-3' }}">
    <div class="row mt-4">
    	<div class="col-12 mb-3"><h3 class="break-border-bottom">{{ __('main.text_all_promotion')}}</h3></div>
    	<div class="w-100"></div>
    	@if( (strtotime(date('Y-m-d 23:59:59')) >= strtotime('2023-11-06 00:00:00')) && (strtotime(date('Y-m-d 23:59:59')) <= strtotime('2023-11-12 23:59:59')) )
    	<div class="col-lg-4 col-md-6 col-12 mb-5">
          	<div class="box-shadow-gray rounded">
          		<img src="{{ url('public/assets/images/slide/IMG_1699188876.jpg') }}" class="w-100 rounded-top">
          		<div class="px-2 pb-4 text-center">
		      		<h5 class="my-4 font-weight-bold">11.11 SPIN GAME</h5>
		      		<h6 class="mb-4">{{ (app()->getLocale()=='th')?'ระยะเวลาโปรโมชั่น : 06  - 12 พ.ย. 2566':'Promotion Period : 06th - 12th Nov 2023' }}</h6>
		      		<a href="{{ url('promotion/random/'.app()->getLocale().'/11-11-spin-game') }}" class="btn px-4 rounded-pill border-0 bg-color-gd-hover text-white" name="button">{{ (app()->getLocale()=='th')?'ร่วมสนุก':'Join Now' }}</a>
		    	</div>
          	</div>
        </div>
        @else
	        @if(isset($data['promotion'])&&$data['promotion'])
	      		@foreach($data['promotion'] as $item)
	          	<div class="col-lg-4 col-md-6 col-12 mb-5">
	          		<div class="box-shadow-gray rounded">
				  		@if(isset($data['promotion_image'][$item->id_promotion])&&$data['promotion_image'][$item->id_promotion])
	                        @foreach($data['promotion_image'][$item->id_promotion] as $val)
	                            @if($val->display_menu==1)
	                            	<img src="{{url('public/'.$val->banner_path)}}" class="w-100 rounded-top">
	                                @break
	                            @endif
	                        @endforeach
	                    @endif

	                    @php
	                    $promotion_startdate = date('Y-m-d', strtotime($item->promotion_startdate));
	                    $promotion_enddate = date('Y-m-d', strtotime($item->promotion_enddate));
	                    @endphp
				    	<div class="px-2 pb-4 text-center">
				      		<h5 class="my-4 font-weight-bold">{{ $item->promotion_title }}</h5>
				      		<h6 class="mb-4">ระยะเวลาโปรโมชั่น : 
			      			@if($promotion_startdate==$promotion_enddate)
			      				{{ \App\Helpers\GlobalHelper::displayDateFormatTh($promotion_enddate) }}
			      			@else
			      			 	{{ \App\Helpers\GlobalHelper::displayDateFormatTh($promotion_startdate) }} - {{ \App\Helpers\GlobalHelper::displayDateFormatTh($promotion_enddate) }}
			      			@endif
				      		</h6>
				      		<a href="{{ url('promotion/info/'.app()->getLocale().'/'.$item->promotion_title_en) }}" class="btn px-4 rounded-pill border-0 bg-color-gd-hover  text-white" name="button">รายละเอียดเพิ่มเติม</a>
				    	</div>
				  	</div>
				</div>
				@endforeach
			@else
			<div class="col-12 py-5 mt-3 border text-center">
			    <h3>{{ __('main.text_no_promotion')}}</h3>
				<h3>{{ __('main.text_no_promotion_2')}}</h3>
				<img src="{{ url('public/assets/images/mascot-sad.png') }}" class="w-20">
			</div>
			@endif
		@endif
    </div>
</section>
@endsection