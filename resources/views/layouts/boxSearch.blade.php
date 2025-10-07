@php
  $begin = strtotime("today 06:00");
  $end = (isset($search['id_branch'])&&($search['id_branch']==2))?strtotime("today 22:30"):strtotime("today 24:00");
  $timestamp = time() + (60*60*2);

  if( ($timestamp>=$begin)&&($timestamp<=$end) )
  {
    $pickup_date = date('Y-m-d');
    $return_date = date('Y-m-d', strtotime('+2 days'));

    $time_twohours = (date('i')>='30')?date('H:30',$timestamp):date('H:00',$timestamp);
  }
  else
  {
    $pickup_date = date('Y-m-d', strtotime('+1 days'));
    $return_date = date('Y-m-d', strtotime('+2 days'));
    $time_twohours = date('H:00',strtotime('08:00'));
  }

  if(isset($data['location'])&&$data['location'])
  {
    foreach($data['location'] as $item)
    {
      if($item->id_car_location==1)
      {
        $id_location_default = $item->id_car_location;
        $pickup_car_location_title = (app()->getLocale()=='th')?$item->car_location_title:$item->car_location_title_en;
        $return_car_location_title = (app()->getLocale()=='th')?$item->car_location_title:$item->car_location_title_en;
        break;
      }
    }
  }
@endphp
<form id="frm-search" action="{{ (isset($data['search_data']['url'])&&$data['search_data']['url'])?$data['search_data']['url'].app()->getLocale():url('find-car/'.app()->getLocale()) }}" method="post">
  <input type="hidden" name="id_branch" value="{{ (isset($data['search_data']['id_branch'])&&$data['search_data']['id_branch'])?$data['search_data']['id_branch']:'' }}">
  <input type="hidden" name="id_brand" value="{{ (isset($data['search_data']['id_brand'])&&$data['search_data']['id_brand'])?$data['search_data']['id_brand']:'' }}">
  <input type="hidden" name="id_car_model" value="{{ (isset($data['search_data']['id_car_model'])&&$data['search_data']['id_car_model'])?$data['search_data']['id_car_model']:'' }}">
  <input type="hidden" name="id_car_model_year" value="{{ (isset($data['search_data']['id_car_model_year'])&&$data['search_data']['id_car_model_year'])?$data['search_data']['id_car_model_year']:'' }}">
  <input type="hidden" name="id_model_type" value="{{ (isset($data['search_data']['id_car_model_year'])&&$data['search_data']['id_model_type'])?$data['search_data']['id_model_type']:'' }}">
  <input type="hidden" name="car_generation" value="{{ (isset($data['search_data']['car_generation'])&&$data['search_data']['car_generation'])?$data['search_data']['car_generation']:'' }}">
  {{ csrf_field() }}
  @if((new \Jenssegers\Agent\Agent())->isDesktop())
    <div class="col-12 my-5">
      <div class="row bg-white box-shadow-main rounded p-4 pb-5">
        <h4 class="font-weight-bold text-orange mb-3">{{ __('main.title_search_find_car') }}</h4>
        <div id="box-serach" class="row no-gutters mx-auto mt-4">
          <div class="location-loading"></div>
          <div class="show_location" style="z-index: 9;"></div>
          <div class="col-6 col-xl-2 mb-3">
            <div class="row mx-0">
              <div class="col-12 px-xl-0">
                <label class="font-weight-bold"><i class="fa-solid fa-location-dot mr-2 text-orange"></i>{{ __('main.pickup_location') }}</label>
                <input type="hidden" name="id_pickup_location" class="pickup_location" value="{{ (isset($data['search_data'])&&$data['search_data'])?$data['search_data']['pickup_location']:$id_location_default }}">
                <input type="text" class="form-control col-xl-11 col-12 rounded-0 pointer border-bottom px-0" id="pickup_location" placeholder="{{ __('main.dropoff_location') }}" data-id_province="1" data-id_location_type="2" data-select_pickup="1" data-select_return="0" name="pickup_location_title" value="{{ (isset($data['search_data'])&&($data['search_data']))?$data['search_data']['pickup_location_title']:$pickup_car_location_title }}">
              </div>
            </div>
          </div>
          <div class="col-6 col-xl-2 mb-3">
            <div class="row mx-0">
              <div class="col-12 px-xl-0">
                <label class="font-weight-bold"><i class="fa-solid fa-location-dot mr-2 text-orange"></i>{{ __('main.dropoff_location') }}</label>
                <input type="hidden" name="id_return_location" class="return_location" value="{{ (isset($data['search_data'])&&$data['search_data'])?$data['search_data']['return_location']:$id_location_default }}">
                <input type="text" class="form-control col-xl-11 col-12 rounded-0 pointer border-bottom px-0" id="return_location" placeholder="{{ __('main.dropoff_location') }}" data-id_province="1" data-id_location_type="2" data-select_pickup="0" data-select_return="1" name="return_location_title" value="{{ (isset($data['search_data'])&&($data['search_data']))?$data['search_data']['return_location_title']:$return_car_location_title }}">
              </div>
            </div>
          </div>
          <div class="col-6 col-xl-4">
            <div class="box-datetime-container">
              <div class="row mx-0">
                <div class="col-6">
                  <input type="hidden" name="pickup_date" class="pickup-date" value="{{ (isset($data['search_data'])&&$data['search_data'])?date('Y-m-d', strtotime($data['search_data']['pickup_date'])):$pickup_date }}">
                  <input type="hidden" id="calendar-rent" data-theme="orange">
                  <label class="font-weight-bold"><i class="fa-solid fa-calendar-days mr-2 text-orange"></i>{{ __('main.pickup_date') }}</label>
                  <input type="text" id="pickup_date" class="form-control rounded-0 border-bottom px-0">
                </div>
                <div class="col-6">
                  <input type="hidden" name="return_date" class="return-date" value="{{ (isset($data['search_data'])&&$data['search_data'])?date('Y-m-d', strtotime($data['search_data']['return_date'])):$return_date }}">
                  <label class="font-weight-bold"><i class="fa-solid fa-calendar-days mr-2 text-orange"></i>{{ __('main.dropoff_date') }}</label>
                  <input type="text" id="return_date" class="form-control rounded-0 border-bottom px-0">
                </div>
              </div>
            </div>
          </div>
          <div class="col-3 col-xl-2">
            <div class="row mx-0">
              <div class="col-12">
                <label class="font-weight-bold"><i class="fa-solid fa-clock mr-2 text-orange"></i>{{ __('main.pickup_time') }}</label>
                <div class="input-group">
                  <input type="text" id="pickup_time" name="pickup_time" class="form-control border-top-0 border-left-0 border-right-0 rounded-0 text-left px-0" placeholder="--:--" data-pickup_time="{{ (isset($data['search_data'])&&$data['search_data'])?$data['search_data']['pickup_time']:$time_twohours }}" value="{{ (isset($data['search_data'])&&$data['search_data'])?$data['search_data']['pickup_time']:$time_twohours }}">
                  <span class="input-group-append">
                      <div class="input-group-text bg-transparent border-0 icon-input text-secondary"><i class="fas fa-clock"></i></div>
                  </span>
                </div>
              </div>
            </div>
          </div>
          <div class="col-3 col-xl-2">
            <div class="row mx-0">
              <div class="col-12">
                <label class="font-weight-bold"><i class="fa-solid fa-clock mr-2 text-orange"></i>{{ __('main.dropoff_time') }}</label>
                <div class="input-group">
                  <input type="text" id="return_time" name="return_time"class="form-control border-top-0 border-left-0 border-right-0 rounded-0 text-left px-0" placeholder="--:--" value="{{ (isset($data['search_data'])&&$data['search_data'])?$data['search_data']['return_time']: $time_twohours }}">
                  <span class="input-group-append">
                      <div class="input-group-text bg-transparent border-0 icon-input text-secondary"><i class="fas fa-clock"></i></div>
                  </span>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12 text-right">
            <div class="col-11 position-absolute margin-top-20 btn-submit-search">
             <button type="submit" class="btn width-180 rounded-pill bg-color-gd-hover box-shadow-main text-white fontsize18 fontsize-lg-20 font-weight-bold">{{ __('main.btn_find_car') }}</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  @else
  <div class="row pt-3">
    <div class="show_location" style="z-index: 9;"></div>
    <div class="col-12 form-group">
      <h4><i class="fa-solid fa-location-dot mr-2 text-orange"></i>{{ __('main.pickup_location') }}</h4>
      <input type="hidden" name="id_pickup_location" class="pickup_location" value="{{ (isset($data['search_data'])&&$data['search_data'])?$data['search_data']['pickup_location']:$id_location_default }}">
      <input type="text" class="fontsize18 form-control border-bottom rounded-0 bg-transparent" id="pickup_location" placeholder="เลือกสถานที่รับรถ" data-id_province="1" data-id_location_type="2" data-select_pickup="1" data-select_return="0" name="pickup_location_title" value="{{ (isset($data['search_data'])&&($data['search_data']))?$data['search_data']['pickup_location_title']:$pickup_car_location_title }}">
    </div>
    <div class="col-12 form-group mt-3">
      <h4><i class="fa-solid fa-location-dot mr-2 text-orange"></i>{{ __('main.dropoff_location') }}</h4>
      <input type="hidden" name="id_return_location" class="return_location" value="{{ (isset($data['search_data'])&&$data['search_data'])?$data['search_data']['return_location']:$id_location_default }}">
      <input type="text" class="fontsize18 form-control border-bottom rounded-0 bg-transparent" id="return_location" placeholder="เลือกสถานที่คืนรถ" data-id_province="1" data-id_location_type="2" data-select_pickup="0" data-select_return="1" name="return_location_title" value="{{ (isset($data['search_data'])&&($data['search_data']))?$data['search_data']['return_location_title']:$return_car_location_title }}">
    </div>
    <div class="col-12 text-center"><img src="{{ url('public/assets/images/carbg4.jpg') }}" class="w-50"></div>
    <div class="col-12 box-datetime-container text-center mt-2 mb-5 pt-4 pb-5">
      <div class="row mx-0">
        <div class="col-6 pb-2">
          <input type="hidden" name="pickup_date" class="pickup-date" value="{{ (isset($data['search_data'])&&$data['search_data'])?date('Y-m-d', strtotime($data['search_data']['pickup_date'])):$pickup_date }}">
          <input type="hidden" id="calendar-rent" data-theme="orange">
          <label class="text-orange mb-0 fontsize18"><i class="fa-solid fa-calendar-days mr-2"></i> {{ __('main.pickup_date') }}</label>
          <div class="clearfix"></div>
          <h1 id="pickup_date" class="text-pickup-date font-weight-bold"></h1>
          <div class="clearfix"></div>
          <span class="text-pickup-month fontsize18"></span>
        </div>
        <div class="col-6 pb-2">
          <input type="hidden" name="return_date" class="return-date" value="{{ (isset($data['search_data'])&&$data['search_data'])?date('Y-m-d', strtotime($data['search_data']['return_date'])):$return_date }}">
          <label class="text-orange mb-0 fontsize18"><i class="fa-solid fa-calendar-days mr-2"></i> {{ __('main.dropoff_date') }}</label>
          <div class="clearfix"></div>
          <h1 id="return_date" class="text-return-date font-weight-bold"></h1>
          <div class="clearfix"></div>
          <span class="text-return-month fontsize18"></span>
        </div>
      </div>
      <div class="row mx-0">
        <div class="col-6 pt-4 px-0">
          <label class="text-orange mb-0 fontsize18"><i class="fa-solid fa-clock"></i> {{ __('main.pickup_time') }}</label>
          <div class="clearfix"></div>
          <div class="input-group align-items-center justify-content-center">
            <input type="text" id="pickup_time" name="pickup_time" class="w-60 fontsize40 border-0 rounded-0 text-center px-0 ui-timepicker-input" placeholder="--:--" value="{{ (isset($data['search_data'])&&$data['search_data'])?$data['search_data']['pickup_time']:$time_twohours }}">
            <span class="mt-3 ml-2 text-pickup-timezone"></span>
          </div>
          <div class="clearfix"></div>
        </div>
        <div class="col-6 pt-4 px-0">
          <label class="text-orange mb-0 fontsize18"><i class="fa-solid fa-clock"></i> {{ __('main.dropoff_time') }}</label>
          <div class="clearfix"></div>
          <div class="input-group align-items-center justify-content-center">
            <input type="text" id="return_time" name="return_time"class="w-60 fontsize40 border-0 rounded-0 text-center px-0 ui-timepicker-input" placeholder="--:--" value="{{ (isset($data['search_data'])&&$data['search_data'])?$data['search_data']['return_time']: $time_twohours }}"><span class="mt-3 ml-2 text-return-timezone"></span>
          </div>
          <div class="clearfix"></div>
        </div>
      </div>
      <div class="col-12 mt-3 text-center">
          <button type="submit" class="btn bg-color-gd rounded border-0 text-white py-2 w-75"><i class="fa-solid fa-magnifying-glass"></i> {{ __('main.btn_find_car') }}</button>
      </div>
    </div>
  </div>
  @endif
</form>