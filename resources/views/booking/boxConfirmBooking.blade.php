@php
$daily_price_date = (isset($data['booking']->date_price))?json_decode($data['booking']->date_price):'';
$weekly_price_date = (isset($data['booking']->week_price))?json_decode($data['booking']->week_price):'';
$monthly_price_date = (isset($data['booking']->monthly_price))?json_decode($data['booking']->monthly_price):'';
$monthly_all_price = (isset($monthly_price_date)&&$monthly_price_date)?$monthly_price_date->monthly_price:0;
$weekly_all_price = (isset($weekly_price_date)&&$weekly_price_date)?$weekly_price_date->week_price:0;
$total_daily_price = 0;

if(isset($daily_price_date)&&$daily_price_date)
{
	foreach($daily_price_date as $item)
		 	$total_daily_price += $item->price;
}
$total_all_price = $monthly_all_price+$weekly_all_price+$total_daily_price;
$total_ot_price = $data['booking']->pickup_ot + $data['booking']->return_ot;
$total_location_carfee = $data['booking']->pickup_carfee + $data['booking']->return_carfee;
$baby_seat = json_decode($data['booking']->baby_seat);
$insurance = json_decode($data['booking']->insurance);
@endphp
@if((new \Jenssegers\Agent\Agent())->isDesktop())
<div class="col-12 my-5 p-5 bg-white box-shadow-main">
	<div class="row">
  	<div class="col-12 col-lg-6 mx-0">
  		<h4 class="col-12 px-0 break-border-bottom font-weight-500">
  			{{ __('booking.title_booking_detail') }} <span class="text-orange">#{{ $data['booking']->booking_code }}</span> 
	  		@if($data['booking']->booking_status==1)
	  		<span class="badge badge-pill badge-warning font-weight-500">{{ __('customer.text_pending_payment') }}</span>
	  		@elseif($data['booking']->booking_status==2)
	  		<span class="badge badge-pill badge-success font-weight-500">{{ __('customer.text_payment_success') }}</span>
	  		@elseif($data['booking']->booking_status==0)
	  		<span class="badge badge-pill badge-danger font-weight-500">{{ __('customer.text_cancel_booking') }}</span>
	  		@endif
  		</h4>
  		<h4>{{ $data['booking']->car_title }} {{ $data['booking']->car_model_title }} <span class="text-orange fontsize16">({{ $data['booking']->car_generation }})</span></h4>
  		<div class="col-12 px-0 mt-4">
      	<i class="fa-solid fa-location-dot text-orange mr-2"></i><span class="font-weight-500">{{ __('main.pickup_location') }} : </span>
      	@if(app()->getLocale()=='th')
      		{{ $data['booking']->pickup_location }}
      	@elseif(app()->getLocale()=='en')
      		{{ $data['booking']->pickup_location_en }}
      	@else
      		{{ $data['booking']->pickup_location_cn }}
      	@endif
  		</div>
  		<div class="col-12 px-0">
      	<i class="fa-solid fa-clock text-orange mr-2"></i><span class="font-weight-500">{{ __('main.pickup_time') }} : </span>
      	@if(app()->getLocale()=='th')
	        {{ \App\Helpers\GlobalHelper::displayDateFormatTh($data['booking']->pickup_date) }} เวลา {{ date('H:i', strtotime($data['booking']->pickup_time)) }} น.
	      @else
	        {{ date('d M Y', strtotime($data['booking']->pickup_date)).', '.date('H:i A', strtotime($data['booking']->pickup_time)) }}
	      @endif
  		</div>
  		<div class="col-12 px-0 mt-4">
      	<i class="fa-solid fa-location-dot text-orange mr-2"></i><span class="font-weight-500">{{ __('main.dropoff_location') }} : </span>
      	@if(app()->getLocale()=='th')
      		{{ $data['booking']->return_location }}
      	@elseif(app()->getLocale()=='en')
      		{{ $data['booking']->return_location_en }}
      	@else
      		{{ $data['booking']->return_location_cn }}
      	@endif
  		</div>
  		<div class="col-12 px-0">
      	<i class="fa-solid fa-clock text-orange mr-2"></i><span class="font-weight-500">{{ __('main.dropoff_time') }} : </span>
      	@if(app()->getLocale()=='th')
	        {{ \App\Helpers\GlobalHelper::displayDateFormatTh($data['booking']->return_date) }} เวลา {{ date('H:i', strtotime($data['booking']->return_time)) }} น.
	      @else
	        {{ date('d M Y', strtotime($data['booking']->return_date)).', '.date('H:i A', strtotime($data['booking']->return_time)) }}
	      @endif
  		</div>
  	</div>
    <div class="col-12 col-lg-6" >
       <img src="{{ url('public/'.$data['booking']->car_image) }}" class="w-100 car-bg-cart">
    </div>
	</div>

	<div class="row mt-4 mx-0">
	  <div class="col-12 col-lg-6 pr-lg-3 px-0">
	    <h5 class="break-border-bottom">{{ __('booking.title_booking_driver') }}</h5>
	    <div class="col-12 my-3 px-0"><b>{{ __('customer.text_name') }}-{{ __('customer.text_lastname') }} :</b> {{ $data['booking']->name }} {{ $data['booking']->lastname }}</div>
	    <div class="col-12 my-3 px-0"><b>{{ __('customer.text_driver_license_number') }} :</b> {{ $data['booking']->driver_license?$data['booking']->driver_license:'-' }}</div>
	    <div class="col-12 my-3 px-0"><b>{{ __('customer.text_email') }} :</b> {{ $data['booking']->email?$data['booking']->email:'-' }}</div>
	    <div class="col-12 my-3 px-0"><b>{{ __('customer.text_phone') }} :</b> {{ $data['booking']->phone?$data['booking']->phone:'-' }}</div>
	    <div class="col-12 my-3 px-0"><b>{{ __('booking.text_note') }} :</b> {{ $data['booking']->remark?$data['booking']->remark:'-' }}</div>
	    @if($data['booking']->get_tax)
	    @php $tax_info = json_decode($data['booking']->tax_info) @endphp
	    <h5 class="break-border-bottom">{{ __('customer.text_title_tax_invoice') }}</h5>
	    <div class="col-12 my-3 px-0"><b>{{ __('customer.text_tax_id_card') }} :</b> {{ $tax_info->tax_id_card?$tax_info->tax_id_card:'-' }}</div>
	    <div class="col-12 my-3 px-0"><b>{{ __('customer.text_tax_company') }} :</b> {{ $tax_info->tax_company_name?$tax_info->tax_company_name:'-' }}</div>
	    <div class="col-12 my-3 px-0"><b>{{ __('customer.text_tax_branch_company') }} :</b> {{ $tax_info->tax_company_branch?$tax_info->tax_company_branch:'-' }}</div>
	    <div class="col-12 my-3 px-0"><b>{{ __('customer.text_addres') }} :</b> {{ __('customer.text_address_no') }} {{ $tax_info->address_no?$tax_info->address_no:'-' }} {{ __('customer.text_address_moo') }} {{ $tax_info->address_moo?$tax_info->address_moo:'-' }} {{ __('customer.text_address_village_building') }} {{ $tax_info->address_place?$tax_info->address_place:'-' }} {{ __('customer.text_address_soi') }} {{ $tax_info->address_soi?$tax_info->address_soi:'-' }} {{ __('customer.text_address_road') }} {{ $tax_info->address_road?$tax_info->address_road:'-' }} {{ __('customer.text_address_tumbon') }} {{ isset($data['booking']->tax_district_name_th)?$data['booking']->tax_district_name_th:'-' }} {{ __('customer.text_address_amphur') }} {{ isset($data['booking']->tax_amphur_name_th)?$data['booking']->tax_amphur_name_th:'-' }} {{ __('customer.text_address_province') }} {{ isset($data['booking']->tax_province_name_th)?$data['booking']->tax_province_name_th:'-' }} {{ __('customer.text_address_zipcode') }} {{ $tax_info->zip_code?$tax_info->zip_code:'-' }}</div>
	    @endif
	    <div class="col-12 px-0 mt-4 py-4 border-y-dot">
	      <h5 class="font-weight-normal"><b>{{ __('booking.title_booking_payment_method') }} :</b> {{ __('booking.title_booking_transfer_payment') }}</h5>
	    </div>
      <div class="col-12 px-0 mt-4">
        @if(app()->getLocale()=='th')
		    <h5>{{ __('rental_document.text_employee') }}</h5>
		    <ul class="pl-3" style="list-style: none;">
		      <li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_thai_national_identification_card_22') }}</li>
		      <li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_driver_license_proof') }}</li>
		      <li><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_employee2') }}</li>
		    </ul>
		    @else
		    <h5>For Traveler</h5>
		    <ul class="pl-3" style="list-style: none;">
		      <li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> Thai National Identification Card (Must present original proof on agreement date)</li>
		      <li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> Driver License (Must present original proof on agreement date)</li>
		      <li><i class="fa-solid fa-circle-check text-orange"></i> Flight Ticket Round Trip</li>
		    </ul>
		    @endif
      </div>
	  </div>

    <div class="col-12 col-lg-6  pl-lg-3 px-0 pr-0 border-dashed-lg-left">
    	<div class="row">
				<div class="col-12 py-2"><h5 class="break-border-bottom">{{ __('booking.text_title_car_price') }}</h5></div>
				@if(isset($monthly_price_date)&&$monthly_price_date)
					<div class="col-8">{{ __('booking.text_rental_rate') }} {{ $data['booking']->month_rent }} {{ (app()->getLocale()=='th')?'':(($data['booking']->month_rent>1)?'s':'') }}</div>
					<div class="col-4 text-right">฿ {{ number_format($monthly_price_date->monthly_price,2) }}</div>
					@if($data['booking']->month_rent>1)
		      <div class="box-price mt-2 w-100">
						<div class="col-12 show_car_price_month">
							<a data-toggle="collapse" href="#show_car_price_month" role="button">
						  	<div class="show-price-header bg-light border text-orange">
						    	<span class="px-2 fontsize12">+ {{ __('booking.text_view_price') }}</span>
						    	<span class="icon-show-price float-right p-2 fontsize10"><i class="fa-solid price_rent-fa-angle-down "></i></span>
						  	</div>
							</a>
						</div>
        		<div class="col-12 fontsize12 collapse" id="show_car_price_month">
            	<div class="col-12 card card-body p-2 car_price_date rounded-0 border-top-0">
              	@php $monthly_price_data = json_decode($monthly_price_date->monthly_price_data); @endphp
                @if(isset($monthly_price_data)&&$monthly_price_data)
                	@php $row = 1; @endphp
                	@foreach($monthly_price_data as $num_month => $item)
                  <div class="row">
                    	<div class="col-7 col-sm-8">
                    		@if(app()->getLocale()=='cn')
                          {{ $num_month }}{{ __('booking.text_month_no') }}
                        @else
                    			{{ __('booking.text_month_no') }} {{ $num_month }}
                    		@endif
                    	</div>
                    	<div class="col-5 col-sm-4 text-right">฿ {{ (session()->has('customer')&&$item->member_price)?number_format($item->member_price,2):number_format($item->price,2) }}</div>
                  </div>
                	@if($row<$data['booking']->month_rent)
                  	<div class="border-top w-100 my-1"></div>
                	@endif
                  @php $row++; @endphp
                	@endforeach
              	@endif
           	 </div>
        		</div>
        	</div>
      	@endif
    	@endif
    	
    	@if(isset($weekly_price_date)&&$weekly_price_date)
      	@if(isset($monthly_price_date)&&$monthly_price_date)
      	<div class="w-100 my-2 mx-3 border-top-dot"></div>
      	@endif
      	<div class="col-8">
      		@if(app()->getLocale()=='cn')
          	对于{{ $data['car_price']->booking_info->total_week }}{{ __('main.text_week') }}租金
	        @else
	          {{ __('booking.text_rental_rate') }} {{ $data['booking']->week_rent }} {{ __('main.text_week') }}{{ (app()->getLocale()=='th')?'':(($data['booking']->week_rent>1)?'s':'') }}
	        @endif
      		</div>
				<div class="col-4 text-right">฿ {{ number_format($weekly_price_date->week_price,2) }}</div>

				@if($data['booking']->week_rent>1)
				<div class="box-price mt-2 w-100">
					<div class="col-12 show_car_price_week">
					  <a data-toggle="collapse" href="#show_car_price_week" role="button">
					    <div class="show-price-header bg-light border text-orange">
					      <span class="px-2 fontsize12">+ {{ __('booking.text_view_price') }}</span>
					      <span class="icon-show-price float-right p-2 fontsize10"><i class="fa-solid price_rent-fa-angle-down "></i></span>
					    </div>
					  </a>
					</div>
					<div class="col-12 fontsize12 collapse" id="show_car_price_week">
					    <div class="col-12 card card-body p-2 car_price_date rounded-0 border-top-0">
					    	@php $week_price_data = json_decode($weekly_price_date->week_price_data); @endphp
					      	@if(isset($week_price_data)&&$week_price_data)
						        @php $row = 1; @endphp
						        @foreach($week_price_data as $num_week => $item)
						          	<div class="row">
						            	<div class="col-7 col-sm-8">
						            		@if(app()->getLocale()=='cn')
			                        {{ $num_week }}{{ __('booking.text_week_no') }}
			                      @else
						            			{{ __('booking.text_week_no') }} {{ $num_week }}
						            		@endif
						            	</div>
						            	<div class="col-5 col-sm-4 text-right">฿ {{ (session()->has('customer')&&$item->member_price)?number_format($item->member_price,2):number_format($item->price,2) }}</div>
						          	</div>
						          	@if($row<$data['booking']->week_rent)
						            <div class="border-top w-100 my-1"></div>
						          	@endif
						          	@php $row++; @endphp
					        	@endforeach
					      	@endif
					    </div>
					</div>
				</div>
				@endif
	    @endif
	
			@if(isset($daily_price_date)&&$daily_price_date)
				@if( (isset($weekly_price_date)&&$weekly_price_date)||(isset($monthly_price_date)&&$monthly_price_date) )
			    <div class="w-100 my-2 mx-3 border-top-dot"></div>
			   @endif
			    <div class="col-8">
			    	@if(app()->getLocale()=='cn')
			    		对于{{ $data['booking']->day_rent }}{{ __('main.text_day') }}租金
			    	@else
			    		{{ __('booking.text_rental_rate') }} {{ $data['booking']->day_rent }} {{ __('main.text_day') }}{{ (app()->getLocale()=='th')?'':(($data['booking']->day_rent>1)?'s':'') }}
			    	@endif
			    <?php /*@if($data['booking']->is_price_member)
			    	<span class="text-orange fontsize12">({{ __('main.text_member_price') }})</span>
			    @endif
			    */?>
			    </div>
					<div class="col-4 text-right">฿ {{ number_format($total_daily_price,2) }}</div>

					@if($data['booking']->day_rent>1)
					<div class="box-price mt-2 w-100">
						<div class="col-12 show_car_price">
						  	<a data-toggle="collapse" href="#show_car_price" role="button">
							    <div class="show-price-header bg-light border text-orange">
							      	<span class="px-2 fontsize12">+ {{ __('booking.text_view_price') }}</span>
							      	<span class="icon-show-price float-right p-2 fontsize10"><i class="fa-solid price_rent-fa-angle-down "></i></span>
							    </div>
						  	</a>
						</div>
						<div class="col-12 show_car_price fontsize12 collapse" id="show_car_price">
					    	<div class="col-12 card card-body p-2 car_price_date rounded-0 border-top-0">
							@if(isset($daily_price_date)&&$daily_price_date)
								@php $row = 1; @endphp
								@foreach($daily_price_date as $date => $item)
								<div class="row">
									<div class="col-7 col-sm-8">
									@if(app()->getLocale()=='th')
                    {{ \App\Helpers\GlobalHelper::displayDateFormatTh($date) }} {{ $item->title }}
                  @else
                    {{ date('d M Y', strtotime($date))}} {{ ($item->title)?'Holiday':'' }}
                  @endif
									</div>
									<div class="col-5 col-sm-4 text-right">฿ {{ number_format($item->price,2) }}</div>
								</div>
								@if($row<$data['booking']->day_rent)
								<div class="border-top w-100 my-1"></div>
								@endif
								@php $row++ @endphp
								@endforeach
							@endif
					    	</div>
						</div>
					</div>
					@endif
				@endif
				<div class="w-100 my-2 mx-3 border-top-dot"></div>
				<div class="col-8">{{ __('booking.text_overtime_rate') }} {{ $data['booking']->overtime }} {{ __('main.text_hours') }}{{ (app()->getLocale()=='th')?'':(($data['booking']->overtime>1)?'s':'') }}<br><span class="text-orange fontsize12">({{ __('booking.text_overtime_remark') }})</span></div>
				<div class="col-4 text-right">฿ {{ number_format($data['booking']->overtime_price,2) }}</div>
				<div class="w-100 my-2 mx-3 border-top-dot"></div>
				<div class="col-8">{{ __('booking.text_out_of_business_hours') }} <span class="text-orange fontsize12">(08.00 - 20.00 น.)</span></div>
				<div class="col-4 text-right">฿ {{ number_format($total_ot_price,2)}}</div>
				@if($total_ot_price)
				<div class="box-price mt-2 w-100">
					<div class="col-12 show_car_price">
					  <a data-toggle="collapse" href="#show_ot_price" role="button" class="collapsed show_ot_price">
					    <div class="show-price-header bg-light border text-orange">
					      	<span class="px-2 fontsize12">+ {{ __('booking.text_view_out_of_business_hours') }}</span>
					      	<span class="icon-show-price float-right p-2 fontsize10"><i class="fa-solid out_time-fa-angle-down"></i></span>
					    </div>
					  </a>
					</div>
					<div class="col-12 show_ot_price fontsize12 collapse" id="show_ot_price">
					    <div class="col-12 card card-body p-2 car_price_date rounded-0 border-top-0">
					    	@if($data['booking']->pickup_ot)
					    		@php
	                $pickup_ot_text = '';
	                if((strtotime($data['booking']->pickup_time)>=strtotime('00:30'))&&(strtotime($data['booking']->pickup_time)<=strtotime('07:30')))
	                {
	                    $pickup_ot_text = (app()->getLocale()=='th')?'รับรถ : ค่าบริการนอกเวลา 24.00 - 08.00 น.':'Pick-up : Out of business hours rate between 24.00 a.m. - 08.00 a.m.';
	                }
	                else
	                if((strtotime($data['booking']->pickup_time)>=strtotime('20:30'))&&(strtotime($data['booking']->pickup_time)<=strtotime('23:30')))
	                {
	                    $pickup_ot_text = (app()->getLocale()=='th')?'รับรถ : ค่าบริการนอกเวลา 20.00 - 23.59 น.':'Pick-up : Out of business hours rate between 20.00 p.m. - 23.59 p.m.';
	                }
	                @endphp
				            <div class="row">              
				              	<div class="col-7 col-sm-8">{{ $pickup_ot_text }}</div>
				              	<div class="col-5 col-sm-4 text-right">฿ {{ number_format($data['booking']->pickup_ot,2) }}</div>
				            </div>
				            @endif

				            @if($data['booking']->return_ot)
				            	@php
			                $return_ot_text = '';
			                if((strtotime($data['booking']->return_time)>=strtotime('00:30'))&&(strtotime($data['booking']->return_time)<=strtotime('07:30')))
			                {
			                    $return_ot_text = (app()->getLocale()=='th')?'คืนรถ : ค่าบริการนอกเวลา 24.00 - 08.00 น.':'Drop-off : Out of business hours rate between 24.00 a.m. - 08.00 a.m.';
			                }
			                else
			                if((strtotime($data['booking']->return_time)>=strtotime('20:30'))&&(strtotime($data['booking']->return_time)<=strtotime('23:30')))
			                {
			                    $return_ot_text = (app()->getLocale()=='th')?'คืนรถ : ค่าบริการนอกเวลา 20.00 - 23.59 น.':'Drop-off : Out of business hours rate between 20.00 p.m. - 23.59 p.m.';
			                }
			                @endphp
				            <div class="row">              
				              <div class="col-7 col-sm-8">{{ $return_ot_text }}</div>
				              <div class="col-5 col-sm-4 text-right">฿ {{ number_format($data['booking']->return_ot,2) }}</div>
				            </div>
				            @endif
					    </div>
					</div>
				</div>
				@endif
		    <div class="w-100 my-2 mx-3 border-top-dot"></div>
		    <div class="col-8">{{ __('booking.text_return_other_branch') }}</div>
		    <div class="col-4 text-right">฿ {{ number_format($data['booking']->return_other_branch_price, 2) }}</div>
				<div class="w-100 my-2 mx-3 border-top-dot"></div>
				<div class="col-8">{{ __('booking.text_delivery_fee') }}</div>
				<div class="col-4 text-right">฿ {{ number_format($total_location_carfee,2) }}</div>
				@if($total_location_carfee)
				<div class="box-price mt-2 w-100">
					<div class="col-12 show_car_fee_price">
					  	<a data-toggle="collapse" href="#show_car_fee_price" role="button" class="collapsed show_car_fee_price">
					    <div class="show-price-header bg-light border text-orange">
					      	<span class="px-2 fontsize12">+ {{ __('booking.text_view_delivery_fee') }}</span>
					      	<span class="icon-show-price float-right p-2 fontsize10"><i class="fa-solid course-fa-angle-down"></i></span>
					    </div>
					  	</a>
					</div>
					<div class="col-12 show_car_fee_price fontsize12 collapse" id="show_car_fee_price">
					    <div class="col-12 card card-body p-2 car_price_date rounded-0 border-top-0">
					      	<div class="row">
				              	<div class="col-7 col-sm-8">{{ __('booking.text_view_pickup_delivery_fee') }}</div>
				              	<div class="col-5 col-sm-4 text-right">฿ {{ number_format($data['booking']->pickup_carfee,2) }}</div>
				            </div>
				            <div class="border-top w-100 my-1"></div>
				            <div class="row">
				              	<div class="col-7 col-sm-8">{{ __('booking.text_view_drop_off_delivery_fee') }}</div>
				              	<div class="col-5 col-sm-4 text-right">฿ {{ number_format($data['booking']->return_carfee,2) }}</div>
				            </div>
					    </div>
					</div>
				</div>
				@endif
				<div class="w-100 my-2 mx-3 border-top-dot"></div>
				<div class="col-12 py-2"><h6 class="m-0 font-weight-bold text-orange ">{{ __('booking.text_accessories') }}</h6></div>
				<div class="col-8 mb-2">BABY SEAT <span class="text-orange fontsize12">{{ $baby_seat->baby_seat_no?'('.$baby_seat->baby_seat_no.__('booking.text_each').')':'' }}</span></div>
				<div class="col-4 mb-2 text-right">฿ {{ number_format((int)$baby_seat->baby_seat_price,2) }}</div>
				<div class="col-8">{{ __('booking.text_insurance_sldw') }}</div>
				<div class="col-4 text-right">฿ {{ number_format((int)$insurance->insurance_price,2) }}</div>
				@if(isset($data['booking']->booking_promotion)&&$data['booking']->booking_promotion)
				<div class="w-100 my-2 mx-3 border-top-dot"></div>
				<div class="col-12 py-2"><h6 class="m-0 font-weight-bold text-orange">{{ __('main.title_coupon_discount') }}</h6></div>
				<div class="col-8 ">{{ $data['booking']->booking_promotion->promotion_title }}</div>
				<div class="col-4 text-right text-danger">฿ -{{ number_format($data['booking']->discount_price,2) }}</div>
				@elseif(isset($data['booking']->booking_reward)&&$data['booking']->booking_reward)
				<div class="w-100 my-2 mx-3 border-top-dot"></div>
				<div class="col-12 py-2"><h6 class="m-0 font-weight-bold text-orange">{{ __('main.title_coupon_discount') }}</h6></div>
				<div class="col-8 ">{{ $data['booking']->booking_reward->reward_title }}</div>
				<div class="col-4 text-right text-danger">฿ -{{ number_format($data['booking']->discount_price,2) }}</div>
				@endif
				<div class="w-100 my-2 mx-3 border-top-dot"></div>
				<div class="col-8">{{ __('booking.text_vat') }}</div>
				<div class="col-4 text-right">฿ {{ number_format($data['booking']->vat,2) }}</div>
				<div class="w-100 my-2 mx-3 border-top-dot"></div>
				<div class="col-8">{{ __('booking.text_insurance_deposit') }}</div>
				<div class="col-4 text-right">฿ {{ number_format($data['booking']->damage_insurance_price,2) }}</div>
				<div class="col-12">
					<div class="p-1 fontsize12 text-orange bg-light border rounded">{{ __('booking.text_remark_insurance_deposit') }}</div>
				</div>
				<div class="w-100 my-4 mx-3 border-top-double"></div>
				<div class="col-7"><h4 class="text-orange">{{ __('booking.text_total_price') }} <span class="text-dark fontsize12">({{ __('booking.text_net_price') }})</span></h4></div>
				<div class="col-5 text-right"><h4>฿ {{ number_format($data['booking']->total_price,2) }}</h4></div>
			</div>
		</div>
	</div>
</div>
@else
<div class="col-12 px-0 m-0 booking-bg"></div>
<div class="col-12 pt-4 text-center">
	<img src="{{ url('public/'.$data['booking']->car_image) }}" class="booking-img">
</div>
<div class="col-12 bg-white box-shadow-gray booking-content">
  <div class="row pt-5">
    <div class="col-12">
    	<h5 class="font-weight-500 break-border-bottom">
    		{{ __('booking.title_booking_detail') }} <span class="text-orange">#{{ $data['booking']->booking_code }}</span>
	    	@if($data['booking']->booking_status==1)
	  		<span class="badge badge-pill badge-warning font-weight-500">{{ __('customer.text_pending_payment') }}</span>
	  		@elseif($data['booking']->booking_status==2)
	  		<span class="badge badge-pill badge-success font-weight-500">{{ __('customer.text_payment_success') }}</span>
	  		@elseif($data['booking']->booking_status==0)
	  		<span class="badge badge-pill badge-danger font-weight-500">{{ __('customer.text_cancel_booking') }}</span>
	  		@endif
  		</h5>
    </div>
    <div class="col-12"><h5>{{ $data['booking']->car_title }} {{ $data['booking']->car_model_title }} <span class="text-orange fontsize14">({{ $data['booking']->car_generation }})</span></h5></div>
    <div class="col-12">
    	<i class="fa-solid fa-location-dot text-orange mr-2"></i><span class="font-weight-500">{{ __('main.pickup_location') }} : </span>{{ $data['booking']->pickup_location }}
		</div>
		<div class="col-12">
    	<i class="fa-solid fa-clock text-orange mr-2"></i><span class="font-weight-500">{{ __('main.pickup_time') }} : </span>
    	@if(app()->getLocale()=='th')
        {{ \App\Helpers\GlobalHelper::displayDateFormatTh($data['booking']->pickup_date) }} เวลา {{ date('H:i', strtotime($data['booking']->pickup_time)) }} น.
      @else
        {{ date('d M Y', strtotime($data['booking']->pickup_date)).', '.date('H:i A', strtotime($data['booking']->pickup_time)) }}
      @endif
		</div>
		<div class="col-12">
    	<i class="fa-solid fa-location-dot text-orange mr-2"></i><span class="font-weight-500">{{ __('main.dropoff_location') }} : </span>{{ $data['booking']->return_location }}
		</div>
		<div class="col-12">
    	<i class="fa-solid fa-clock text-orange mr-2"></i><span class="font-weight-500">{{ __('main.dropoff_time') }} : </span>
    	@if(app()->getLocale()=='th')
        {{ \App\Helpers\GlobalHelper::displayDateFormatTh($data['booking']->return_date) }} เวลา {{ date('H:i', strtotime($data['booking']->return_time)) }} น.
      @else
        {{ date('d M Y', strtotime($data['booking']->return_date)).', '.date('H:i A', strtotime($data['booking']->return_time)) }}
      @endif
		</div>
    <div class="w-100 my-2 mx-3 border-top-dot"></div>
    <div class="col-4 mt-5 text-center px-1">
	    <div class="booking-icon pt-2">
	      <img src="{{ url('public/assets/images/icon/car-price.png') }}" class="w-50">
	    </div>
	    <div class="rounded border">
	      <div class="pt-4 h-75">
	        <div class="mt-2 fontsize12">{{ __('booking.text_title_car_price') }}</div>
	        <div class="clearfix"></div>
        	<span class="fontsize10">&nbsp;</span>
	      </div>
	      <span class="fontsize14 font-weight-500">฿ {{ number_format($total_all_price,2) }}</span>
	    </div>
  	</div>
    <div class="col-4 mt-5 text-center px-1">
	    <div class="booking-icon pt-2">
	      <img src="{{ url('public/assets/images/icon/car-ovetime.png') }}" class="w-50">
	    </div>
	    <div class="rounded border">
	      <div class="pt-4 h-75">
	        <div class="mt-2 fontsize12">{{ __('booking.text_overtime_rate') }} {{ $data['booking']->overtime }} {{ __('main.text_hours') }}{{ (app()->getLocale()=='th')?'':(($data['booking']->overtime>1)?'s':'') }}</div>
	        <div class="clearfix"></div>
	        <span class="fontsize10 line-height-1-2">({{ __('booking.text_overtime_remark') }})</span>
	      </div>
	      <span class="fontsize14 font-weight-500">฿ {{ number_format($data['booking']->overtime_price,2) }}</span>
	    </div>
  	</div>
  	<div class="col-4 mt-5 text-center px-1">
	    <div class="booking-icon pt-2">
	      <img src="{{ url('public/assets/images/icon/location-car-fee.png') }}" class="w-75">
	    </div>
	    <div class="rounded border">
	      <div class="pt-4 h-75">
	        <div class="mt-2 fontsize12">{{ __('booking.text_delivery_fee') }}</div>
	        <div class="clearfix"></div>
        	<span class="fontsize10">&nbsp;</span>
	      </div>
	      <span class="fontsize14 font-weight-500">฿ {{ number_format($total_location_carfee,2) }}</span>
	    </div>
  	</div>
  	<div class="col-4 mt-5 text-center px-1">
	    <div class="booking-icon pt-2">
	      <img src="{{ url('public/assets/images/icon/overtime.png') }}" class="w-50">
	    </div>
	    <div class="rounded border">
	      <div class="pt-4 h-75">
	        <div class="mt-2 fontsize12">{{ __('booking.text_out_of_business_hours') }}</div>
	        <div class="clearfix"></div>
	        <span class="fontsize10">(8.00-20.00 น.)</span>
	      </div>
	      <span class="fontsize14 font-weight-500">฿ {{ number_format($total_ot_price,2) }}</span>
	    </div>
  	</div>
  	<div class="col-4 mt-5 text-center px-1">
	    <div class="booking-icon pt-2">
	      <img src="{{ url('public/assets/images/icon/babyseat.png') }}" class="w-50">
	    </div>
	    <div class="rounded border">
	      <div class="pt-4 h-75">
	        <div class="mt-2 fontsize12">BABY SEAT</div>
	        <div class="clearfix"></div>
        	<span class="fontsize10">&nbsp;</span>
	      </div>
	      <span class="fontsize14 font-weight-500">฿ {{ number_format((int)$baby_seat->baby_seat_price,2) }}</span>
	    </div>
  	</div>
  	<div class="col-4 mt-5 text-center px-1">
	    <div class="booking-icon pt-2">
	      <img src="{{ url('public/assets/images/icon/sldw.png') }}" class="w-50">
	    </div>
	    <div class="rounded border">
	      <div class="pt-4 h-75">
	        <div class="mt-2 fontsize12">{{ __('booking.text_insurance_sldw') }}</div>
	        <div class="clearfix"></div>
        	<span class="fontsize10">&nbsp;</span>
	      </div>
	      <span class="fontsize14 font-weight-500">฿ {{ number_format((int)$insurance->insurance_price,2) }}</span>
	    </div>
  	</div>
  	<div class="w-100 my-2 mx-3 border-top-dot"></div>
	  <div class="col-8 mt-2">{{ __('booking.text_return_other_branch') }}</div>
	  <div class="col-4 mt-2 text-right">฿ {{ number_format($data['booking']->return_other_branch_price, 2) }}</div>
  	@if(isset($data['booking']->booking_promotion)&&$data['booking']->booking_promotion)
		<div class="w-100 my-2 mx-3 border-top-dot"></div>
		<div class="col-12 mt-2"><h5 class="m-0 font-weight-bold text-orange">{{ __('main.title_coupon_discount') }}</h5></div>
		<div class="col-8 mt-2">{{ $data['booking']->booking_promotion->promotion_title }}</div>
		<div class="col-4 mt-2 text-right text-danger">฿ -{{ number_format($data['booking']->discount_price,2) }}</div>
		@endif
		@if(isset($data['booking']->booking_reward)&&$data['booking']->booking_reward)
		<div class="w-100 my-2 mx-3 border-top-dot"></div>
		<div class="col-12 mt-2"><h5 class="m-0 font-weight-bold text-orange">{{ __('main.title_coupon_discount') }}</h5></div>
		<div class="col-8 mt-2">{{ $data['booking']->booking_reward->reward_title }}</div>
		<div class="col-4 mt-2 text-right text-danger">฿ -{{ number_format($data['booking']->discount_price,2) }}</div>
		@endif
	  <div class="col-8 mt-2">{{ __('booking.text_vat') }}</div>
		<div class="col-4 mt-2 text-right">฿ {{ number_format($data['booking']->vat,2) }}</div>
		<div class="w-100 my-2 mx-3 border-top-dot"></div>
		<div class="col-8">{{ __('booking.text_insurance_deposit') }}</div>
		<div class="col-4 text-right">฿ {{ number_format($data['booking']->damage_insurance_price,2) }}</div>
		<div class="col-12 fontsize12 text-orange">
	    <div class="px-2 bg-light border rounded">{{ __('booking.text_remark_insurance_deposit') }}</div>
	  </div>
		<div class="w-100 my-4 mx-3 border-top-double"></div>
		<div class="col-6">
			<h4 class="text-orange">{{ __('booking.text_total_price') }}<div class="text-dark fontsize10">({{ __('booking.text_net_price') }})</div></h4>
		</div>
		<div class="col-6 text-right"><h4 class="text-orange text-total-price">฿ {{ number_format($data['booking']->total_price,2) }}</h4></div>
		<div class="col-12 mt-3"><h5 class="font-weight-500 break-border-bottom">{{ __('booking.title_booking_driver') }}</h5></div>
    <div class="col-12"><span class="font-weight-500">{{ __('customer.text_name') }}-{{ __('customer.text_lastname') }} :</span> {{ $data['booking']->name }} {{ $data['booking']->lastname }}</div>
    <div class="col-12"><span class="font-weight-500">{{ __('customer.text_driver_license_number') }} :</b> {{ $data['booking']->driver_license?$data['booking']->driver_license:'-' }}</div>
    <div class="col-12"><span class="font-weight-500">{{ __('customer.text_email') }} :</span> {{ $data['booking']->email?$data['booking']->email:'-' }}</div>
    <div class="col-12"><span class="font-weight-500">{{ __('customer.text_phone') }} :</span> {{ $data['booking']->phone?$data['booking']->phone:'-' }}</div>
    <div class="col-12"><span class="font-weight-500">{{ __('booking.text_note') }} :</span> {{ $data['booking']->remark?$data['booking']->remark:'-' }}</div>
    @if($data['booking']->get_tax)
    @php $tax_info = json_decode($data['booking']->tax_info) @endphp
    <div class="col-12 mt-3"><h5 class="font-weight-500 break-border-bottom">{{ __('customer.text_title_tax_invoice') }}</h5></div>
    <div class="col-12"><span class="font-weight-500">{{ __('customer.text_tax_id_card') }} :</span> {{ $tax_info->tax_id_card?$tax_info->tax_id_card:'-' }}</div>
    <div class="col-12"><span class="font-weight-500">{{ __('customer.text_tax_company') }} :</span> {{ $tax_info->tax_company_name?$tax_info->tax_company_name:'-' }}</div>
    <div class="col-12"><span class="font-weight-500">{{ __('customer.text_tax_branch_company') }} :</span> {{ $tax_info->tax_company_branch?$tax_info->tax_company_branch:'-' }}</div>
    <div class="col-12"><span class="font-weight-500">{{ __('customer.text_addres') }} :</span> {{ __('customer.text_address_no') }} {{ $tax_info->address_no?$tax_info->address_no:'-' }} {{ __('customer.text_address_moo') }} {{ $tax_info->address_moo?$tax_info->address_moo:'-' }} {{ __('customer.text_address_village_building') }} {{ $tax_info->address_place?$tax_info->address_place:'-' }} {{ __('customer.text_address_soi') }} {{ $tax_info->address_soi?$tax_info->address_soi:'-' }} {{ __('customer.text_address_road') }} {{ $tax_info->address_road?$tax_info->address_road:'-' }} {{ __('customer.text_address_tumbon') }} {{ (isset($data['booking']->tax_district_name_th)&&$data['booking']->tax_district_name_th)?$data['booking']->tax_district_name_th:'-' }} {{ __('customer.text_address_amphur') }} {{ (isset($data['booking']->tax_amphur_name_th)&&$data['booking']->tax_amphur_name_th)?$data['booking']->tax_amphur_name_th:'-' }} {{ __('customer.text_address_province') }} {{ (isset($data['booking']->tax_province_name_th)&&$data['booking']->tax_province_name_th)?$data['booking']->tax_province_name_th:'-' }} {{ __('customer.text_address_zipcode') }} {{ $tax_info->zip_code?$tax_info->zip_code:'-' }}</div>
    @endif
    <div class="w-100 my-4 mx-3 border-top-double"></div>
    <div class="col-12"><span class="font-weight-500">{{ __('booking.title_booking_payment_method') }} :</span> {{ __('booking.title_booking_transfer_payment') }}</div>
    <div class="col-12 py-3">
      <div class="col-12 pb-3 pl-0">
        <div class="fontsize14">{{ __('booking.text_thankyou_message') }}</div>
        <div class="text-orange">
          {{ __('booking.text_thankyou_message_2') }}
        </div>
      </div>
      <div class="col-12 pt-2 pb-3 bg-color-gd rounded border-0 text-white">
        <h6 class="mt-2 text-center">{{ __('booking.text_thankyou_message_3') }}</h6>
      </div>
    </div>	  
</div>
@endif