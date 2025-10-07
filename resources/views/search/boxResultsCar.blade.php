@php
  $begin = strtotime("today 06:00");
  $end = (isset($search['id_branch'])&&($search['id_branch']==2))?strtotime("today 22:30"):strtotime("today 24:00");
  $timestamp = time() + (60*60*2);

  if( ($timestamp>=$begin)&&($timestamp<=$end) )
    $time_twohours = (date('i')>='30')?date('H:30',$timestamp):date('H:00',$timestamp);
  else
    $time_twohours = date('H:00',strtotime('08:00'));
  
  if(isset($data['search_data']))
  {
    if(app()->getLocale()=='th')
    {
      $date_search = \App\Helpers\GlobalHelper::displayDateFormatTh($data['search_data']['pickup_date']).' เวลา '.date('H:i', strtotime($data['search_data']['pickup_time'])).' น. - '.\App\Helpers\GlobalHelper::displayDateFormatTh($data['search_data']['return_date']).' เวลา '.date('H:i', strtotime($data['search_data']['return_time'])).' น.';
    }
    else
    {
      $date_search = date('d M Y', strtotime($data['search_data']['pickup_date'])).', '.date('H:i A', strtotime($data['search_data']['pickup_time'])).' - '.date('d M Y', strtotime($data['search_data']['return_date'])).', '.date('H:i A', strtotime($data['search_data']['return_time']));
    }
  }
@endphp
<?php /*
@if(session()->has('customer')&&(session('customer')->id_customer==4541))
<div class="row no-gutters {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'mt-5':'pt-3' }}">
  <div class="show-box-search" style="z-index: 9;"></div>
  <div class="col-12 mb-3">
    @if((new \Jenssegers\Agent\Agent())->isMobile())
    <div class="float-right">
      <button type="button" class="btn btn-sm btn_edit_booking bg-color-gd rounded border-0 text-white" data-id_branch="{{ $data['search_data']['id_branch'] }}" data-pickup_date="{{ $data['search_data']['pickup_date'] }}" data-return_date="{{ $data['search_data']['return_date'] }}" data-pickup_time="{{ $data['search_data']['pickup_time'] }}" data-return_time="{{ $data['search_data']['return_time'] }}" data-pickup_location="{{ $data['search_data']['pickup_location'] }}" data-return_location="{{ $data['search_data']['return_location'] }}" data-pickup_location_title="{{ $data['search_data']['pickup_location_title'] }}" data-return_location_title="{{ $data['search_data']['return_location_title'] }}"><i class="fa-solid fa-magnifying-glass mx-1"></i>{{ __('main.text_btn_edit') }}</button>
    </div>
    @endif
    <h4 class="{{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'float-left':'' }}">{{ __('booking.title_result_search') }}</h4>
    <h6 class="p-2 fontsize14 rounded box-shadow-light border {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'ml-2 float-left bg-color-gd text-white border-white':'border-orange text-orange mt-3' }}">{{ $date_search }}</h6>
  </div>
  @if(isset($data['car_price'])&&$data['car_price'])
    @foreach($data['car_price'] as $item_price)
      @foreach($item_price as $item)
        @if(count($item->car_generation)>1)
          @php
          ksort($item->car_generation);
          $first_car_generation = reset($item->car_generation);
          $last_car_generation = end($item->car_generation);
          $text_car_generation = ($first_car_generation==$last_car_generation)?$first_car_generation:$first_car_generation.'-'.$last_car_generation;
          @endphp
        @else
          @php $text_car_generation = reset($item->car_generation); @endphp
        @endif

        @switch($item->booking_info->car_model_year_status)
          @case(1)
            @php $tag_icon = __('main.text_new'); @endphp
          @break
          @case(2)
            @php $tag_icon = __('main.text_promotion'); @endphp
          @break
          @case(3)
            @php $tag_icon = __('main.text_special_price'); @endphp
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
        <div class="col-12 mb-4 rounded box-shadow-gray-hover d-inline-block {{ ((new \Jenssegers\Agent\Agent())->isMobile())?'fontsize14':''}}">
          <form id="frm-{{ $item->booking_info->id_brand }}-{{ $item->booking_info->id_car_model }}-{{ $text_car_generation }}" action="{{ url('booking/'.app()->getLocale().'/'.strtolower($url_car_brand).'/'.strtolower($url_car_model.'/'.$text_car_generation)) }}" method="post">      
            {{ csrf_field() }}
            <input type="hidden" name="id_branch"value="{{ $item->booking_info->id_branch }}">
            <input type="hidden" name="id_pickup_location"value="{{ $item->booking_info->id_pickup_location }}">
            <input type="hidden" name="id_return_location" value="{{ $item->booking_info->id_return_location }}">
            <input type="hidden" name="pickup_location_title"value="{{ $item->booking_info->pickup_location_title }}">
            <input type="hidden" name="return_location_title" value="{{ $item->booking_info->return_location_title }}">
            <input type="hidden" name="pickup_date"value="{{ $item->booking_info->pickup_date }}">
            <input type="hidden" name="return_date" value="{{ $item->booking_info->return_date }}">
            <input type="hidden" name="pickup_time" value="{{ $item->booking_info->pickup_time }}">
            <input type="hidden" name="return_time" value="{{ $item->booking_info->return_time }}">
            <input type="hidden" name="id_brand" value="{{ $item->booking_info->id_brand }}">
            <input type="hidden" name="id_car_model" value="{{ $item->booking_info->id_car_model }}">
            <input type="hidden" name="id_car_model_year" value="{{ $item->booking_info->id_car_model_year }}">
            <input type="hidden" name="id_model_type" value="{{ $item->booking_info->id_car_model_type }}">
            <input type="hidden" name="car_generation" value="{{ $text_car_generation }}">
            <input type="hidden" name="step" value="1">
            @if( $tag_icon )
            <div class="py-md-1 px-3 bg-color-gd d-inline fontsize14 font-weight-500 text-white fix-tag-position new-fix-tag-position">{{ $tag_icon }}</div>
            @endif
            <div class="row no-gutters py-4 px-2">
              <div class="col-xl-4 col-6">
                <h3 class="fontsize-md-26 fontsize-sm-20">{{ $item->booking_info->car_title }}<br>{{ $item->booking_info->car_model_title }} <span class="text-orange pt-lg-1 fontsize-md-14 fontsize-sm-12 font-weight-normal">({{ $text_car_generation }})</span></h3>
              </div>
              <div class="col-xl-3 col-6 order-md-first"> 
                <img src="{{ url('public/'.$item->booking_info->car_model_year_image) }}" class="img-fluid card-img-fix">
              </div>
              <div class="col-12 fontsize-md-14 fontsize-sm-11">{{ __('booking.text_car_type') }} : {{ $car_model_type }} | {{ __('booking.text_gear') }} : {{ __('main.text_gear_automatic') }}</div>
              <div class="col-xl-5 col-md-6 col-12">
                  
              </div>
            </div>
          </form>
        </div>
      @endforeach
    @endforeach
  @else
  <div class="col-12 py-5 mt-3 border rounded text-center">
    <h4>
      @if(app()->getLocale()=='cn')
        <i class="fa-solid fa-magnifying-glass text-orange mr-2"></i>在您搜索的日期 ，
        @if((new \Jenssegers\Agent\Agent())->isMobile())
          <div class="w-100 my-3"></div>
        @endif
        <span class="text-orange">找不到您租车的要</span>
      @else
      <span class="text-orange"><i class="fa-solid fa-magnifying-glass text-orange mr-2"></i>ไม่พบรถเช่า</span> ในวันที่คุณค้นหา
      @endif
    </h4>
    <img src="{{ url('public/assets/images/mascot-sad.png') }}" width="150" class="mt-3">
  </div>
  @endif
</div>
@else
*/?>
  @if((new \Jenssegers\Agent\Agent())->isDesktop())
  <div class="row mt-5 ">
    <div class="col-12 mb-3">
      <h4 class="mr-3 float-left">{{ __('booking.title_result_search') }}</h4>
      <span class="float-left">
        @if(isset($data['search_data']))
          @php
          if(app()->getLocale()=='th')
            $date_search = \App\Helpers\GlobalHelper::displayDateFormatTh($data['search_data']['pickup_date']).' เวลา '.date('H:i', strtotime($data['search_data']['pickup_time'])).' น. - '.\App\Helpers\GlobalHelper::displayDateFormatTh($data['search_data']['return_date']).' เวลา '.date('H:i', strtotime($data['search_data']['return_time'])).' น.';
          else
            $date_search = date('d M Y', strtotime($data['search_data']['pickup_date'])).', '.date('H:i A', strtotime($data['search_data']['pickup_time'])).' - '.date('d M Y', strtotime($data['search_data']['return_date'])).', '.date('H:i A', strtotime($data['search_data']['return_time']))
          @endphp
        <h6 class="p-2 fontsize14 rounded bg-color-gd text-white font-weight-500 box-shadow-light border border-white">{{ $date_search }}</h6>
        @endif
      </span>
    </div>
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
              @if(app()->getLocale()=='cn')
              @php $tag_icon = '新'; @endphp
            @else
              @php $tag_icon = 'NEW'; @endphp
            @endif
            @break
          @case(2)
            @if(app()->getLocale()=='cn')
              @php $tag_icon = '促销'; @endphp
            @else
              @php $tag_icon = 'PROMOTION'; @endphp
            @endif
            @break
          @case(3)
            @if(app()->getLocale()=='cn')
              @php $tag_icon = '特别价格'; @endphp
            @else
              @php $tag_icon = 'SPECIAL PRICE'; @endphp
            @endif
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
          <form id="frm-{{ $item->booking_info->id_brand }}-{{ $item->booking_info->id_car_model }}-{{ $text_car_generation }}" action="{{ url('booking/'.app()->getLocale().'/'.strtolower($url_car_brand).'/'.strtolower($url_car_model.'/'.$text_car_generation)) }}" method="post">      
            {{ csrf_field() }}
            <input type="hidden" name="id_branch"value="{{ $item->booking_info->id_branch }}">
            <input type="hidden" name="id_pickup_location"value="{{ $item->booking_info->id_pickup_location }}">
            <input type="hidden" name="id_return_location" value="{{ $item->booking_info->id_return_location }}">
            <input type="hidden" name="pickup_location_title"value="{{ $item->booking_info->pickup_location_title }}">
            <input type="hidden" name="return_location_title" value="{{ $item->booking_info->return_location_title }}">
            <input type="hidden" name="pickup_date"value="{{ $item->booking_info->pickup_date }}">
            <input type="hidden" name="return_date" value="{{ $item->booking_info->return_date }}">
            <input type="hidden" name="pickup_time" value="{{ $item->booking_info->pickup_time }}">
            <input type="hidden" name="return_time" value="{{ $item->booking_info->return_time }}">
            <input type="hidden" name="id_brand" value="{{ $item->booking_info->id_brand }}">
            <input type="hidden" name="id_car_model" value="{{ $item->booking_info->id_car_model }}">
            <input type="hidden" name="id_car_model_year" value="{{ $item->booking_info->id_car_model_year }}">
            <input type="hidden" name="id_model_type" value="{{ $item->booking_info->id_car_model_type }}">
            <input type="hidden" name="car_generation" value="{{ $text_car_generation }}">
            <input type="hidden" name="step" value="1">
            <div class="col-12 mb-4">
              <div class="bg-white rounded box-shadow-gray-hover d-inline-block">
                @if( $tag_icon )
                <div class="py-1 px-3 bg-color-gd d-inline fontsize14 font-weight-bold text-white fix-tag-position fix-tag-position-search">{{ $tag_icon }}</div>
                @endif
                <div class="row py-4">
                  <div class="col-lg-3 col-xl-3 d-none d-lg-block pl-0">
                    <img src="{{ url('public/'.$item->booking_info->car_model_year_image) }}" class="card-img-fix pr-3">
                  </div>
                  @if((isset($weekly_all_price)&&$weekly_all_price) || (isset($monthly_all_price)&&$monthly_all_price))
                  <div class="col-7 col-md-6 col-lg-5 col-xl-5">
                    <h3>{{ $item->booking_info->car_title }} {{ $item->booking_info->car_model_title }} <span class="text-orange pt-lg-1 fontsize14">({{ $text_car_generation }})</span></h3>
                    <div class="fontsize14">{{ __('booking.text_car_type') }} : {{ $car_model_type }} | {{ __('booking.text_gear') }} : Automatic</div>
                    <div class="col mt-2 border rounded float-left">
                      <div class="row d-flex p-1 p-md-2 justify-content-start">
                        <?php /*
                        <div class="col-3 px-0 py-2"><img src="{{url('public/assets/images/icon/user_bag.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$car_other_info->car_user}} คน/กระเป๋า {{ $car_other_info->car_bag }} ใบ</span></div>*/?>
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
                              <img src="{{url('public/assets/images/icon/seat.png')}}" class="img-size-20 mr-2"><span class="fontsize10">
                                @if(app()->getLocale()=='cn')
                                  {{ ($val=='เบาะหนัง')?'真皮座椅':'布座椅' }}
                                @else
                                  {{ $val }}
                                @endif
                              </span>
                            </div>
                            @endif
                          @endforeach
                        @endif
                      </div>
                    </div>
                  </div>
                  @else
                  <div class="col-7 col-md-6 col-lg-4 col-xl-4">
                    <h3 class="ml-3">{{ $item->booking_info->car_title }}</h3>
                    <h4 class="ml-3">{{ $item->booking_info->car_model_title }} <span class="text-orange pt-lg-1 fontsize14">({{ $text_car_generation }})</span></h4>
                    <div class="ml-3 fontsize14">{{ __('booking.text_car_type') }} : {{ $car_model_type }} | {{ __('booking.text_gear') }} :  
                      @if(app()->getLocale()=='cn')
                        {{ (isset($car_other_info->gear)&&$car_other_info->gear)?$car_other_info->gear:'自动' }}
                      @else
                        {{ (isset($car_other_info->gear)&&$car_other_info->gear)?$car_other_info->gear: 'Automatic' }}
                      @endif
                    </div>
                    <div class="col mt-3 border rounded float-left ml-3">
                      <div class="row d-flex p-1 p-md-2 justify-content-start">
                        <?php /*
                        @if(isset($car_other_info)&&$car_other_info)
                        <div class="col-4 px-0 py-2"><img src="{{url('public/assets/images/icon/user_bag.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{ $car_other_info->car_user }} คน/กระเป๋า {{ $car_other_info->car_bag }} ใบ</span></div>
                        @endif */?>

                        @if(isset($car_feature)&&$car_feature)
                          @foreach($car_feature as $val)
                            @if($val=='Bluetooth')
                            <div class="col-4 px-0 py-2">
                              <img src="{{url('public/assets/images/icon/bluetooth.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
                            </div>
                            @elseif($val=='AppleCarPlay')
                            <div class="col-4 px-0 py-2">
                              <img src="{{url('public/assets/images/icon/apple-car-play.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
                            </div>
                            @elseif($val=='Android Auto')
                            <div class="col-4 px-0 py-2">
                              <img src="{{url('public/assets/images/icon/android-auto.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
                            </div>
                            @elseif($val=='FM/AM Radio')
                            <div class="col-4 px-0 py-2">
                              <img src="{{url('public/assets/images/icon/play.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
                            </div>
                            @elseif($val=='CD/MP3')
                            <div class="col-4 px-0 py-2">
                              <img src="{{url('public/assets/images/icon/play.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
                            </div>
                            @elseif($val=='USB/AUX')
                            <div class="col-4 px-0 py-2">
                              <img src="{{ url('public/assets/images/icon/usb.png') }}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
                            </div>
                            @elseif(($val=='เบาะหนัง')||($val=='เบาะผ้า'))
                            <div class="col-4 px-0 py-2">
                              <img src="{{ url('public/assets/images/icon/seat.png') }}" class="img-size-20 mr-2"><span class="fontsize10">
                                @if(app()->getLocale()=='cn')
                                  {{ ($val=='เบาะหนัง')?'真皮座椅':'布座椅' }}
                                @else
                                  {{ $val }}
                                @endif
                              </span>
                            </div>
                            @endif
                          @endforeach
                        @endif
                      </div>
                    </div>
                  </div>
                  @endif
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
                      
                      if(app()->getLocale()=='th')
                        $message = 'เช่ารถวันที่ '.(\App\Helpers\GlobalHelper::displayDateFormatTh($data['search_data']['pickup_date'])).' เวลารับรถต้องเริ่มที่  '.date('H:i', strtotime($time_twohours)).' น. ค่ะ'; 
                      else
                        $message = date('d M Y', strtotime($data['search_data']['pickup_date'])).' please select time '.date('H:i A', strtotime($time_twohours));
                      @endphp
                    @endif
                  @endif

                  @php
                  if(!$item->booking_info->total_all_price)
                    $is_booking = 0;
                  @endphp

                  @if((isset($weekly_all_price)&&$weekly_all_price) || (isset($monthly_all_price)&&$monthly_all_price))                
                  <div class="col-12 col-lg-4 col-xl-4 pl-3 pl-lg-0 mt-3 mt-md-0 text-center">
                    <div class="col-12">
                      @if(isset($monthly_all_price)&&$monthly_all_price)
                      <img src="{{ url('public/assets/images/icon/best-price.png') }}" class="best_price_img">
                      <h3>{{ __('main.text_day_price') }}  <span class="text-orange">{{ $item->booking_info->total_month }}</span> {{ __('main.text_month') }}{{ (app()->getLocale()=='en')?(($item->booking_info->total_month>1)?'s':''):'' }}

                        @if(isset($weekly_all_price)&&$weekly_all_price)
                          @if(app()->getLocale()!='cn')
                          <br>
                          @endif
                          {{ $item->booking_info->total_week }} {{ __('main.text_week') }}{{ (app()->getLocale()=='en')?(($item->booking_info->total_week>1)?'s':''):'' }}
                        @endif

                        @if((isset($item->booking_info->daily_price_date)&&$item->booking_info->daily_price_date)&&($item->booking_info->total_day>0))
                          {{ $item->booking_info->total_day }} {{ __('main.text_day') }}{{ (app()->getLocale()=='en')?(($item->booking_info->total_day>1)?'s':''):'' }}{{ (app()->getLocale()=='cn')?'价格':'' }} 
                        @endif                    
                      </h3>
                      @elseif(isset($weekly_all_price)&&$weekly_all_price)
                      <h3>
                        @if(isset($weekly_all_price))
                          {{ __('main.text_special_price') }} 
                        @elseif(isset($monthly_all_price))
                          {{ __('main.text_day_price') }}
                        @endif
                        <span class="text-orange">
                        @if(isset($weekly_all_price))
                          {{ $item->booking_info->total_week }} {{ __('main.text_week') }}{{ (app()->getLocale()=='en')?(($item->booking_info->total_week>1)?'s':''):'' }}

                        @elseif(isset($monthly_all_price))
                          {{ $item->booking_info->total_month }} {{ __('main.text_month') }}{{ (app()->getLocale()=='en')?(($item->booking_info->total_month>1)?'s':''):'' }}{{ (app()->getLocale()=='cn')?'价格':'' }} 
                        @endif
                        </span> 
                        @if((isset($item->booking_info->daily_price_date)&&$item->booking_info->daily_price_date)&&($item->booking_info->total_day>0))
                          {{ $item->booking_info->total_day }} {{ __('main.text_day') }}{{ (app()->getLocale()=='en')?(($item->booking_info->total_day>1)?'s':''):'' }}{{ (app()->getLocale()=='cn')?'价格':'' }}
                        @endif
                      </h3>
                      @endif
                    </div>
                    <div class="col-12"> 
                      <h3 class="mt-3 text-orange">฿ {{ (isset($monthly_all_price)&&$monthly_all_price)?number_format($monthly_all_price,2):number_format($weekly_all_price,2) }}</h3>

                      <div class="mt-2 fontsize10">
                        @if($monthly_all_price)
                        <span class="text-orange">{{ __('booking.text_average_price') }} ฿ {{ number_format($monthly_all_price/$item->booking_info->total_all_day,2)  }}</span>
                        @elseif($weekly_all_price)
                        <span class="text-orange">{{ __('booking.text_average_price') }} ฿ {{ number_format($weekly_all_price/$item->booking_info->total_all_day,2) }}</span>
                        @endif
                      </div>
                      @if($is_booking)
                      <button type="submit" class="btn {{ (app()->getLocale()=='cn')?'mt-3 px-4 py-2':'mt-2 px-5 pt-1' }} mb-3 bg-color-gd-hover rounded-pill border-0 text-white fontsize20 font-weight-bold">{{ __('main.text_btn_book_now') }}</button>
                      @endif
                    </div>
                    @if($item->booking_info->grace_period_price>400)
                    <div class="col-12 mt-3">
                      <div class="fontsize12">*{{ __('booking.text_overtime_rate') }} {{ $item->booking_info->grace_period_hours }} {{ __('main.text_hours') }} {{ ($item->booking_info->grace_period_minutes==30)?'30'. __('main.text_minute'):'' }} ({{ __('booking.text_overtime_remark') }})</div>
                    </div>
                    @endif
                    <div class="col-12 fontsize10">
                      <div class="text-red line-height-1-2">{{ ($is_booking)?'':$message }}</div>
                      <div>*{{ __('booking.text_remark') }} : {{ __('booking.text_not_include_vat') }}</div>
                    </div>
                  </div>
                  @elseif(isset($item->booking_info->daily_price_date)&&($item->booking_info->daily_price_date)) 
                  <div class="col-12 col-lg-5 col-xl-5 pl-3 pl-lg-0 mt-3 mt-md-0 text-center">
                    <div class="row">
                      <div class="col-12"><h3>{{ __('main.text_day_price') }} <span class="text-orange">{{ $item->booking_info->total_day }}</span> {{ __('main.text_day') }}{{ (app()->getLocale()=='cn')?'价格':'' }}{{ (app()->getLocale()=='en')?(($item->booking_info->total_day>1)?'s':''):'' }}
                      </h3></div>
                      <?php /*
                      <div class="col-6 border-right">
                        <h4>{{ __('main.text_guest_price') }}</h4>
                        <h3>฿ {{ number_format($price_all,2) }}</h3>
                        @if($item->booking_info->total_day>1)
                        <div class="fontsize10 text-orange">{{ __('booking.text_average_price') }} ฿ {{ number_format($price_all/$item->booking_info->total_day,2) }}</div>
                        @endif

                        @if($is_booking)
                          <button type="submit" class="btn {{ (app()->getLocale()=='cn')?'mt-3 px-4 py-2':'mt-2 px-5 py-1' }} bg-color-gd-hover rounded-pill border-0 text-white font-weight-bold">{{ __('main.text_btn_book_now') }}</button>
                        @endif
                      </div>
                      <div class="col-6 text-orange">
                        <h4>{{ __('main.text_member_price') }}</h4>
                        <h3>฿ {{ number_format($price_member,2) }}</h3>
                        @if($item->booking_info->total_day>1)
                        <div class="fontsize10 text-orange">{{ __('booking.text_average_price') }} ฿ {{ number_format($price_member/$item->booking_info->total_day,2) }}</div>   
                        @endif
      
                        @if($is_booking) 
                          <button type="{{ (session()->has('customer'))?'submit':'button' }}" class="{{ (session()->has('customer'))?'':'btn-login' }} btn {{ (app()->getLocale()=='cn')?'mt-3 px-4 py-2':'mt-2 px-5 py-1' }} bg-color-gd-hover rounded-pill border-0 text-white font-weight-bold" data-url="{{ url()->current() }}" data-id_branch="{{ $item->booking_info->id_branch }}" data-id_car_model="{{ $item->booking_info->id_car_model }}" data-id_car_model_year="{{ $item->booking_info->id_car_model_year }}" data-car_generation="{{ $item->booking_info->car_generation }}" data-id_model_type="{{ $item->booking_info->id_car_model_type }}" data-id_brand="{{ $item->booking_info->id_brand }}" data-id_pickup_location="{{ $item->booking_info->id_pickup_location }}" data-id_return_location="{{ $item->booking_info->id_return_location }}" data-pickup_date="{{ $item->booking_info->pickup_date }}" data-return_date="{{ $item->booking_info->return_date }}" data-pickup_time="{{ $item->booking_info->pickup_time }}" data-return_time="{{ $item->booking_info->return_time }}" data-pickup_location_title="{{ $item->booking_info->pickup_location_title}}" data-return_location_title="{{ $item->booking_info->return_location_title}}">{{ __('main.text_btn_book_now') }}</button>
                        @endif
                      </div>
                      */?>
                      <div class="col-12 text-center">
                        @if(($item->booking_info->total_day==1)&&(!$item->booking_info->total_week)&&(!$item->booking_info->total_month))
                          <h3>฿ {{ number_format($price_all,2) }}</h3>
                        @else
                          <h3>฿ {{ number_format($price_member,2) }}</h3>
                          <div class="fontsize10 text-orange">{{ __('booking.text_average_price') }} ฿ {{ number_format($price_member/$item->booking_info->total_day,2) }}</div>   
                        @endif

                        @if($is_booking)
                          <button type="submit" class="btn {{ (app()->getLocale()=='cn')?'mt-3 px-4 py-2':'mt-2 px-5 py-1' }} bg-color-gd-hover rounded-pill border-0 text-white font-weight-bold">{{ __('main.text_btn_book_now') }}</button>
                        @endif
                      </div>
                      <div class="col-12 text-center mt-3">
                        @if($item->booking_info->grace_period_price>400)
                        <div class="fontsize12">*{{ __('booking.text_overtime_rate') }} {{ $item->booking_info->grace_period_hours }} {{ __('main.text_hours') }} {{ ($item->booking_info->grace_period_minutes==30)?'30'. __('main.text_minute'):'' }} ({{ __('booking.text_overtime_remark') }})</div>
                        @endif
                      </div>
                      <div class="col-12 fontsize10">
                        <div class="text-red line-height-1-2">{{ ($is_booking)?'':$message }}</div>
                        <div class="clearfix"></div>
                        *{{ __('booking.text_remark') }} : {{ __('booking.text_not_include_vat') }}
                      </div>
                    </div>
                  </div>
                  @endif                  
                </div>
              </div>
            </div>            
          </form>
        @endforeach
      @endforeach
    @else
    <div class="col-12 py-5 mt-3 border text-center">
      <h3><span class="text-orange"><i class="fa-solid fa-magnifying-glass text-orange mr-2"></i>ไม่พบรถเช่า</span> ในวันที่คุณค้นหา</h3>
      <img src="{{ url('public/assets/images/mascot-sad.png') }}" class="w-25">
    </div>
    @endif
  </div>
  @else
  <div class="row pt-3">
    <div class="show-box-search" style="z-index: 9;"></div>
    <div class="col-6"><h4>{{ __('booking.title_result_search') }}</h4></div>
    <div class="col-6 text-right"><button type="button" class="btn btn_edit_booking bg-color-gd rounded border-0 text-white py-2" data-id_branch="{{ $data['search_data']['id_branch'] }}" data-pickup_date="{{ $data['search_data']['pickup_date'] }}" data-return_date="{{ $data['search_data']['return_date'] }}" data-pickup_time="{{ $data['search_data']['pickup_time'] }}" data-return_time="{{ $data['search_data']['return_time'] }}" data-pickup_location="{{ $data['search_data']['pickup_location'] }}" data-return_location="{{ $data['search_data']['return_location'] }}" data-pickup_location_title="{{ $data['search_data']['pickup_location_title'] }}" data-return_location_title="{{ $data['search_data']['return_location_title'] }}"><i class="fa-solid fa-magnifying-glass ml-2"></i> {{ __('main.text_btn_edit') }}</button></div>
    <div class="col-12 mt-3 fontsize14">
        @php
        if(app()->getLocale()=='th')
          $date_search = \App\Helpers\GlobalHelper::displayDateFormatTh($data['search_data']['pickup_date']).' เวลา '.date('H:i', strtotime($data['search_data']['pickup_time'])).' น. - '.\App\Helpers\GlobalHelper::displayDateFormatTh($data['search_data']['return_date']).' เวลา '.date('H:i', strtotime($data['search_data']['return_time'])).' น.';
        else
          $date_search = date('d M Y', strtotime($data['search_data']['pickup_date'])).', '.date('H:i A', strtotime($data['search_data']['pickup_time'])).' - '.date('d M Y', strtotime($data['search_data']['return_date'])).', '.date('H:i A', strtotime($data['search_data']['return_time']))
        @endphp
        <h6 class="p-2 fontsize14 rounded font-weight-500 box-shadow-light border">{{ $date_search }}</h6>
    </div>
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
              @if(app()->getLocale()=='cn')
              @php $tag_icon = '新'; @endphp
            @else
              @php $tag_icon = 'NEW'; @endphp
            @endif
            @break
          @case(2)
            @if(app()->getLocale()=='cn')
              @php $tag_icon = '促销'; @endphp
            @else
              @php $tag_icon = 'PROMOTION'; @endphp
            @endif
            @break
          @case(3)
            @if(app()->getLocale()=='cn')
              @php $tag_icon = '特别价格'; @endphp
            @else
              @php $tag_icon = 'SPECIAL PRICE'; @endphp
            @endif
            @break
            @default
              @php $tag_icon = ''; @endphp
          @endswitch

          @php  
          $url_car_brand = str_replace(' ', '-', $item->booking_info->car_title);
          $url_car_model = str_replace(' ', '-', $item->booking_info->car_model_title);
          $url_car_model = str_replace('.', '-', $url_car_model);

          $car_other_info = (isset($item->car_other_info)&&$item->car_other_info)?$item->car_other_info:'';
          $car_feature = (isset($item->car_feature)&&$item->car_feature)?$item->car_feature:'';
          @endphp

          @php 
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
          <form id="frm-{{ $item->booking_info->id_brand }}-{{ $item->booking_info->id_car_model }}-{{ $text_car_generation }}" action="{{ url('booking/'.app()->getLocale().'/'.strtolower($url_car_brand).'/'.strtolower($url_car_model.'/'.$text_car_generation)) }}" method="post">      
            {{ csrf_field() }}
            <input type="hidden" name="id_branch"value="{{ $item->booking_info->id_branch }}">
            <input type="hidden" name="id_pickup_location"value="{{ $item->booking_info->id_pickup_location }}">
            <input type="hidden" name="id_return_location" value="{{ $item->booking_info->id_return_location }}">
            <input type="hidden" name="pickup_location_title"value="{{ $item->booking_info->pickup_location_title }}">
            <input type="hidden" name="return_location_title" value="{{ $item->booking_info->return_location_title }}">
            <input type="hidden" name="pickup_date"value="{{ $item->booking_info->pickup_date }}">
            <input type="hidden" name="return_date" value="{{ $item->booking_info->return_date }}">
            <input type="hidden" name="pickup_time" value="{{ $item->booking_info->pickup_time }}">
            <input type="hidden" name="return_time" value="{{ $item->booking_info->return_time }}">
            <input type="hidden" name="id_brand" value="{{ $item->booking_info->id_brand }}">
            <input type="hidden" name="id_car_model" value="{{ $item->booking_info->id_car_model }}">
            <input type="hidden" name="id_car_model_year" value="{{ $item->booking_info->id_car_model_year }}">
            <input type="hidden" name="id_model_type" value="{{ $item->booking_info->id_car_model_type }}">
            <input type="hidden" name="car_generation" value="{{ $text_car_generation }}">
            <input type="hidden" name="step" value="1">
            <div class="col-12 mt-5">
              <div class="row m-0 pt-3 border rounded result_box">
                @if( $tag_icon )
                <div class="px-2 bg-color-gd d-inline fontsize14 text-white fix-tag-position">{{ $tag_icon }}</div>
                @endif
                <div class="col-6">
                  <h3 class="mb-1">{{ $item->booking_info->car_title }}</h5>
                  <h4 class="mb-0">{{ $item->booking_info->car_model_title }}<span class="fontsize12 text-orange">({{ $text_car_generation }})</span></h4>
                </div>
                <div class="col-6 px-0">
                  <img src="{{ url('public/'.$item->booking_info->car_model_year_image) }}" class="w-100 card-img-fix-result" title="{{ $item->booking_info->car_title }} {{ $item->booking_info->car_model_title }} ({{ $text_car_generation }})">
                </div>
                <div class="col-12 fontsize12">{{ __('booking.text_car_type') }} : {{ $car_model_type }} | {{ __('booking.text_gear') }} : 
                  @if(app()->getLocale()=='cn')
                    {{ (isset($car_other_info->gear)&&$car_other_info->gear)?$car_other_info->gear:'自动' }}
                  @else
                    {{ (isset($car_other_info->gear)&&$car_other_info->gear)?$car_other_info->gear:'Automatic' }}
                  @endif
                </div>
                <div class="col-12 bg-light">
                  <div class="row">
                    @if(isset($car_other_info)&&$car_other_info)
                    <div class="col-4 py-1 pr-0">
                      <img src="{{url('public/assets/images/icon/user_bag.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$car_other_info->car_user}} คน/กระเป๋า {{ $car_other_info->car_bag }} ใบ</span>
                    </div>
                    @endif

                    @if(isset($car_feature)&&$car_feature)
                      @foreach($car_feature as $val)
                        @if($val=='Bluetooth')
                        <div class="col-4 py-1 pr-0">
                          <img src="{{url('public/assets/images/icon/bluetooth.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
                        </div>
                        @elseif($val=='AppleCarPlay')
                        <div class="col-4 py-1 pr-0">
                          <img src="{{url('public/assets/images/icon/apple-car-play.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
                        </div>
                        @elseif($val=='Android Auto')
                        <div class="col-4 py-1 pr-0">
                          <img src="{{url('public/assets/images/icon/android-auto.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
                        </div>
                        @elseif($val=='FM/AM Radio')
                        <div class="col-4 py-1 pr-0">
                          <img src="{{url('public/assets/images/icon/play.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
                        </div>
                        @elseif($val=='CD/MP3')
                        <div class="col-4 py-1 pr-0">
                          <img src="{{url('public/assets/images/icon/play.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
                        </div>
                        @elseif($val=='USB/AUX')
                        <div class="col-4 py-1 pr-0">
                          <img src="{{url('public/assets/images/icon/usb.png')}}" class="img-size-20 mr-2"><span class="fontsize10">{{$val}}</span>
                        </div>
                        @elseif(($val=='เบาะหนัง')||($val=='เบาะผ้า'))
                        <div class="col-4 py-1 pr-0">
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
                    
                    if(app()->getLocale()=='th')
                      $message = 'เช่ารถวันที่ '.(\App\Helpers\GlobalHelper::displayDateFormatTh($data['search_data']['pickup_date'])).' เวลารับรถต้องเริ่มที่  '.date('H:i', strtotime($time_twohours)).' น. ค่ะ'; 
                    else
                      $message = date('d M Y', strtotime($data['search_data']['pickup_date'])).' please select time '.date('H:i A', strtotime($time_twohours));
                    @endphp
                  @endif
                @endif

                @php
                if(!$item->booking_info->total_all_price)
                  $is_booking = 0;
                @endphp

                @if((isset($weekly_all_price)&&$weekly_all_price) || (isset($monthly_all_price)&&$monthly_all_price))   
                <div class="col-12 text-center mt-3">
                  <div class="col-12">
                    @if(isset($monthly_all_price)&&$monthly_all_price)
                      <h4>{{ __('main.text_day_price') }} <span class="text-orange">{{ $item->booking_info->total_month }}</span> {{ __('main.text_month') }}
                        @if(app()->getLocale()=='en')
                          {{ ($item->booking_info->total_month>1)?'s':'' }}
                        @endif

                      @if(isset($weekly_all_price)&&$weekly_all_price)
                      <br>{{ $item->booking_info->total_week }} {{ __('main.text_week') }}
                        @if(app()->getLocale()=='en')
                          {{ ($item->booking_info->total_week>1)?'s':'' }}
                        @endif
                      @endif

                      @if((isset($item->booking_info->daily_price_date)&&$item->booking_info->daily_price_date)&&($item->booking_info->total_day>0))
                        {{ $item->booking_info->total_day }} {{ __('main.text_day') }}
                        @if(app()->getLocale()=='en')
                          {{ ($item->booking_info->total_day>1)?'s':'' }}
                        @endif
                      @endif                     
                      </h4>
                    @elseif(isset($weekly_all_price)&&$weekly_all_price)
                      <h4>
                        @if(isset($weekly_all_price))
                          {{ __('main.text_special_price') }} 
                        @elseif(isset($monthly_all_price))
                          {{ __('main.text_day_price') }}
                        @endif

                        <span class="text-orange">
                          @if(isset($weekly_all_price))
                            {{ $item->booking_info->total_week }} {{ __('main.text_week') }}
                            @if(app()->getLocale()=='en')
                              {{ ($item->booking_info->total_week>1)?'s':'' }}
                            @endif
                          @elseif(isset($monthly_all_price))
                            {{ $item->booking_info->total_month }} {{ __('main.text_month') }}
                            @if(app()->getLocale()=='en')
                              {{ ($item->booking_info->total_month>1)?'s':'' }}
                            @endif
                          @endif
                        </span> 
                        @if((isset($item->booking_info->daily_price_date)&&$item->booking_info->daily_price_date)&&($item->booking_info->total_day>0))
                          {{ $item->booking_info->total_day }} {{ __('main.text_day') }}
                          @if(app()->getLocale()=='en')
                            {{ ($item->booking_info->total_day>1)?'s':'' }}
                          @endif
                        @endif
                      </h4>
                    @endif
                  </div>
                  <div class="col-12"> 
                    <h4 class="mt-3 text-orange">฿ {{ (isset($monthly_all_price)&&$monthly_all_price)?number_format($monthly_all_price,2):number_format($weekly_all_price,2) }}</h4>
                    <div class="col-12 fontsize10 mb-2">
                      @if($monthly_all_price)
                        <span class="text-orange">{{ __('booking.text_average_price') }} ฿ {{ number_format($monthly_all_price/$item->booking_info->total_all_day,2)  }}</span>
                      @elseif($weekly_all_price)
                        <span class="text-orange">{{ __('booking.text_average_price') }} ฿ {{ number_format($weekly_all_price/$item->booking_info->total_all_day,2) }}</span>
                      @endif
                    </div>
                    @if($is_booking)
                    <button type="submit" class="w-50 mt-2 btn rounded bg-dark text-white">{{ __('main.text_btn_book_now') }}</button>
                    @endif
                  </div>
                  <div class="col-12 fontsize10 mt-3 mb-2">
                    @if($item->booking_info->grace_period_price>400)
                    <div class="mt-3">
                      <div class="fontsize12">*{{ __('booking.text_overtime_rate') }} {{ $item->booking_info->grace_period_hours }} {{ __('main.text_hours') }} {{ ($item->booking_info->grace_period_minutes==30)?'30'. __('main.text_minute'):'' }} ({{ __('booking.text_overtime_remark') }})</div>
                    </div>
                    @endif
                    <div class="text-red mt-3">{{ ($is_booking)?'':$message }}</div>
                    <div>*{{ __('booking.text_overtime_rate') }} : {{ __('booking.text_not_include_vat') }} 7%</div>
                  </div>
                </div>   
                @else
                  <div class="col-12 text-center mt-3">
                    <h4>{{ __('main.text_day_price') }} <span class="text-orange">{{ $item->booking_info->total_day }}</span> {{ __('main.text_day') }}{{ (app()->getLocale()=='th')?'':(($item->booking_info->total_day>=2)?'s':'') }}</h4>
                  </div>
                  <?php /*
                  <div class="col-6 text-center">
                    <h5 class="font-weight-500">{{ __('main.text_guest_price') }}</h5>
                    <h4>฿ {{ number_format($price_all,2) }}</h4>
                    @if($item->booking_info->total_day>1)
                    <div class="fontsize10 text-orange">{{ __('booking.text_average_price') }} ฿ {{ number_format($price_all/$item->booking_info->total_day,2) }}</div>
                    @endif
                        
                    @if($is_booking)
                    <button type="submit" class="w-100 mt-2 btn rounded bg-dark text-white">{{ __('main.text_btn_book_now') }}</button>
                    @endif
                  </div>
                  <div class="col-6 text-center border-dashed-left">
                    <h5 class="font-weight-500"><span class="text-orange">{{ __('main.text_member_price') }}</h5>
                    <h4 class="text-orange">฿ {{ number_format($price_member,2) }}</h4>
                    @if($item->booking_info->total_day>1)
                      <div class="fontsize10 text-orange">{{ __('booking.text_average_price') }} ฿ {{ number_format($price_member/$item->booking_info->total_day,2) }}</div>   
                    @endif
                    
                    @if($is_booking)
                      <button type="{{ (session()->has('customer'))?'submit':'button' }}" class="{{ (session()->has('customer'))?'':'btn-login' }} w-100 mt-2 btn rounded bg-orange text-white" data-url="{{ url()->current() }}" data-id_branch="{{ $item->booking_info->id_branch }}" data-id_car_model="{{ $item->booking_info->id_car_model }}" data-id_car_model_year="{{ $item->booking_info->id_car_model_year }}" data-car_generation="{{ $item->booking_info->car_generation }}" data-id_model_type="{{ $item->booking_info->id_car_model_type }}" data-id_brand="{{ $item->booking_info->id_brand }}" data-id_pickup_location="{{ $item->booking_info->id_pickup_location }}" data-id_return_location="{{ $item->booking_info->id_return_location }}" data-pickup_date="{{ $item->booking_info->pickup_date }}" data-return_date="{{ $item->booking_info->return_date }}" data-pickup_time="{{ $item->booking_info->pickup_time }}" data-return_time="{{ $item->booking_info->return_time }}" data-pickup_location_title="{{ $item->booking_info->pickup_location_title}}" data-return_location_title="{{ $item->booking_info->return_location_title}}">{{ __('main.text_btn_book_now') }}</button>
                    @endif
                  </div>
                  */?>
                  <div class="col-12 text-center">
                    @if(($item->booking_info->total_day==1)&&(!$item->booking_info->total_week)&&(!$item->booking_info->total_month))
                      <h3>฿ {{ number_format($price_all,2) }}</h3>
                    @else
                      <h3>฿ {{ number_format($price_member,2) }}</h3>
                      <div class="fontsize10 text-orange">{{ __('booking.text_average_price') }} ฿ {{ number_format($price_member/$item->booking_info->total_day,2) }}</div>   
                    @endif

                    @if($is_booking)
                      <button type="submit" class="btn {{ (app()->getLocale()=='cn')?'mt-3 px-4 py-2':'mt-2 px-5 py-1' }} bg-color-gd-hover rounded-pill border-0 text-white font-weight-bold">{{ __('main.text_btn_book_now') }}</button>
                    @endif
                  </div>
                  @if($item->booking_info->grace_period_price>400)
                  <div class="col-12 text-center mt-3">
                    @if($item->booking_info->grace_period_price>400)
                    <div class="fontsize12">*{{ __('booking.text_overtime_rate') }} {{ $item->booking_info->grace_period_hours }} {{ __('main.text_hours') }} {{ ($item->booking_info->grace_period_minutes==30)?'30'. __('main.text_minute'):'' }} ({{ __('booking.text_overtime_remark') }})</div>
                    @endif
                  </div>
                  @endif
                  <div class="col-12 text-center fontsize14 mt-3 mb-2">
                    <div class="text-red mt-3">{{ $is_booking?'':$message }}</div>
                    <div class="fontsize12">*{{ __('booking.text_remark') }} : {{ __('booking.text_not_include_vat') }}</div>
                  </div>
                @endif
              </div>
            </div>
          </form>
        @endforeach
      @endforeach
    @else
    <div class="col-12 mt-5 text-center">
      <h4><span class="text-orange"><i class="fa-solid fa-magnifying-glass text-orange mr-2"></i>ไม่พบรถเช่า</span> ในวันที่คุณค้นหา</h4>
      <img src="img/login-car.png" class="w-50" alt="">
    </div>
    @endif
  </div>
  @endif
<?php /*@endif*/?>

