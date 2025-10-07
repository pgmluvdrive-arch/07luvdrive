@if(isset($data['random_car'])&&$data['random_car'])
  @php
    $begin = strtotime("today 06:00");
    $end = (isset($search['id_branch'])&&($search['id_branch']==2))?strtotime("today 22:30"):strtotime("today 24:00");
    $timestamp = time() + (60*60*2);

    if( ($timestamp>=$begin)&&($timestamp<=$end) )
      $time_twohours = (date('i')>='30')?date('H:30',$timestamp):date('H:00',$timestamp);
    else
      $time_twohours = date('H:00',strtotime('08:00'));
  @endphp
  @foreach($data['random_car'] as $car_model_data)
    @foreach($car_model_data as $item)
      @php
        $car_model_year = (array)$item->car_model_year;
        ksort($car_model_year);
        $first_car_model_year = (isset($car_model_year)&&$car_model_year)?reset($car_model_year):'';
        $last_car_model_year = (isset($car_model_year)&&$car_model_year)?end($car_model_year):'';
        $text_car_model_year = ($first_car_model_year==$last_car_model_year)?$first_car_model_year:$first_car_model_year.'-'.$last_car_model_year;
      @endphp

      @switch($item->car_model_info->car_model_year_status)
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
        $url_car_brand = str_replace(' ', '-', $item->car_model_info->car_title);
        $url_car_model = str_replace(' ', '-', $item->car_model_info->car_model_title);
        $url_car_model = str_replace('.', '-', $url_car_model);

        $car_other_info = (isset($item->car_other_info)&&$item->car_other_info)?$item->car_other_info:'';
        $car_feature = (isset($item->car_model_info->car_model_year_feature)&&$item->car_model_info->car_model_year_feature)?$item->car_model_info->car_model_year_feature:'';

        $price_all = 0;
        $price_member = 0;
        $weekly_all_price = 0;
        $weekly_member_price = 0;
        $monthly_all_price = 0;
        $monthly_member_price = 0;

        if(isset($item->daily_price->daily_price->all_price)&&($item->daily_price->daily_price->all_price))
        {
          foreach($item->daily_price->daily_price->all_price as $val_price)
          {
              $price_all = $val_price->price;
          }

          foreach($item->daily_price->daily_price->member_price as $val_price)
          {
              $price_member = $val_price->price;
          }
        }

        if(isset($item->daily_price->weekly_price->all_price)&&($item->daily_price->weekly_price->all_price))
        {
          foreach($item->daily_price->weekly_price->all_price as $val_price)
          {
              $weekly_all_price = $val_price->price;
          }

          foreach($item->daily_price->weekly_price->member_price as $val_price)
          {
              $weekly_member_price = $val_price->price;
          }
        }

        if(isset($item->daily_price->monthly_price->all_price)&&($item->daily_price->monthly_price->all_price))
        {
          foreach($item->daily_price->monthly_price->all_price as $val_price)
          {
              $monthly_all_price = $val_price->price;
          }

          foreach($item->daily_price->monthly_price->member_price as $val_price)
          {
              $monthly_member_price = $val_price->price;
          }
        }


        if(app()->getLocale()=='th')
          $car_model_type = $item->car_model_info->car_model_type_th;
        else
          $car_model_type = $item->car_model_info->car_model_type;
      @endphp

      <div class="col-6 col-lg-4 mb-4">
        <div class="bg-white rounded box-shadow-gray-hover d-inline-block">
          @if($tag_icon)
          <div class="py-1 px-3 bg-color-gd d-inline fontsize14 font-weight-bold text-white fix-tag-position">{{$tag_icon}}</div>
          @endif
          <img src="{{ url('public/'.$item->car_model_info->car_model_year_image) }}" class="card-img-fix pr-3" alt="รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, โปรโมชั่นรถเช่า, โปรโมชั่นรถเช่ารายเดือน, รถเช่ากรุงเทพรายเดือน, เช่ารถกรุงเทพขับเอง">
          <h5 class="px-2 mt-1">{{ $item->car_model_info->car_title }} {{ $item->car_model_info->car_model_title }}</h5>
          <div class="bg-light px-2">
            <div class="row fontsize14 my-3 pt-2 text-center justify-content-between">
              <div class="col"><i class="fa-solid fa-gear text-orange"></i><div class="clearfix"></div>
              @if(app()->getLocale()=='cn')
                {{ (isset($car_other_info->gear)&&$car_other_info->gear)?$car_other_info->gear:'自动' }}
              @else
                {{ (isset($car_other_info->gear)&&$car_other_info->gear)?$car_other_info->gear:'Automatic' }}
              @endif
              </div>
              <div class="col"><i class="fa-solid fa-calendar text-orange"></i></i><div class="clearfix"></div>{{ $text_car_model_year }}</div>
              <div class="col-3"><i class="fa-solid fa-user text-orange"></i><div class="clearfix"></div>{{(isset($car_other_info)&&$car_other_info)?$car_other_info->car_user:'5'}}</div>
            </div>
          </div>
          <div class="col-12 text-orange text-center fontsize12">{{ __('main.text_price_only_bkk') }}</div>
          <div class="row mt-3 mx-lg-0">
            <div class="col-6 px-0 text-center border-right font-weight-500">
              <div class="fontsize18 fontsize-xl-20 text-dark mb-2 mb-lg-3">{{ __('main.text_guest_price') }}</div>
              <div class="fontsize18 fontsize-xl-20">{{ number_format($price_all) }}<span class="fontsize14 text-dark"> {{ __('main.text_baht') }}/{{ __('main.text_day') }}</span></div>
            </div>
            <div class="col-6 px-0 text-orange text-center font-weight-500">
              <div class="fontsize18 fontsize-xl-20 text-dark mb-2 mb-lg-3"><span class="text-orange font-weight-bold">{{ __('main.text_member_price') }}</div>
              <div class="fontsize18 fontsize-xl-20">{{ number_format($price_member) }}<span class="fontsize14 text-dark"> {{ __('main.text_baht') }}/{{ __('main.text_day') }}</span></div>
            </div>
            <div class="col-5 ml-3 ml-lg-0 col-lg-6 py-3 text-center mt-3 bg-light border-bottom">
              <h6 class="mt-3">{{ __('main.text_weekly_price') }}</h6>
              @if($weekly_all_price)
              <h4 class="mb-0">{{ number_format($weekly_all_price) }}</h4>
              <div class="fontsize14"> {{ __('main.text_baht') }}/{{ __('main.text_week') }}</div>
              @else
              <div class="text-danger">ยังไม่เปิดขายค่ะ</div>
              @endif
            </div>
            <div class="col-6 py-3 text-center mt-3 bg-light border-bottom">
              <h6 class="mt-3">{{ __('main.text_monthly_price') }}</h6>
              <h4 class="mb-0 font-weight-bold">{{ number_format($monthly_all_price) }}</h4>
              <div class="fontsize14"> {{ __('main.text_baht') }}/{{ __('main.text_month') }}</div>
              <div class="py-0 px-3 bg-orange d-inline fontsize12 font-weight-bold text-white fix-tag-position-bestprice"><i class="fa-solid fa-thumbs-up fontsize20"></i> {{ __('main.text_best_price') }}</div>
            </div>
            <div class="col-12 text-center my-4">
              <form id="frm-{{ $item->car_model_info->id_brand }}-{{ $item->car_model_info->id_car_model }}-{{ $text_car_model_year }}" action="{{ url('booking/'.app()->getLocale().'/'.strtolower($url_car_brand).'/'.strtolower($url_car_model.'/'.$text_car_model_year)) }}" method="post">
                {{ csrf_field() }}
                <input type="hidden" name="id_branch"value="1">
                <input type="hidden" name="id_pickup_location"value="1">
                <input type="hidden" name="id_return_location" value="1">
                <input type="hidden" name="pickup_date"value="{{ date('Y-m-d') }}">
                <input type="hidden" name="return_date" value="{{ date('Y-m-d', strtotime('+1 day')) }}">
                <input type="hidden" name="pickup_time" value="{{ date('H:i', strtotime($time_twohours)) }}">
                <input type="hidden" name="return_time" value="{{ date('H:i', strtotime($time_twohours)) }}">       
                <input type="hidden" name="id_brand" value="{{ $item->car_model_info->id_brand }}">
                <input type="hidden" name="id_car_model" value="{{ $item->car_model_info->id_car_model }}">
                <input type="hidden" name="id_car_model_year" value="{{ $item->car_model_info->id_car_model_year }}">
                <input type="hidden" name="price_all" value="{{ $price_all }}">
                <input type="hidden" name="price_member" value="{{ $price_member }}">
                <input type="hidden" name="car_generation" value="{{ $text_car_model_year }}">
                <input type="hidden" name="id_model_type" value="{{ $item->car_model_info->id_model_type }}">
                <input type="hidden" name="pickup_location_title" value="บิ๊กซีวงศ์สว่าง ฟรี">
                <input type="hidden" name="return_location_title" value="บิ๊กซีวงศ์สว่าง ฟรี">
                <input type="hidden" name="step" value="1"> 
                <button type="submit" class="btn box-shadow-gray-hover rounded-pill fontsize20 px-5 bg-dark-gray-hover border-0 text-white">{{ __('main.text_btn_book_now') }}</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  @endforeach
@endif