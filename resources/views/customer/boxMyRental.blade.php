@if((new \Jenssegers\Agent\Agent())->isDesktop())
	@if((count($data['history_booking'])>0)&&$data['history_booking'])
		@foreach($data['history_booking'] as $item)
		<div class="col-12 mb-4">
			<div class="py-1 px-3 bg-color-gd d-inline fontsize22 font-weight-500 text-white fix-tag-position">{{ $item['car_title'] }} {{ $item['car_model_title'] }} <span class="fontsize14">({{ $item['car_generation'] }})</span></div>
		  	<div class="row pl-0 pt-5 pb-3 mx-0 rounded border justify-content-between">
		        <div class="col-lg-3 pl-0 d-none d-lg-block">
		          	<img src="{{ url('public/'.$item['car_image']) }}" class="card-img-fix-result" alt="">
		        </div>
		        <div class="col-5 pr-0 d-lg-none">
		          	<img src="{{ url('public/'.$item['car_image']) }}" class="card-img-fix-result" alt="">
		        </div>
		        <div class="col-7 col-lg-5 px-lg-0 fontsize14 align-items-top">
		            <b>{{ __('booking.text_short_pick_up') }} : </b>{{ $item['pickup_location'] }}<br>
		            <i class="fa-solid fa-calendar-days mr-2 "></i>
		            @if(app()->getLocale()=='th')
						{{ \App\Helpers\GlobalHelper::displayDateFormatTh($item['pickup_date']) }},  {{ date('H:i', strtotime($item['pickup_time'])) }} น.
					@else
						{{ date('d M Y', strtotime($item['pickup_date'])).', '.date('H:i A', strtotime($item['pickup_time'])) }}
					@endif
		            <br>
		            <b>{{ __('booking.text_short_drop_off') }} : </b>{{ $item['return_location'] }}<br>
		            <i class="fa-solid fa-calendar-days mr-2 "></i>
		            @if(app()->getLocale()=='th')
						{{ \App\Helpers\GlobalHelper::displayDateFormatTh($item['return_date']) }},  {{ date('H:i', strtotime($item['return_time'])) }} น.
					@else
						{{ date('d M Y', strtotime($item['return_date'])).', '.date('H:i A', strtotime($item['return_time'])) }}
					@endif
		        </div>
		        <div class="col-5 col-lg-3 pl-0 pt-2 text-center align-items-top">
		          	<div class="col-12 px-0">
		            	<h5 class=" font-weight-bold text-orange">฿{{ number_format($item['total_price'],2)}}</h5>
	            		@if($item['booking_status']==0)
	            			<div class="cancel">{{ __('customer.text_cancel_booking') }}</div>
	            		@elseif($item['booking_status']==1)
	            			<div class="paying">{{ __('customer.text_pending_payment') }}</div>
	            		@elseif($item['booking_status']==2)
	            			<div class="sucsess">{{ __('customer.text_payment_success') }}</div>
	            			<div class="fontsize14">{{ number_format($item['point'],2)}} {{ __('customer.text_point') }}</div>
	            		@endif
		          	</div>
		        </div>
		  	</div>
		</div>
		@endforeach
		<div class="row justify-content-center my-4" style="display: grid;">{{ $data['total_booking']->links() }}</div>
	@else
	<div class="col-12 text-center my-4"><h3>{{ __('main.text_data_not_found') }}</h3></div>
	@endif
@else
	@if((count($data['history_booking'])>0)&&$data['history_booking'])
		@foreach($data['history_booking'] as $item)
		<div class="row pl-0 pt-3 pb-3 mx-0 mt-2 rounded border">
			<div class="col-7">
				<h4>{{ $item['car_title'] }}</h4>
				<h5>{{ $item['car_model_title'] }} <span class="fontsize14 text-orange">({{ $item['car_generation'] }})</span></h5>
			</div>
			<div class="col-5 text-center">
              <img src="{{ url('public/'.$item['car_image']) }}" class="pt-4 card-img-fix-result" style="position: unset;" title="{{ $item['car_title'] }} {{ $item['car_model_title'] }} ({{ $item['car_generation'] }})">
            </div>
            <div class="col-7">
            	<b>{{ __('booking.text_short_pick_up') }} : </b>{{ $item['pickup_location'] }}<br>
	            <i class="fa-solid fa-calendar-days mr-2 "></i>
	            @if(app()->getLocale()=='th')
					{{ \App\Helpers\GlobalHelper::displayDateFormatTh($item['pickup_date']) }},  {{ date('H:i', strtotime($item['pickup_time'])) }} น.
				@else
					{{ date('d M Y', strtotime($item['pickup_date'])).', '.date('H:i A', strtotime($item['pickup_time'])) }}
				@endif
	            <br>
	            <b>{{ __('booking.text_short_drop_off') }} : </b>{{ $item['return_location'] }}<br>
	            <i class="fa-solid fa-calendar-days mr-2 "></i>
	            @if(app()->getLocale()=='th')
					{{ \App\Helpers\GlobalHelper::displayDateFormatTh($item['return_date']) }},  {{ date('H:i', strtotime($item['return_time'])) }} น.
				@else
					{{ date('d M Y', strtotime($item['return_date'])).', '.date('H:i A', strtotime($item['return_time'])) }}
				@endif
            </div>
            <div class="col-5 text-center">
            	<h5 class=" font-weight-bold text-orange">฿{{ number_format($item['total_price'],2)}}</h5>
        		@if($item['booking_status']==0)
        			<div class="cancel">{{ __('customer.text_cancel_booking') }}</div>
        		@elseif($item['booking_status']==1)
        			<div class="paying">{{ __('customer.text_pending_payment') }}</div>
        		@elseif($item['booking_status']==2)
        			<div class="sucsess">{{ __('customer.text_payment_success') }}</div>
        			<div class="fontsize14">{{ number_format($item['point'],2)}} {{ __('customer.text_point') }}</div>
        		@endif
          	</div>
		</div>
		@endforeach
		<div class="row justify-content-center my-4" style="display: grid;">{{ $data['total_booking']->links() }}</div>
	@else
	<div class="col-12 text-center my-4"><h3>{{ __('main.text_data_not_found') }}</h3></div>
	@endif
@endif



