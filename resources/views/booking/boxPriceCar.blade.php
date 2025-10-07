@php
$is_booking = (isset($data['car_price']->booking_info->is_booking))?json_decode($data['car_price']->booking_info->is_booking):'0';

if(!$data['car_price']->booking_info->total_all_price)
  $is_booking = 0;

$total_holiday = 0;
$message_booking = (app()->getLocale()=='th')?$data['car_price']->booking_info->message_th:$data['car_price']->booking_info->message_en;

$weekly_price_date = (isset($data['car_price']->booking_info->weekly_price_date))?json_decode($data['car_price']->booking_info->weekly_price_date):'';
$weekly_price = (session()->has('customer'))?$data['car_price']->booking_info->weekly_member_price:$data['car_price']->booking_info->weekly_all_price;
$monthly_price_date = (isset($data['car_price']->booking_info->monthly_price_date))?json_decode($data['car_price']->booking_info->monthly_price_date):'';
$monthly_price = (session()->has('customer'))?$data['car_price']->booking_info->monthly_member_price:$data['car_price']->booking_info->monthly_all_price;
$daily_price_date = (isset($data['car_price']->booking_info->daily_price_date))?json_decode($data['car_price']->booking_info->daily_price_date):'';
$daily_price = (($data['car_price']->booking_info->total_day>1)||($weekly_price)||($monthly_price))?$data['car_price']->booking_info->daily_member_price:$data['car_price']->booking_info->daily_all_price;
$vat = (($data['car_price']->booking_info->total_day>1)||($weekly_price)||($monthly_price))?$data['car_price']->booking_info->vat_member_price:$data['car_price']->booking_info->vat_all_price;
$total_price = (($data['car_price']->booking_info->total_day>1)||($weekly_price)||($monthly_price))?$data['car_price']->booking_info->total_member_price:$data['car_price']->booking_info->total_all_price;

if($data['car_price']->booking_info->grace_period_hours>4)
{
  $daily_price = $data['car_price']->booking_info->daily_member_price;
  $grace_period_price = $data['car_price']->booking_info->grace_period_price_member;
  $vat = $data['car_price']->booking_info->vat_member_price;
  $total_price = $data['car_price']->booking_info->total_member_price;
}
else
  $grace_period_price = (($data['car_price']->booking_info->total_day>1)||($weekly_price)||($monthly_price))?$data['car_price']->booking_info->grace_period_price_member:$data['car_price']->booking_info->grace_period_price;

$total_car_price = $daily_price+$weekly_price+$monthly_price;
$total_ot_price = $data['car_price']->booking_info->pickup_ot_price + $data['car_price']->booking_info->return_ot_price;
$total_location_carfee = $data['car_price']->booking_info->pickup_location_carfee + $data['car_price']->booking_info->return_location_carfee;
@endphp

<?php /*
$vat = (session()->has('customer'))?$data['car_price']->booking_info->vat_member_price:$data['car_price']->booking_info->vat_all_price;
$daily_price = (session()->has('customer'))?$data['car_price']->booking_info->daily_member_price:$data['car_price']->booking_info->daily_all_price;
$total_price = (session()->has('customer'))?$data['car_price']->booking_info->total_member_price:$data['car_price']->booking_info->total_all_price;
*/?>
<script>
  gtag('event', 'conversion', {
      'send_to': 'AW-952315356/KeOpCObNkd8BENzbjMYD',
      'transaction_id': ''
  });
</script>
{{ csrf_field() }}
<input type="hidden" id="is_booking" value="{{ $is_booking }}">
<input type="hidden" name="is_member" value="{{ (session()->has('customer'))?1:0}}">
<input type="hidden" id="message" value="{{ $message_booking }}">
<input type="hidden" id="id_brand" name="id_brand" value="{{ $data['car_price']->booking_info->id_brand }}">
<input type="hidden" id="id_branch" name="id_branch" value="{{ $data['car_price']->booking_info->id_branch }}">
<input type="hidden" id="id_car_model" name="id_car_model" value="{{ $data['car_price']->booking_info->id_car_model }}">
<input type="hidden" id="id_car_model_year" name="id_car_model_year" value="{{ $data['car_price']->booking_info->id_car_model_year }}">
<input type="hidden" name="id_car_sub_model" value="{{ (isset($data['car_price']->booking_info->id_car_sub_model))?$data['car_price']->booking_info->id_car_sub_model:'' }}">
<input type="hidden" id="car_generation" name="car_generation" value="{{ $data['car_price']->booking_info->car_generation }}">
<input type="hidden" id="id_car_model_type" name="id_car_model_type" value="{{ $data['car_price']->booking_info->id_car_model_type }}">
<input type="hidden" name="car_image" value="{{ url('public/'.$data['car_price']->booking_info->car_model_year_image) }}">
<input type="hidden" name="id_car" value="{{ $data['car_price']->booking_info->id_car }}">
<input type="hidden" name="pickup_date" class="pickup_date" value="{{ $data['car_price']->booking_info->pickup_date }}">
<input type="hidden" name="pickup_time" class="pickup_time" value="{{ $data['car_price']->booking_info->pickup_time }}">
<input type="hidden" name="return_date" class="return_date" value="{{ $data['car_price']->booking_info->return_date }}">
<input type="hidden" name="return_time" class="return_time" value="{{ $data['car_price']->booking_info->return_time }}">
<input type="hidden" name="pickup_location" class="pickup_location_booking" value="{{ $data['car_price']->booking_info->id_pickup_location }}">
<input type="hidden" name="return_location" class="return_location_booking" value="{{ $data['car_price']->booking_info->id_return_location }}">
<input type="hidden" id="total_all_day" name="total_all_day" value="{{ $data['car_price']->booking_info->total_all_day }}">
<input type="hidden" id="total_week" name="total_week" value="{{ $data['car_price']->booking_info->total_week }}">
<input type="hidden" id="total_month" name="total_month" value="{{ $data['car_price']->booking_info->total_month }}">
<input type="hidden" name="total_day" class="total_day" value="{{ $data['car_price']->booking_info->total_day }}">
<input type="hidden" id="pickup_carfee" name="pickup_carfee" value="{{ $data['car_price']->booking_info->pickup_location_carfee }}">
<input type="hidden" id="return_carfee" name="return_carfee" value="{{ $data['car_price']->booking_info->return_location_carfee }}">
<input type="hidden" id="pickup_ot_price" name="pickup_ot_price" value="{{ $data['car_price']->booking_info->pickup_ot_price }}">
<input type="hidden" id="return_ot_price" name="return_ot_price" value="{{ $data['car_price']->booking_info->return_ot_price }}">
<input type="hidden" id="price" name="total_car_price" value="{{ $total_car_price }}">  
<input type="hidden" name="total_weekly_price" value="{{ $data['car_price']->booking_info->weekly_all_price }}">
<input type="hidden" name="total_monthly_price" value="{{ $data['car_price']->booking_info->monthly_all_price }}">
<input type="hidden" id="grace_period_hours" name="grace_period_hours" value="{{ $data['car_price']->booking_info->grace_period_hours }}">
<input type="hidden" id="grace_period_minutes" name="grace_period_minutes" value="{{ $data['car_price']->booking_info->grace_period_minutes }}">
<input type="hidden" id="grace_period_price" name="grace_period_price" value="{{ $grace_period_price }}">
<input type="hidden" id="baby_seat_no" name="baby_seat_no">
<input type="hidden" id="baby_seat_price" name="baby_seat_price">
<input type="hidden" id="baby_seat_day" name="baby_seat_day">
<input type="hidden" id="insurance_tpye" name="insurance_tpye">
<input type="hidden" id="insurance_price" name="insurance_price">
<input type="hidden" id="insurance_day" name="insurance_day">
<input type="hidden" id="is_use_code" name="is_use_code" value="0">
<input type="hidden" id="id_promotion" name="id_promotion">
<input type="hidden" id="id_customer_exchange" name="id_customer_exchange">
<input type="hidden" id="promotion_price" name="promotion_price">
<input type="hidden" id="promotion_type" name="promotion_type">
<input type="hidden" id="vat" name="vat" value="{{ $vat }}">
<input type="hidden" id="damage_insurance_price" name="damage_insurance_price" value="{{ $data['car_price']->booking_info->damage_insurance_price }}">
<input type="hidden" id="total_price" name="total_price" value="{{ $total_price }}">
<input type="hidden" id="return_other_branch_price" name="return_other_branch_price" value="{{ $data['car_price']->booking_info->return_other_branch_price }}">

@if((new \Jenssegers\Agent\Agent())->isDesktop())
<input type="hidden" name="page" value="step1">
<div class="rounded box-shadow-gray d-inline-block p-3">
  <div class="row">
    <h4 class="col-6 break-border-bottom">{{ __('booking.title_booking_detail') }}</h4>
    <div class="col-6 text-right">
      <button type="button" class="btn_edit_booking btn text-white bg-color-gd-hover border-0 rounded-pill px-3">{{ __('main.text_btn_edit') }}</button>
    </div>
    <div class="col-12">
      <i class="fa-solid fa-location-dot text-orange"></i> <b>{{ __('booking.text_short_pick_up') }} : </b>
      @if(app()->getLocale()=='th')
        {{ $data['car_price']->booking_info->pickup_location_title }}, 
        {{ \App\Helpers\GlobalHelper::displayDateFormatTh($data['car_price']->booking_info->pickup_date) }} เวลา {{ date('H:i', strtotime($data['car_price']->booking_info->pickup_time)) }} น.
      @else
        {{ $data['car_price']->booking_info->pickup_location_title_en }}, 
        {{ date('d M Y', strtotime($data['car_price']->booking_info->pickup_date)).', '.date('H:i A', strtotime($data['car_price']->booking_info->pickup_time)) }}
      @endif
    </div>
    <div class="col-12 py-2">
      <i class="fa-solid fa-location-dot text-orange"></i> <b>{{ __('booking.text_short_drop_off') }} : </b>
      @if(app()->getLocale()=='th')
        {{ $data['car_price']->booking_info->return_location_title }}, 
        {{  \App\Helpers\GlobalHelper::displayDateFormatTh($data['car_price']->booking_info->return_date) }} เวลา {{date('H:i', strtotime($data['car_price']->booking_info->return_time)) }} น.
      @else
        {{ $data['car_price']->booking_info->return_location_title_en }}, 
        {{ date('d M Y', strtotime($data['car_price']->booking_info->return_date)).', '.date('H:i A', strtotime($data['car_price']->booking_info->return_time)) }}
      @endif
    </div>
    <div class="w-100 my-2 mx-3 border-top-dot"></div>
    <div class="col-12 py-2"><h6 class="font-weight-bold text-orange">{{ __('booking.text_title_car_price') }}</h6></div>
    
    @if(isset($monthly_price_date)&&$monthly_price_date)
      <div class="col-8">
        @if(app()->getLocale()=='cn')
          对于{{ $data['car_price']->booking_info->total_month }}{{ __('main.text_month') }}租金
        @else
          {{ __('booking.text_rental_rate') }} {{ $data['car_price']->booking_info->total_month }} {{ __('main.text_month') }}{{ (app()->getLocale()=='th')?'':(($data['car_price']->booking_info->total_month>1)?'s':'') }} 
        @endif
      </div>
      <div class="col-4 text-right">฿ {{ number_format($data['car_price']->booking_info->monthly_all_price,2) }}</div>

      @if($data['car_price']->booking_info->total_month>1)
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
                @if(isset($monthly_price_date)&&$monthly_price_date)
                  @php $row = 1; @endphp
                  @foreach($monthly_price_date as $num_month => $item)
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
                    @if($row<$data['car_price']->booking_info->total_month)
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
          {{ __('booking.text_rental_rate') }} {{ $data['car_price']->booking_info->total_week }} {{ __('main.text_week') }}{{ (app()->getLocale()=='th')?'':(($data['car_price']->booking_info->total_week>1)?'s':'') }}
        @endif
      </div>
      <div class="col-4 text-right">฿ {{ number_format($data['car_price']->booking_info->weekly_all_price,2) }}</div>

      @if($data['car_price']->booking_info->total_week>1)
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
              @if(isset($weekly_price_date)&&$weekly_price_date)
                @php $row = 1; @endphp
                @foreach($weekly_price_date as $num_week => $item)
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
                  @if($row<$data['car_price']->booking_info->total_week)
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
          对于{{ $data['car_price']->booking_info->total_day }}{{ __('main.text_day') }}租金
        @else
        {{ __('booking.text_rental_rate') }} {{ $data['car_price']->booking_info->total_day }} {{ __('main.text_day') }}{{ (app()->getLocale()=='th')?'':(($data['car_price']->booking_info->total_day>1)?'s':'') }} 
        @endif 
        <?php /*@if(session()->has('customer'))
        <span class="text-orange fontsize12">({{ __('main.text_member_price') }})</span>
        @endif*/?>
      </div>
      <div class="col-4 text-right">฿ {{ number_format($daily_price,2) }}</div>
      @endif

      @if($data['car_price']->booking_info->total_day>1)
      <div class="box-price mt-2 w-100">
        <div class="col-12 show_car_price">
          <a data-toggle="collapse" href="#show_car_price" role="button" aria-expanded="true" aria-controls="collapseExample">
            <div class="show-price-header bg-light border text-orange">
              <span class="px-2 fontsize12">+ {{ __('booking.text_view_price') }}</span>
              <span class="icon-show-price float-right p-2 fontsize10"><i class="fa-solid price_rent-fa-angle-down "></i></span>
            </div>
          </a>
        </div>
        <div class="col-12 show_car_price fontsize12 collapse" id="show_car_price" style="">
            <div class="col-12 card card-body p-2 car_price_date rounded-0 border-top-0">
              @if(isset($daily_price_date)&&$daily_price_date)
                @php $row = 1; @endphp
                @foreach($daily_price_date as $date => $item)
                  <div class="row">
                    <div class="col-7 col-sm-8">
                      @php
                      if(($item->holiday==1)&&($item->car_price_type==1)&&($item->is_use_promotion==0))
                        $total_holiday++;
                      @endphp
                      @if(app()->getLocale()=='th')
                        {{ \App\Helpers\GlobalHelper::displayDateFormatTh($date) }} {{ $item->title }}
                      @else
                        {{ date('d M Y', strtotime($date))}} {{ ($item->title)?'Holiday':'' }}
                      @endif
                      </div>
                      <div class="col-5 col-sm-4 text-right">฿ {{ number_format($item->member_price,2) }}</div>
                    <?php /*<div class="col-5 col-sm-4 text-right">฿ {{ (session()->has('customer'))?number_format($item->member_price,2):number_format($item->price,2) }}</div>*/?>
                  </div>
                  @if($row<$data['car_price']->booking_info->total_day)
                    <div class="border-top w-100 my-1"></div>
                  @endif

                  @php $row++ @endphp
                @endforeach
              @endif
              <input type="hidden" id="total_holiday" value="{{ $total_holiday }}">
            </div>
        </div>
      </div>
    @endif
    <div class="w-100 my-2 mx-3 border-top-dot"></div>
    <div class="col-8">
      {{ __('booking.text_overtime_rate') }} {{ $data['car_price']->booking_info->grace_period_hours }} {{ __('main.text_hours') }}{{ (app()->getLocale()=='th')?'':(($data['car_price']->booking_info->grace_period_hours>1)?'s':'') }}<br>
      <span class="text-orange fontsize12">({{ __('booking.text_overtime_remark') }})</span>
    </div>
    <div class="col-4 text-right">฿ {{ number_format($grace_period_price, 2) }}</div>
    <div class="w-100 my-2 mx-3 border-top-dot"></div>
    <div class="col-8">{{ __('booking.text_out_of_business_hours') }} <span class="text-orange fontsize12">(08.00 - 20.00 น.)</span></div>
    <div class="col-4 text-right">฿ {{ number_format($total_ot_price,2)}}</div>

    @if($total_ot_price)
    <div class="box-price mt-2 w-100">
      <div class="col-12 show_ot">
        <a data-toggle="collapse" href="#show_ot_price" role="button" aria-expanded="false" aria-controls="collapseExample" class="collapsed show_ot_price">
          <div class="show-price-header bg-light border text-orange">
            <span class="px-2 fontsize12">+ {{ __('booking.text_view_out_of_business_hours') }}</span>
            <span class="icon-show-price float-right p-2 fontsize10"><i class="fa-solid out_time-fa-angle-down"></i></span>
          </div>
        </a>
      </div>
      <div class="col-12 fontsize12 collapse" id="show_ot_price">
          <div class="col-12 card card-body p-2 car_price_date rounded-0 border-top-0">
            @if($data['car_price']->booking_info->pickup_ot_price)
            <div class="row">              
              <div class="col-7 col-sm-8">
                @if(app()->getLocale()=='cn')
                  {{ $data['car_price']->booking_info->pickup_ot_text_cn }}
                @elseif(app()->getLocale()=='en')
                  {{ $data['car_price']->booking_info->pickup_ot_text_en }}
                @else
                  {{ $data['car_price']->booking_info->pickup_ot_text }}
                @endif
                </div>
              <div class="col-5 col-sm-4 text-right">฿ {{ number_format(($data['car_price']->booking_info->pickup_ot_price),2) }}</div>
            </div>
            @endif

            @if($data['car_price']->booking_info->return_ot_price)
            <div class="row">              
              <div class="col-7 col-sm-8">
                @if(app()->getLocale()=='cn')
                  {{ $data['car_price']->booking_info->return_ot_text_cn }}
                @elseif(app()->getLocale()=='en')
                  {{ $data['car_price']->booking_info->return_ot_text_en }}
                @else
                  {{ $data['car_price']->booking_info->return_ot_text }}
                @endif
              </div>
              <div class="col-5 col-sm-4 text-right">฿ {{ number_format(($data['car_price']->booking_info->return_ot_price),2) }}</div>
            </div>
            @endif
          </div>
      </div>
    </div>
    @endif
    <div class="w-100 my-2 mx-3 border-top-dot"></div>
    <div class="col-8">{{ __('booking.text_return_other_branch') }}</div>
    <div class="col-4 text-right">฿ {{ number_format($data['car_price']->booking_info->return_other_branch_price, 2) }}</div>
    <div class="w-100 my-2 mx-3 border-top-dot"></div>
    <div class="col-8">{{ __('booking.text_delivery_fee') }}</div>
    <div class="col-4 text-right">฿ {{ number_format($total_location_carfee,2) }}</div>
    @if($total_location_carfee)
    <div class="box-price mt-2 w-100">
      <div class="col-12 show_car_fee_price">
        <a data-toggle="collapse" href="#show_car_fee_price" role="button" aria-expanded="false" aria-controls="collapseExample" class="collapsed show_car_fee_price">
          <div class="show-price-header bg-light border text-orange">
            <span class="px-2 fontsize12">+ {{ __('booking.text_view_delivery_fee') }}</span>
            <span class="icon-show-price float-right p-2 fontsize10"><i class="fa-solid course-fa-angle-down"></i></span>
          </div>
        </a>
      </div>
      <div class="col-12 show_car_fee_price fontsize12 collapse" id="show_car_fee_price" style="">
          <div class="col-12 card card-body p-2  rounded-0 border-top-0">
            <div class="row">
              <div class="col-7 col-sm-8">{{ __('booking.text_view_pickup_delivery_fee') }}</div>
              <div class="col-5 col-sm-4 text-right">฿ {{ number_format($data['car_price']->booking_info->pickup_location_carfee,2) }}</div>
            </div>
            <div class="border-top w-100 my-1"></div>
            <div class="row">
              <div class="col-7 col-sm-8">{{ __('booking.text_view_drop_off_delivery_fee') }}</div>
              <div class="col-5 col-sm-4 text-right">฿ {{ number_format($data['car_price']->booking_info->return_location_carfee,2) }}</div>
            </div>
          </div>
      </div>
    </div>
    @endif
    <div class="w-100 my-2 mx-3 border-top-dot"></div>
    <div class="col-12 py-2"><h6 class="font-weight-bold text-orange">{{ __('booking.text_accessories') }}</h6></div>
    <div class="col-8">
      <div class="row">
        <div class="col-8"><input type="checkbox" id="baby_seat" value="1"> BABY SEAT <span class="text-orange fontsize12">(฿ 100/{{ __('main.text_day') }})</span></div>
        <div class="col-4 px-lg-0">
          <select class="baby_seat_no form-control">
            <option data-display="1" value="100">1 {{ __('booking.text_each') }}</option>
            <option data-display="2" value="200">2 {{ __('booking.text_each') }}</option>
          </select>
        </div>
      </div>
    </div>
    <div class="col-4 text-right text-baby-seat-price">฿ 0.00</div>
    <div class="col-8">      
      <input type="checkbox" id="choose_insurance_price" value="{{ $data['car_price']->booking_info->car_insurance_price }}"> {{ __('booking.text_insurance_sldw') }} <span class="text-orange fontsize12">(฿ {{ number_format($data['car_price']->booking_info->car_insurance_price)}}/{{ __('main.text_day') }})</span>
      <div class="text-orange fontsize12">*{{ __('booking.text_insurance_sldw2') }}<i class="ml-1 fa-solid fa-circle-info" data-toggle="tooltip" data-placement="bottom" data-html="true" title="ประกันค่าเสียหายส่วนแรก<br>การซื้อประกันเพื่อคุ้มครองผู้เช่ารถ โดยไม่ต้องชำระค่าเสียหายส่วนแรกในกรณีที่เกิดอุบัติเหตุ (รถของเลิฟไดร์ฟ ทุกคันมีประกันภัยชั้น 3 แบบจำกัดความรับผิดชอบ) ทั้งนี้การซื้อประกันเพื่อคุ้มครองผู้เช่า<br><br>SLDW (Super Loss Damage Waiver) คือ การซื้อประกันเพิ่มความคุ้มครองของผู้เช่ารถ โดยไม่ต้องชำระค่าเสียหายส่วนแรกในกรณีที่เกิดอุบัติเหตุ ทั้งนี้ยกเว้นความเสียหายบางประเภทที่ไม่คุ้มครอง เช่นความเสียหายภายในตัวรถยนต์ ยางรถยนต์ กระจกหน้ารถ อุปกรณ์เสริมกุญแจ หรือ เอกสารสำคัญของรถยนต์หาย เป็นต้น ในกรณีที่ผู้เช่า ไม่ได้ซื้อประกันค่าเสียหายส่วนแรก (SDLW) และเกิดอุบัติเหตุโดยผู้เช่าเป็นฝ่ายผิด หรือ อุบัติเหตุแบบไม่มีคู่กรณี ผู้เช่ารถจะต้องเสียค่าใช้จ่ายตามที่บริษัทฯกำหนดไว้<br><br>ในกรณีที่ผู้เช่ารถที่ไม่ได้ซื้อประกันค่าเสียหายส่วนแรก SLDW และเกิดอุบัติเหตุ โดยผู้เช่าเป็นฝ่ายผิด หรือ อุบัติเหตุแบบไม่มีคู่กรณี<br>- สำหรับรถ ไซส์ S, M, L ลูกค้าต้องรับผิดชอบค่าความเสียหายส่วนแรก 5,000 บาท"></i></div>

    </div>
    <div class="col-4 mt-2 text-right text-sldw-price">฿ 0.00</div>
    <div class="w-100 my-2 mx-3 border-top-dot"></div>
    <div class="col-12 mb-2 py-2">
      <h6 class="font-weight-bold text-orange float-left">{{ __('main.title_coupon_discount') }}</h6>
      @if(session()->has('customer'))
      <button type="button" class="btn-show-code float-right btn p-1 bg-light border rounded text-orange fontsize12"><i class="fa-solid fa-gift mr-2"></i>{{ __('customer.title_my_reward') }}</button>
      @endif
    </div>
    <div class="col-8">
      <div id="text-promotion"><input type="text" id="promotion_code" class="form-control" placeholder="{{ __('main.text_enter_coupon_code') }}"></div>
    </div>
    <div class="col-4 text-right">
      <div id="text-discount-promotion"><button type="button" class="btn-discount btn width-150 rounded-pill bg-color-gd-hover box-shadow-main text-white">{{ __('main.text_btn_discount') }}</button></div>
    </div>
    <div class="w-100 my-2 mx-3 border-top-dot"></div>
    <div class="col-8">{{ __('booking.text_vat') }}</div>
    <div class="col-4 text-right text-vat">฿ {{ number_format($vat,2) }}</div>
    <div class="w-100 my-2 mx-3 border-top-dot"></div>
    <div class="col-8">{{ __('booking.text_insurance_deposit') }}</div>
    <div class="col-4 text-right">฿ {{ number_format($data['car_price']->booking_info->damage_insurance_price,2) }}</div>
    <div class="col-12">
      <div class="p-1 fontsize12 text-orange bg-light border rounded">{{ __('booking.text_remark_insurance_deposit') }}</div>
    </div>
    <div class="w-100 my-4 mx-3 border-top-double"></div>
    <div class="col-8"><h4 class="text-orange">{{ __('booking.text_total_price') }} <span class="text-dark fontsize12">({{ __('booking.text_net_price') }})</span></h4></div>
    <div class="col-4 text-right"><h4 class="text-orange text-total-price">฿ {{ number_format($total_price,2) }}</h4></div>
    <div class="col-md-12 fontsize14">
      <div class="form-group form-check">
        <a href="javascript:void(0)" id="accept_privacy_policy">
          <input type="checkbox" class="accept form-check-input" value="1" required>{{ __('booking.text_accept_terms_booking') }} <span class="text-orange">{{ __('booking.text_accept_terms_booking_2') }} <i class="fa fa-external-link"></i></span> {{ __('booking.text_accept_terms_booking_3') }}
          <div class="invalid-feedback">{{ __('booking.text_alert_message_accept_terms_booking') }}</div>
        </a>
      </div>
    </div>
    @if($is_booking)
    <div class="col-12 mt-4 mb-2">
      <script src="https://www.google.com/recaptcha/api.js?render=6LdKiuEZAAAAAA6Gc9x9OrntWI0raEzAfgWKzth4"></script>
      <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
      
      <button type="submit" id="btn-booking" class="btn box-shadow-gray-hover rounded-pill fontsize20 px-5 bg-dark-gray-hover border-0 text-white btn-block">{{ __('booking.text_btn_book_now') }}</button>
    </div>
    @endif
  </div>
</div>
@else
<input type="hidden" name="page" value="mobile">
<div class="row pt-5">
  <h5 class="col-12 mt-3 break-border-bottom">{{ __('booking.title_booking_detail') }}</h5>
  <h5 class="col-12 pb-2">{{$data['car_price']->booking_info->car_title}} {{$data['car_price']->booking_info->car_model_title}} <span class="fontsize14">({{ $data['car_price']->booking_info->car_generation }})</span></h5>
  <div class="col-12 pb-2"><i class="fa-solid fa-location-dot text-orange"></i> <span class="font-weight-500">{{ __('main.pickup_location') }} : </span>{{ $data['car_price']->booking_info->pickup_location_title }}</div>
  <div class="col-12 pb-2"><i class="fa-solid fa-calendar text-orange"></i> <span class="font-weight-500">{{ __('main.pickup_date') }} :</span> 
    @if(app()->getLocale()=='th')
      {{ \App\Helpers\GlobalHelper::displayDateFormatTh($data['car_price']->booking_info->pickup_date) }} เวลา {{ date('H:i', strtotime($data['car_price']->booking_info->pickup_time)) }} น.
    @else
      {{ date('d M Y', strtotime($data['car_price']->booking_info->pickup_date)).', '.date('H:i A', strtotime($data['car_price']->booking_info->pickup_time)) }}
    @endif
  </div>
  <div class="col-12 pb-2"><i class="fa-solid fa-location-dot text-orange"></i> <span class="font-weight-500">{{ __('main.pickup_location') }}</span>  : {{ $data['car_price']->booking_info->return_location_title }}</div>
  <div class="col-12 pb-2"><i class="fa-solid fa-calendar text-orange"></i> <span class="font-weight-500">{{ __('main.dropoff_date') }} :</span> 
    @if(app()->getLocale()=='th')
      {{  \App\Helpers\GlobalHelper::displayDateFormatTh($data['car_price']->booking_info->return_date) }} เวลา {{date('H:i', strtotime($data['car_price']->booking_info->return_time)) }} น.
    @else
      {{ date('d M Y', strtotime($data['car_price']->booking_info->return_date)).', '.date('H:i A', strtotime($data['car_price']->booking_info->return_time)) }}
    @endif
  </div>
  <h5 class="col-12 mt-3 break-border-bottom">{{ __('booking.text_title_car_price') }}</h5>
  @if(isset($monthly_price_date)&&$monthly_price_date)
    <div class="col-8">
      @if(app()->getLocale()=='cn')
       对于{{ $data['car_price']->booking_info->total_month }} {{ __('main.text_month') }}租金
      @else
      {{ __('booking.text_rental_rate') }} {{ $data['car_price']->booking_info->total_month }} {{ __('main.text_month') }}{{ (app()->getLocale()=='th')?'':(($data['car_price']->booking_info->total_month>1)?'s':'') }}
      @endif
    </div>
    <div class="col-4 text-right">฿ {{ number_format($data['car_price']->booking_info->monthly_all_price,2) }}</div>

    @if($data['car_price']->booking_info->total_month>1)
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
              @if(isset($monthly_price_date)&&$monthly_price_date)
                @php $row = 1; @endphp
                @foreach($monthly_price_date as $num_month => $item)
                  <div class="row">
                    <div class="col-7 col-sm-8">{{ __('booking.text_month_no') }} {{ $num_month }}</div>
                    <div class="col-5 col-sm-4 text-right">฿ {{ (session()->has('customer')&&$item->member_price)?number_format($item->member_price,2):number_format($item->price,2) }}</div>
                  </div>
                  @if($row<$data['car_price']->booking_info->total_month)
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
    <div class="col-8">{{ __('booking.text_rental_rate') }} {{ $data['car_price']->booking_info->total_week }} {{ __('main.text_week') }}{{ (app()->getLocale()=='th')?'':(($data['car_price']->booking_info->total_week>1)?'s':'') }}</div>
    <div class="col-4 text-right">฿ {{ number_format($data['car_price']->booking_info->weekly_all_price,2) }}</div>

    @if($data['car_price']->booking_info->total_week>1)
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
            @if(isset($weekly_price_date)&&$weekly_price_date)
              @php $row = 1; @endphp
              @foreach($weekly_price_date as $num_week => $item)
                <div class="row">
                  <div class="col-7 col-sm-8">{{ __('booking.text_week_no') }} {{ $num_week }}</div>
                  <div class="col-5 col-sm-4 text-right">฿ {{ (session()->has('customer')&&$item->member_price)?number_format($item->member_price,2):number_format($item->price,2) }}</div>
                </div>
                @if($row<$data['car_price']->booking_info->total_week)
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
      {{ __('booking.text_rental_rate') }} {{ $data['car_price']->booking_info->total_day }} {{ __('main.text_day') }}{{ (app()->getLocale()=='th')?'':(($data['car_price']->booking_info->total_day>1)?'s':'') }} 
      <?php /*@if(session()->has('customer'))
      <span class="text-orange fontsize12">({{ __('main.text_member_price') }})</span>
      @endif*/?>
    </div>
    <div class="col-4 text-right">฿ {{ number_format($daily_price,2) }}</div>
    @endif
    
    @if($data['car_price']->booking_info->total_day>1)
    <div class="box-price mt-2 w-100">
      <div class="col-12 show_car_price">
        <a data-toggle="collapse" href="#show_car_price" role="button" aria-expanded="true" aria-controls="collapseExample">
          <div class="show-price-header bg-light border text-orange">
            <span class="px-2 fontsize12">+ {{ __('booking.text_view_price') }}</span>
            <span class="icon-show-price float-right p-2 fontsize10"><i class="fa-solid price_rent-fa-angle-down "></i></span>
          </div>
        </a>
      </div>
      <div class="col-12 show_car_price fontsize12 collapse" id="show_car_price" style="">
          <div class="col-12 card card-body p-2 car_price_date rounded-0 border-top-0">
            @if(isset($daily_price_date)&&$daily_price_date)
              @php $row = 1; @endphp
              @foreach($daily_price_date as $date => $item)
                <div class="row">
                  <div class="col-7 col-sm-8">
                    @php
                    if(($item->holiday==1)&&($item->car_price_type==1)&&($item->is_use_promotion==0))
                      $total_holiday++;
                    @endphp
                    @if(app()->getLocale()=='th')
                      {{ \App\Helpers\GlobalHelper::displayDateFormatTh($date) }} {{ $item->title }}
                    @else
                      {{ date('d M Y', strtotime($date))}} {{ ($item->title)?'Holiday':'' }}
                    @endif
                  </div>
                  <div class="col-5 col-sm-4 text-right">฿ {{ (($data['car_price']->booking_info->total_day>1)||($weekly_price)||($monthly_price))?number_format($item->member_price,2):number_format($item->price,2) }}</div>
                </div>
                @if($row<$data['car_price']->booking_info->total_day)
                  <div class="border-top w-100 my-1"></div>
                @endif

                @php $row++ @endphp
              @endforeach
            @endif
          </div>
          <input type="hidden" id="total_holiday" value="{{ $total_holiday }}">
      </div>
    </div>
  @endif

  <div class="w-100 my-2 mx-3 border-top-dot"></div>
  <div class="col-8">{{ __('booking.text_return_other_branch') }}</div>
  <div class="col-4 text-right">฿ {{ number_format($data['car_price']->booking_info->return_other_branch_price, 2) }}</div>

  <div class="col-4 mt-5 text-center px-1">
    <div class="booking-icon pt-2">
      <img src="{{ url('public/assets/images/icon/car-ovetime.png') }}" class="w-50">
    </div>
    <div class="rounded border">
      <div class="pt-4 h-75">
        <div class="mt-2 fontsize12 font-weight-500">{{ __('booking.text_overtime_rate') }}</div>
          <div class="clearfix"></div>
          <span class="fontsize12">{{ $data['car_price']->booking_info->grace_period_hours }} {{ __('main.text_hours') }}{{ (app()->getLocale()=='th')?'':(($data['car_price']->booking_info->grace_period_hours>1)?'s':'') }}</span>
        <div class="clearfix"></div>
        <span class="fontsize10 line-height-1-2">({{ __('booking.text_overtime_remark') }})</span>
      </div>
      <span class="fontsize14 font-weight-500">฿ {{ number_format($grace_period_price, 2) }}</span>
    </div>
  </div>
  <div class="col-4 mt-5 text-center px-1">
    <div class="booking-icon pt-2">
      <img src="{{ url('public/assets/images/icon/location-car-fee.png') }}" class="w-75">
    </div>
    <div class="rounded border">
      <div class="pt-4 h-75">
        <div class="mt-2 fontsize12 font-weight-500">{{ __('booking.text_delivery_fee') }}</div>
        <div class="clearfix"></div>
        <span class="fontsize12">&nbsp;</span>
        <span class="fontsize10 line-height-1-2">&nbsp;</span>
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
        <div class="mt-2 fontsize12 font-weight-500">{{ __('booking.text_out_of_business_hours') }}</div>
        <div class="clearfix"></div>
        <span class="fontsize12">(8.00-20.00 น.)</span>
        <span class="fontsize10 line-height-1-2">&nbsp;</span>
      </div>
      <span class="fontsize14 font-weight-500">฿ {{ number_format($total_ot_price,2)}}</span>
    </div>
  </div>
  <h5 class="col-12 mt-3 break-border-bottom">{{ __('booking.text_accessories') }}</h5>
  <div class="col-8">
    <div class="row">
      <div class="col-8 pr-0"><input type="checkbox" id="baby_seat" value="1"> BABY SEAT<span class="text-orange fontsize12">(฿ 100/{{ __('main.text_day') }})</span></div>
      <div class="col-4 px-0">
        <select class="baby_seat_no form-control">
          <option data-display="1" value="100">1 {{ __('booking.text_each') }}</option>
          <option data-display="2" value="200">2 {{ __('booking.text_each') }}</option>
        </select>
      </div>
    </div>
  </div>
  <div class="col-4 text-right text-baby-seat-price">฿ 0.00</div>
    <div class="col-8">      
      <input type="checkbox" id="choose_insurance_price" value="{{ $data['car_price']->booking_info->car_insurance_price }}"> {{ __('booking.text_insurance_sldw') }} <span class="text-orange fontsize12">(฿ {{ number_format($data['car_price']->booking_info->car_insurance_price)}}/{{ __('main.text_day') }})</span>
    </div>
    <div class="col-4 mt-2 text-right text-sldw-price">฿ 0.00</div>
    <div class="w-100 my-2 mx-3 border-top-dot"></div>
    <div class="col-12 mb-2 py-2">
      <h6 class="font-weight-bold text-orange float-left">{{ __('main.title_coupon_discount') }}</h6>
      @if(session()->has('customer'))
      <button type="button" class="btn-show-code float-right btn p-1 bg-light border rounded text-orange fontsize12"><i class="fa-solid fa-gift mr-2"></i>{{ __('customer.title_my_reward') }}</button>
      @endif
    </div>
    <div class="col-8">
      <div id="text-promotion"><input type="text" id="promotion_code" class="form-control" placeholder="{{ __('main.text_enter_coupon_code') }}"></div>
    </div>
    <div class="col-4 text-right pl-0">
      <div id="text-discount-promotion"><button type="button" class="btn-discount btn text-white bg-color-gd-hover border-0 rounded-pill px-3">{{ __('main.text_btn_discount') }}</button></div>
    </div>
    <div class="w-100 my-2 mx-3 border-top-dot"></div>
    <div class="col-8">{{ __('booking.text_vat') }}</div>
    <div class="col-4 text-right text-vat">฿ {{ number_format($vat,2) }}</div>
    <div class="w-100 my-2 mx-3 border-top-dot"></div>
    <div class="col-8">{{ __('booking.text_insurance_deposit') }}</div>
    <div class="col-4 text-right">฿ {{ number_format($data['car_price']->booking_info->damage_insurance_price,2) }}</div>
    <div class="col-12 fontsize12 text-orange">
      <div class="px-2 bg-light border rounded">{{ __('booking.text_remark_insurance_deposit') }}</div>
    </div>
    <div class="w-100 my-4 mx-3 border-top-double"></div>
    <div class="col-6"><h4 class="text-orange">{{ __('booking.text_total_price') }}<div class="text-dark fontsize10">({{ __('booking.text_net_price') }})</div></h4></div>
    <div class="col-6 text-right"><h4 class="text-orange text-total-price">฿ {{ number_format($total_price,2) }}</h4></div>
    
    @include('booking/boxCustomer')
    <div class="col-md-12 mt-3 mb-2 fontsize14">
      <div class="form-group form-check">
        <a href="javascript:void(0)" id="accept_privacy_policy">
          <input type="checkbox" class="accept form-check-input" value="1" required>{{ __('booking.text_accept_terms_booking') }} <span class="text-orange">{{ __('booking.text_accept_terms_booking_2') }} <i class="fa fa-external-link"></i></span> {{ __('booking.text_accept_terms_booking_3') }}
          <div class="invalid-feedback">{{ __('booking.text_alert_message_accept_terms_booking') }}</div>
        </a>
      </div>
    </div>
    @if($is_booking)
    <div class="col-12 mt-3 mb-4">
      <script src="https://www.google.com/recaptcha/api.js?render=6LdKiuEZAAAAAA6Gc9x9OrntWI0raEzAfgWKzth4"></script>
      <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
      <button type="submit" id="btn-booking" class="btn box-shadow-gray-hover rounded-pill fontsize20 px-5 bg-dark-gray-hover border-0 text-white btn-block">{{ __('booking.text_btn_book_now') }}</button>
    </div>
    @endif
  </div>
</div>
@endif

 <script>
  var total_car_price = document.getElementById('price').value;

  gtag('event', 'conversion', {
    'send_to': 'AW-952315356/R5GPCOzUnd8BENzbjMYD',
    'value': parseFloat(total_car_price),
    'currency': 'THB',
    'transaction_id': ''
  });
</script>