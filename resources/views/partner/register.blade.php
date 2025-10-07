@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | สมัคร LuvDrive Partner')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, สมัครพาร์ทเนอร์, พาร์ทเนอร์, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent, registerpartner, partner')

@section('content')
<section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-5 mb-2 pt-2' }}">
    <div class="row {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'mt-4':'mt-5' }}">
        <div class="col-12 mb-3"><h3 class="break-border-bottom">{{ __('partner.title_luvdrive_partner') }}</h3></div>
        <div class="col-md-6 col-12 mt-md-5">
        	<div class="row">
	        	<div class="col-12 mt-md-4 mb-md-3 my-2">
	        		<div class="bg-circle float-left mr-2">1</div><h6 class="font-weight-normal ml-2 fontsize22 fontsize-sm-16"><span class="text-orange">{{ __('partner.text_title_register') }}</span> <span class="text-black-50">{{ __('partner.text_detail_register') }}</span></h6>
	        	</div>
	        	<div class="col-12 my-md-3 mb-2">
        			<div class="bg-circle float-left mr-2">2</div><h6 class="font-weight-normal ml-2 fontsize22 fontsize-sm-16 mt-md-0 mt-1"><span class="text-orange">{{ __('partner.text_title_send_document') }}</span> <span class="text-black-50">{{ __('partner.text_detail_send_document') }}</span></h6>
        		</div>
	        	<div class="col-12 mt-md-4 mb-md-3 my-2">
        			<div class="bg-circle float-left mr-2">3</div><h6 class="font-weight-normal ml-2 fontsize22 fontsize-sm-16"><span class="text-orange">{{ __('partner.text_title_sign_contract') }}</span> <span class="text-black-50">{{ __('partner.text_detail_sign_contract') }}</span></h6>
        		</div>
	        	<div class="col-12 my-md-3 mb-2">
        			<div class="bg-circle float-left mr-2">4</div><h6 class="font-weight-normal ml-2 fontsize22 fontsize-sm-16 mt-md-0 mt-1"><span class="text-orange">{{ __('partner.text_title_make_system') }}</span> <span class="text-black-50">{{ __('partner.text_detail_make_system') }}</span></h6>
        		</div>
	        	<div class="col-12 my-md-4 mt-2 mb-4">
        			<div class="bg-circle float-left mr-2">5</div><h6 class="font-weight-normal ml-2 fontsize22 fontsize-sm-16"><span class="text-orange">{{ __('partner.text_title_open_service') }}</span> <span class="text-black-50">{{ __('partner.text_detail_open_service') }}</span></h6>
        		</div>
	        </div>
        </div>
      	<div class="col-md-6 col-12 mb-5">
      		<div class="{{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'card-body box-shadow-gray rounded':'' }}">
      			<form id="frm-register-partner" action="{{ url('thankyou-partner-register/'.app()->getLocale()) }}" method="post">
      				{{ csrf_field() }}
      				<div class="row">      				
	      				<div class="col-12 mb-3"><h5 class="text-orange">{{ __('partner.title_key_data') }}</h5></div>
			          	<div class="form-group col-md-6">
			          		<label class="font-weight-500">{{ __('customer.text_name') }}<span class="text-orange">*</span></label>
			          		<input type="text" id="partner_name" name="partner_name" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_alert_message_name') }}">
			          	</div>
			          	<div class="form-group col-md-6">
			          		<label class="font-weight-500">{{ __('customer.text_lastname') }}<span class="text-orange">*</span></label>
			          		<input type="text" id="partner_lastname" name="partner_lastname" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_alert_message_lastname') }}">
			          	</div>
			          	<div class="form-group col-md-6">
			          		<label class="font-weight-500">{{ __('customer.text_phone') }}<span class="text-orange">*</span></label>
			          		<input type="text" id="partner_phone" name="partner_phone" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_alert_message_phone') }}">
			          	</div>
			          	<div class="form-group col-md-6">
			          		<label class="font-weight-500">{{ __('customer.text_email') }}<span class="text-orange">*</span></label>
			          		<input type="email" id="partner_email" name="partner_email" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_alert_message_email') }}">
			          	</div>
			          	<div class="form-group col-md-12">
			          		<label class="font-weight-500">{{ __('customer.text_career') }}<span class="text-orange">*</span></label>
			          		<input type="text" id="partner_career" name="partner_career" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_alert_message_career') }}">
			          	</div>
			          	<div class="form-group col-md-6">
			          		<label class="font-weight-500">{{ __('main.text_car_model') }}<span class="text-orange">*</span></label>
			          		<input type="text" id="partner_car_brand" name="partner_car_brand" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('partner.text_placeholder_text_car_model') }}">
			          	</div>
			          	<div class="form-group col-md-6">
			          		<label class="font-weight-500">{{ __('main.text_car_year') }}<span class="text-orange">*</span></label>
			          		<input type="text" id="partner_car_year" name="partner_car_year" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('partner.text_placeholder_text_car_year') }}">
			          	</div>
			          	<div class="form-group col-md-12">
			          		<label class="font-weight-500">{{ __('partner.text_place_for_rent') }}<span class="text-orange">*</span></label>
			          		<input type="text" id="partner_rental_address" name="partner_rental_address" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('partner.text_place_for_rent') }}">
			          	</div>
			          	<?php /*<div class="form-group col-md-12">
			          		<label class="font-weight-500">{{ __('partner.text_rental_format') }}<span class="text-orange">*</span></label>
			          		<select id="partner_rental_format" name="partner_rental_format" class="form-control" required>
			          			<option value="">{{ __('partner.text_placeholder_rental_format') }}</option>
			          			<option value="1">{{ __('partner.text_list_rental_format1') }}</option>
			          			<option value="2">{{ __('partner.text_list_rental_format2') }}</option>
			          		</select>
			          	</div>*/?>
			          	<div class="form-group col-md-6">
			          		<label class="font-weight-500">{{ __('partner.text_price_rental_day') }}<span class="text-orange">*</span></label>
			          		<input type="text" id="text_price_rental_day" name="price_rental_day" class="form-control rounded-0 input-border-buttom" required placeholder="Ex. 1000">
			          	</div><div class="form-group col-md-6">
			          		<label class="font-weight-500">{{ __('partner.text_price_rental_month') }}<span class="text-orange">*</span></label>
			          		<input type="text" id="text_price_rental_month" name="price_rental_month" class="form-control rounded-0 input-border-buttom" required placeholder="Ex. 10000">
			          	</div>
			          	<div class="form-group col-md-6">
			          		<label class="font-weight-500">{{ __('partner.text_use_car_often') }}<span class="text-orange">*</span></label>
			          		<select id="partner_use_car" name="partner_use_car" class="form-control" required>
			          			<option value="">{{ __('partner.text_placeholder_use_car_often') }}</option>
			          			<option value="1">{{ __('partner.text_list_use_car_often1') }}</option>
			          			<option value="2">{{ __('partner.text_list_use_car_often2') }}</option>
			          			<option value="3">{{ __('partner.text_list_use_car_often3') }}</option>
			          			<option value="4">{{ __('partner.text_list_use_car_often4') }}</option>
			          		</select>
			          	</div>
			          	<div class="form-group col-md-6">
			          		<label class="font-weight-500">{{ __('partner.text_purpose_rental') }}<span class="text-orange">*</span></label>
			          		<select id="partner_rental_purpose" name="partner_rental_purpose" class="form-control" required>
			          			<option value="">{{ __('partner.text_placeholder_purpose_rental') }}</option>
			          			<option value="1">{{ __('partner.text_list_purpose_rental1') }}</option>
			          			<option value="2">{{ __('partner.text_list_purpose_rental2') }}</option>
			          			<option value="3">{{ __('partner.text_list_purpose_rental3') }}</option>
			          			<option value="4">{{ __('partner.text_list_purpose_rental4') }}</option>
			          		</select>
		            	</div>
		            	<div class="form-group col-md-12">
			          		<label class="font-weight-500">{{ __('partner.text_experience_renting') }}<span class="text-orange">*</span></label>
			          		<select id="partner_experience_renting" name="partner_experience_renting" class="form-control" required>
			          			<option value="">{{ __('partner.text_experience_renting') }}</option>
			          			<option value="1">{{ __('partner.text_list_experience_renting1') }}</option>
			          			<option value="2">{{ __('partner.text_list_experience_renting2') }}</option>
			          		</select>
			          	</div>
		            	<div class="form-group col-md-12">
			          		<label class="font-weight-500">{{ __('partner.text_get_to_know') }}<span class="text-orange">*</span></label>
		            		<select id="partner_get_know" name="partner_get_know" class="form-control" required>
		            			<option value="">{{ __('partner.text_placeholder_get_to_know') }}</option>
			          			<option value="1">{{ __('partner.text_list_get_to_know1') }}</option>
			          			<option value="2">{{ __('partner.text_list_get_to_know2') }}</option>
			          			<option value="3">{{ __('partner.text_list_get_to_know3') }}</option>
			          			<option value="4">{{ __('partner.text_list_get_to_know4') }}</option>
			          			<option value="5">{{ __('partner.text_list_get_to_know5') }}</option>
			          			<option value="6">{{ __('partner.text_list_purpose_rental4') }}</option>
			          		</select>
			          	</div>
			          	<div class="form-group col-md-12 mt-3 text-center">
			          		<script src="https://www.google.com/recaptcha/api.js?render=6LeEpKUoAAAAAIlGsBQmZH8jvIKXT-be0LXxvjPC"></script>
	                    	<input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response" value="">
			          		<button type="submit" class="btn rounded-pill bg-color-gd-hover box-shadow-main text-white fontsize18 fontsize-lg-20 font-weight-500 btn-block"><i class="fa-regular fa-paper-plane mr-2"></i>{{ __('partner.text_send_data') }}</button>
			          	</div>
		        	</div>
		        </form>
	        </div>
        </div>      
    </div>
</section>
@endsection