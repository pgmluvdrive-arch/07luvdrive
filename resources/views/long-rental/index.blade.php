@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | เช่ารายสัปดาห์/รายเดือน')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
@php
  $begin = strtotime("today 06:00");
  $end = (isset($search['id_branch'])&&($search['id_branch']==2))?strtotime("today 22:30"):strtotime("today 24:00");
  $timestamp = time() + (60*60*2);

  if( ($timestamp>=$begin)&&($timestamp<=$end) )
    $time_twohours = (date('i')>='30')?date('H:30',$timestamp):date('H:00',$timestamp);
  else
    $time_twohours = date('H:00',strtotime('08:00'));
@endphp

@if((new \Jenssegers\Agent\Agent())->isDesktop())
	<section class="container mt-4">
		<div class="show-box-search">
			<div class="show-box-search-close" style="display:none;">
				<div class="w-50 d-inline-block text-right px-0">
					<div class="bg-white fontsize18 px-2 rounded-top d-inline-block" style="width: fit-content;">
					    <a href="javascript:void(0)" class="close_search fontsize14"><i class="fa-solid fa-circle-xmark fontsize14 text-orange"></i> ปิดหน้าต่าง</a>
					</div>
				</div>
			</div>
			@include('layouts.boxSearch')
	  	</div>

		<div class="row mt-5">
		@if(isset($data['car_price'])&&$data['car_price'])
			@foreach($data['car_price'] as $item_price)
				@foreach($item_price as $item)
					@if(count($item->car_generation)>1)
						@php
						ksort($item->car_generation);
            $first_car_generation = reset($item->car_generation);
            $last_car_generation = end($item->car_generation);
					  
					  if($first_car_generation>$last_car_generation)
		          $text_car_generation = $last_car_generation.'-'.$first_car_generation;
		        else
		          $text_car_generation = ($first_car_generation==$last_car_generation)?$first_car_generation:$first_car_generation.'-'.$last_car_generation;
						@endphp
					@else
						@php $text_car_generation = reset($item->car_generation); @endphp
					@endif

					@switch($item->booking_info->car_model_year_status)
			            @case(1)
			              @php $tag_icon = 'NEW'; @endphp
			              @break
			            @case(2)
			              @php $tag_icon = 'PROMOTION'; @endphp
			              @break
			            @case(3)
			              @php $tag_icon = 'SPECIAL PRICE'; @endphp
			              @break
			            @default
			              @php $tag_icon = ''; @endphp
			          @endswitch

					@php  
						$url_car_brand = str_replace(' ', '-', $item->booking_info->car_title);
						$url_car_model = str_replace(' ', '-', $item->booking_info->car_model_title);
						$url_car_model = str_replace('.', '-', $url_car_model);

						$car_other_info = (isset($item->car_other_info)&&$item->car_other_info)?$item->car_other_info:'';
						$car_feature = (isset($item->booking_info->car_model_year_feature)&&$item->booking_info->car_model_year_feature)?$item->booking_info->car_model_year_feature:'';

						$price_all = 0;
						$price_member = 0;
						$weekly_all_price = 0;
						$weekly_member_price = 0;
						$monthly_all_price = 0;
						$monthly_member_price = 0;
						if(isset($item->booking_info->daily_price_date)&&($item->booking_info->daily_price_date))
						{
							$price_all = ($item->booking_info->grace_period_price>400)?$item->booking_info->daily_all_price+$item->booking_info->grace_period_price:$item->booking_info->daily_all_price;
							$price_member = ($item->booking_info->grace_period_price>400)?$item->booking_info->daily_member_price+$item->booking_info->grace_period_price:$item->booking_info->daily_member_price;
						}

						if(isset($item->booking_info->weekly_price_date)&&($item->booking_info->weekly_price_date))
						{
							if(session()->has('customer'))
							{
							  $weekly_all_price = $item->booking_info->weekly_all_price;
							  $weekly_member_price = (isset($item->booking_info->weekly_member_price)&&$item->booking_info->weekly_member_price)?$item->booking_info->weekly_member_price:$weekly_all_price;
							}
							else
							{
							  $weekly_all_price = $item->booking_info->weekly_all_price;
							  $weekly_member_price = (isset($item->booking_info->weekly_member_price)&&$item->booking_info->weekly_member_price)?$item->booking_info->weekly_member_price:$weekly_all_price;
							}
						}

						if(isset($item->booking_info->monthly_all_price)&&($item->booking_info->monthly_all_price))
						{
							if(session()->has('customer'))
							{
							  $monthly_all_price = $item->booking_info->monthly_all_price;
							  $monthly_member_price = (isset($item->booking_info->monthly_member_price)&&$item->booking_info->monthly_member_price)?$item->booking_info->monthly_member_price:$monthly_all_price;
							}
							else
							{
							  $monthly_all_price = $item->booking_info->monthly_all_price;
							  $monthly_member_price = (isset($item->booking_info->monthly_member_price)&&$item->booking_info->monthly_member_price)?$item->booking_info->monthly_member_price:$monthly_all_price;
							}
						}

						if(app()->getLocale()=='th')
	            $car_model_type = $item->booking_info->car_model_type_th;
	          else
	            $car_model_type = $item->booking_info->car_model_type;

						@endphp
						<div class="col-12 mb-4">
							<div class="bg-white rounded box-shadow-gray-hover d-inline-block">
								@if( $tag_icon )
								<div class="py-1 px-3 bg-color-gd d-inline fontsize14 font-weight-bold text-white fix-tag-position">{{ $tag_icon }}</div>
								@endif
								<div class="row align-items-center py-4">
									<div class="col-lg-3 col-xl-3 d-none d-lg-block pl-0">
									  	<img src="{{ url('public/'.$item->booking_info->car_model_year_image) }}" class="card-img-fix pr-3">
									</div>
									<div class="col-7 col-md-6 col-lg-4 col-xl-4">
								  		<h3 class="ml-3">{{ $item->booking_info->car_title }}</h3>
								  		<h4 class="ml-3">{{ $item->booking_info->car_model_title }} {{ ($item->booking_info->id_car_model_year==35)?'Premium':'' }} <span class="text-orange pt-lg-1 fontsize14">({{ $text_car_generation }})</span></h4>
								  		<div class="ml-3 fontsize14">{{ __('booking.text_car_type') }} : {{ $car_model_type }} | {{ __('booking.text_gear') }} : Automatic</div>
									  	<div class="col mt-3 border rounded float-left ml-3">
										    <div class="row d-flex p-1 p-md-2 justify-content-start">
										      	<?php /*
										      	<div class="col-4 px-0 py-2"><img src="{{url('public/assets/images/icon/user_bag.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$car_other_info->car_user}} คน/กระเป๋า {{ $car_other_info->car_bag }} ใบ</span></div>
										      	*/?>
										      	@if(isset($car_feature)&&$car_feature)
													@foreach($car_feature as $val)
														@if($val=='Bluetooth')
														<div class="col-3 px-0 py-2">
														  <img src="{{url('public/assets/images/icon/bluetooth.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
														</div>
														@elseif($val=='AppleCarPlay')
														<div class="col-3 px-0 py-2">
														  <img src="{{url('public/assets/images/icon/apple-car-play.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
														</div>
														@elseif($val=='Android Auto')
														<div class="col-3 px-0 py-2">
														  <img src="{{url('public/assets/images/icon/android-auto.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
														</div>
														@elseif($val=='FM/AM Radio')
														<div class="col-3 px-0 py-2">
														  <img src="{{url('public/assets/images/icon/play.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
														</div>
														@elseif($val=='CD/MP3')
														<div class="col-3 px-0 py-2">
														  <img src="{{url('public/assets/images/icon/play.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
														</div>
														@elseif($val=='USB/AUX')
														<div class="col-3 px-0 py-2">
														  <img src="{{url('public/assets/images/icon/usb.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
														</div>
														@elseif(($val=='เบาะหนัง')||($val=='เบาะผ้า'))
														<div class="col-3 px-0 py-2">
														  <img src="{{url('public/assets/images/icon/seat.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
														</div>
														@endif
													@endforeach
												@endif
										    </div>
										</div>
									</div>
									<div class="col-5 col-md-6 pt-4 pt-md-0 d-lg-none">
					                 	 <img src="{{ url('public/'.$item->booking_info->car_model_year_image) }}" class="w-100">
					                </div>
					                @php 
				                    $is_booking = $item->booking_info->is_booking; 
				                    if(app()->getLocale()=='th')
				                      	$message = $item->booking_info->message_th;
				                    else
				                      	$message = ($item->booking_info->message_en)?$item->booking_info->message_en:$item->booking_info->message_th;
				                    @endphp
				                    
				                    @if(strtotime(date('Y-m-d')) == strtotime($item->booking_info->pickup_date))
				                      @if(strtotime(date('H:i', strtotime($item->booking_info->pickup_time))) < strtotime(date('H:i', strtotime($time_twohours))))
				                        @php 
				                        $is_booking = 0; 
				                        $message = 'เช่ารถวันที่ '.(\App\Helpers\GlobalHelper::displayDateFormatTh($data['search_data']['pickup_date'])).' เวลารับรถต้องเริ่มที่  '.date('H:i', strtotime($time_twohours)).' น. ค่ะ'; 
				                        @endphp
				                      @endif
				                    @endif

				                    @php
				                    if(!$item->booking_info->total_all_price)
				                      $is_booking = 0;
				                    @endphp

									<div class="col-12 col-lg-5 col-xl-5 pl-3 pl-lg-0 mt-3 mt-md-0 text-center">
									  	<div class="row">
										    <div class="col-6 border-right">                    
										      	<h4>{{ __('main.text_weekly_price') }}</h4>
										      	@if($weekly_all_price)
										      	<h3>฿ {{ number_format($weekly_all_price,2) }}</h3>
											    <div class="fontsize10 text-orange">{{ __('booking.text_average_price') }} ฿ {{ number_format($weekly_all_price/7,2) }}</div>
											    @else
											    <div class="text-danger">ยังไม่เปิดขายค่ะ</div>
											    @endif
										    </div>
										    <div class="col-6 text-orange">
									      		<h4>{{ __('main.text_monthly_price') }}</h4>
									      		<h3>฿ {{ number_format($monthly_all_price,2) }}</h3>
									      		<div class="fontsize10 text-orange">{{ __('booking.text_average_price') }} ฿ {{ number_format($monthly_all_price/30,2) }}</div>
											</div>
											@if($is_booking)
											<div class="col-12"> 
							                    <button type="button" class="btn_edit_booking btn mt-5 px-5 bg-dark-gray-hover rounded-pill border-0 text-white fontsize20 font-weight-500">{{ __('booking.text_btn_select_car') }}</button>
							                </div>
							                @endif
									    	<div class="col-12 fontsize10 {{ ($is_booking)?'mt-3':'mt-5' }}">
									      		<div class="text-danger">{{ ($is_booking)?'':$message }}</div>
									      		<div class="clearfix"></div>
									      		*{{ __('booking.text_remark') }} : {{ __('booking.text_not_include_vat') }}
									    	</div>
										</div>  
									</div> 
								</div>
							</div>
						</div>
				@endforeach
			@endforeach
		@else
		<div class="col-12 py-5 mt-3 border text-center">
			<h3><span class="text-orange"><i class="fa-solid fa-magnifying-glass text-orange mr-2"></i>ไม่พบรถเช่า</span> ในวันที่คุณค้นหา</h3>
			<img src="img/login-car.png" class="w-50" alt="">
		</div>
		@endif
		</div>
	</section>
@else
	<section class="container mt-2 mb-4 mt-5 pt-3">
		<div class="row pt-3">
			<div class="show-box-search" style="z-index: 9;"></div>
			<div class="col-8"><h5>{{ __('main.title_weekly_monthly_rental') }}</h5></div>
			<div class="col-4 text-right"><button type="button" class="btn btn_edit_booking btn-sm bg-color-gd rounded border-0 text-white py-2" data-id_branch="{{ $data['search_data']['id_branch'] }}" data-pickup_date="{{ $data['search_data']['pickup_date'] }}" data-return_date="{{ $data['search_data']['return_date'] }}" data-pickup_time="{{ $data['search_data']['pickup_time'] }}" data-return_time="{{ $data['search_data']['return_time'] }}" data-pickup_location="{{ $data['search_data']['pickup_location'] }}" data-return_location="{{ $data['search_data']['return_location'] }}" data-pickup_location_title="{{ $data['search_data']['pickup_location_title'] }}" data-return_location_title="{{ $data['search_data']['return_location_title'] }}"><i class="fa-solid fa-magnifying-glass"></i> {{ __('main.btn_find_car') }}</button></div>
			@if(isset($data['car_price'])&&$data['car_price'])
				@foreach($data['car_price'] as $item_price)
				@foreach($item_price as $item)
					@if(count($item->car_generation)>1)
						@php
						ksort($item->car_generation);
            $first_car_generation = reset($item->car_generation);
            $last_car_generation = end($item->car_generation);
            
            if($first_car_generation>$last_car_generation)
		          $text_car_generation = $last_car_generation.'-'.$first_car_generation;
		        else
		          $text_car_generation = ($first_car_generation==$last_car_generation)?$first_car_generation:$first_car_generation.'-'.$last_car_generation;
						@endphp
					@else
						@php $text_car_generation = reset($item->car_generation); @endphp
					@endif

					@switch($item->booking_info->car_model_year_status)
			            @case(1)
			              @php $tag_icon = 'NEW'; @endphp
			              @break
			            @case(2)
			              @php $tag_icon = 'PROMOTION'; @endphp
			              @break
			            @case(3)
			              @php $tag_icon = 'SPECIAL PRICE'; @endphp
			              @break
			            @default
			              @php $tag_icon = ''; @endphp
			          @endswitch

					@php  
						$url_car_brand = str_replace(' ', '-', $item->booking_info->car_title);
						$url_car_model = str_replace(' ', '-', $item->booking_info->car_model_title);
						$url_car_model = str_replace('.', '-', $url_car_model);

						$car_other_info = (isset($item->car_other_info)&&$item->car_other_info)?$item->car_other_info:'';
						$car_feature = (isset($item->booking_info->car_model_year_feature)&&$item->booking_info->car_model_year_feature)?$item->booking_info->car_model_year_feature:'';

						$price_all = 0;
						$price_member = 0;
						$weekly_all_price = 0;
						$weekly_member_price = 0;
						$monthly_all_price = 0;
						$monthly_member_price = 0;
						if(isset($item->booking_info->daily_price_date)&&($item->booking_info->daily_price_date))
						{
							$price_all = ($item->booking_info->grace_period_price>400)?$item->booking_info->daily_all_price+$item->booking_info->grace_period_price:$item->booking_info->daily_all_price;
							$price_member = ($item->booking_info->grace_period_price>400)?$item->booking_info->daily_member_price+$item->booking_info->grace_period_price:$item->booking_info->daily_member_price;
						}

						if(isset($item->booking_info->weekly_price_date)&&($item->booking_info->weekly_price_date))
						{
							if(session()->has('customer'))
							{
							  $weekly_all_price = $price_member+$item->booking_info->weekly_all_price;
							  $weekly_member_price = (isset($item->booking_info->weekly_member_price)&&$item->booking_info->weekly_member_price)?$price_member+$item->booking_info->weekly_member_price:$weekly_all_price;
							}
							else
							{
							  $weekly_all_price = $price_all+$item->booking_info->weekly_all_price;
							  $weekly_member_price = (isset($item->booking_info->weekly_member_price)&&$item->booking_info->weekly_member_price)?$price_all+$item->booking_info->weekly_member_price:$weekly_all_price;
							}
						}

						if(isset($item->booking_info->monthly_all_price)&&($item->booking_info->monthly_all_price))
						{
							if(session()->has('customer'))
							{
							  $monthly_all_price = $price_member+$weekly_all_price+$item->booking_info->monthly_all_price;
							  $monthly_member_price = (isset($item->booking_info->monthly_member_price)&&$item->booking_info->monthly_member_price)?$price_member+$weekly_all_price+$item->booking_info->monthly_member_price:$monthly_all_price;
							}
							else
							{
							  $monthly_all_price = $price_all+$weekly_all_price+$item->booking_info->monthly_all_price;
							  $monthly_member_price = (isset($item->booking_info->monthly_member_price)&&$item->booking_info->monthly_member_price)?$price_all+$weekly_all_price+$item->booking_info->monthly_member_price:$monthly_all_price;
							}
						}

						if(app()->getLocale()=='th')
	            $car_model_type = $item->booking_info->car_model_type_th;
	          else
	            $car_model_type = $item->booking_info->car_model_type;

						@endphp
			      <div class="col-12 mt-5">
							<div class="row m-0 pt-3 border rounded result_box">
								@if( $tag_icon )
								<div class="px-2 bg-color-gd d-inline fontsize14 text-white fix-tag-position">{{ $tag_icon }}</div>
								@endif
								<div class="col-6">
					                <h5 class="mb-1">{{ $item->booking_info->car_title }}</h5>
					                <h4 class="mb-0">{{ $item->booking_info->car_model_title }} <span class="fontsize12 text-orange">({{ $text_car_generation }})</span></h4>
					            </div>
					            <div class="col-6 px-0">
					                <img src="{{ url('public/'.$item->booking_info->car_model_year_image) }}" class="w-100 card-img-fix-result" title="{{ $item->booking_info->car_title }} {{ $item->booking_info->car_model_title }} ({{ $text_car_generation }})">
					            </div>
					            <div class="col-12 fontsize12">{{ __('booking.text_car_type') }} : {{ $car_model_type }} | {{ __('booking.text_gear') }} : Automatic</div>
				              	<div class="col-12 bg-light">
					                <div class="row">
					                  	<?php /*<div class="col-4 py-1 pr-0">
					                    	<img src="{{url('public/assets/images/icon/user_bag.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$car_other_info->car_user}} คน/กระเป๋า {{ $car_other_info->car_bag }} ใบ</span>
					                  	</div>*/?>
					                  	@if(isset($car_feature)&&$car_feature)
											@foreach($car_feature as $val)
												@if($val=='Bluetooth')
												<div class="col-3 px-0 py-2">
												  <img src="{{url('public/assets/images/icon/bluetooth.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
												</div>
												@elseif($val=='AppleCarPlay')
												<div class="col-3 px-0 py-2">
												  <img src="{{url('public/assets/images/icon/apple-car-play.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
												</div>
												@elseif($val=='Android Auto')
												<div class="col-3 px-0 py-2">
												  <img src="{{url('public/assets/images/icon/android-auto.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
												</div>
												@elseif($val=='FM/AM Radio')
												<div class="col-3 py-2">
												  <img src="{{url('public/assets/images/icon/play.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
												</div>
												@elseif($val=='CD/MP3')
												<div class="col-3 px-0 py-2">
												  <img src="{{url('public/assets/images/icon/play.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
												</div>
												@elseif($val=='USB/AUX')
												<div class="col-3 px-0 py-2">
												  <img src="{{url('public/assets/images/icon/usb.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
												</div>
												@elseif(($val=='เบาะหนัง')||($val=='เบาะผ้า'))
												<div class="col-3 px-0 py-2">
												  <img src="{{url('public/assets/images/icon/seat.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
												</div>
												@endif
											@endforeach
										@endif
					                </div>
					            </div>

					            @php 
		                  $is_booking = $item->booking_info->is_booking; 
		                  if(app()->getLocale()=='th')
		                    	$message = $item->booking_info->message_th;
		                  else
		                    	$message = ($item->booking_info->message_en)?$item->booking_info->message_en:$item->booking_info->message_th;
		                  @endphp
		                  
		                  @if(strtotime(date('Y-m-d')) == strtotime($item->booking_info->pickup_date))
		                    @if(strtotime(date('H:i', strtotime($item->booking_info->pickup_time))) < strtotime(date('H:i', strtotime($time_twohours))))
		                      @php 
		                      $is_booking = 0; 
		                      $message = 'เช่ารถวันที่ '.(\App\Helpers\GlobalHelper::displayDateFormatTh($data['search_data']['pickup_date'])).' เวลารับรถต้องเริ่มที่  '.date('H:i', strtotime($time_twohours)).' น. ค่ะ'; 
		                      @endphp
		                    @endif
		                  @endif

		                  @php
		                  if(!$item->booking_info->total_all_price)
		                    $is_booking = 0;
		                  @endphp

	            		<div class="col-6 text-center mt-3">
                  	<h5 class="font-weight-500">{{ __('main.text_weekly_price') }}</h5>
                  	@if($weekly_all_price)
                  	<h4>฿ {{ number_format($weekly_all_price,2) }}</h4>
                  	<div class="fontsize10 text-orange">{{ __('booking.text_average_price') }} ฿ {{ number_format($weekly_all_price/7,2) }}</div>
                  	@else
								    <div class="text-danger">ยังไม่เปิดขายค่ะ</div>
								    @endif
				          </div>
	                <div class="col-6 text-center text-orange mt-3 border-dashed-left">
	                	<h5 class="font-weight-500">{{ __('main.text_monthly_price') }}</h5>
	                  	<h4>฿ {{ number_format($monthly_all_price,2) }}</h4>
	                  	<div class="fontsize10 text-orange">{{ __('booking.text_average_price') }} ฿ {{ number_format($monthly_all_price/30,2) }}</div>
	                </div>
									@if( $is_booking)
									<div class="col-12 text-center"> 
	                  <button type="button" class="btn_edit_booking btn mt-3 px-5 py-1 bg-dark-gray-hover rounded-pill border-0 text-white font-weight-bold" data-id_branch="{{ $data['search_data']['id_branch'] }}" data-pickup_date="{{ $data['search_data']['pickup_date'] }}" data-return_date="{{ $data['search_data']['return_date'] }}" data-pickup_time="{{ $data['search_data']['pickup_time'] }}" data-return_time="{{ $data['search_data']['return_time'] }}" data-pickup_location="{{ $data['search_data']['pickup_location'] }}" data-return_location="{{ $data['search_data']['return_location'] }}" data-pickup_location_title="{{ $data['search_data']['pickup_location_title'] }}" data-return_location_title="{{ $data['search_data']['return_location_title'] }}">{{ __('booking.text_btn_select_car') }}</button>
	              </div>
	              @endif
		    				<div class="col-12 text-center fontsize14 mt-3 mb-2">
	              	<div class="text-danger">{{ ($is_booking)?'':$message }}</div>
	              	<div class="fontsize12">*{{ __('booking.text_remark') }} : {{ __('booking.text_not_include_vat') }}</div>
	              </div>
							</div>
						</div>
			      	@endforeach
			    @endforeach
		  	@endif
		</div>
	</section>
@endif
@endsection