@if((new \Jenssegers\Agent\Agent())->isDesktop())
  <div class="bg-fade"></div>
  <div class="p-3 bg-white box-shadow-gray rounded w-75 location_select_box" style="">
    <div class="row">
      <div class="col-12 text-right d-flex justify-content-between">
        <h5 class="text-orange py-2">{{ (isset($data['request'])&&($data['request']['select_pickup']==1))? __('main.pickup_location') : __('main.dropoff_location') }}</h5>
        <a href="javascript:void(0)" class="close-location-box"><i class="fa-solid fa-circle-xmark fontsize26 text-orange"></i></a>
      </div>
      <div class="col-2 px-0 border-right bg-light location_main">
      @if(isset($data['location_province'])&&$data['location_province'])
        @foreach($data['location_province'] as $id_province => $item)
          @if($id_province==1)
            @php $province_name = (app()->getLocale()=='th')?'กรุงเทพฯและปริมณฑล':((app()->getLocale()=='en')?'Bangkok Metropolitan Region':'曼谷和周围') @endphp
          @else
            @php $province_name = (app()->getLocale()=='th')?$item['province_name']:((app()->getLocale()=='en')?$item['province_name_en']:$item['province_name_cn']) @endphp
          @endif
          <button type="button" class="btn col-12 py-2 border-bottom btn_province_location {{ ($data['request']['province']==$id_province)?'active':'' }}" data-id_province="{{$id_province}}" data-id_province="{{$id_province}}" data-id_location_type="{{$data['request']['id_location_type']}}" data-select_pickup="{{ (isset($data['request'])&&($data['request']['select_pickup']==1))?1:0 }}" data-select_return="{{ (isset($data['request'])&&($data['request']['select_pickup']==1))?0:1 }}">{{$province_name}}
            @if($id_province!=1)
            <img src="{{ url('public/assets/images/tag-new-branch.png') }}" class="img-tag-branch animation-flash-3 ml-1">
            @endif
          </button>
        @endforeach
      @endif
      </div>
      @if(isset($data['location'][$data['request']['province']][$data['request']['id_location_type']])&&$data['location'][$data['request']['province']][$data['request']['id_location_type']])
      <div class="col-10 location_content {{ (isset($data['location'][$data['request']['province']][$data['request']['id_location_type']])&&$data['location'][$data['request']['province']][$data['request']['id_location_type']])?'active':'' }}">
        <div class="col-12 px-0 ">
        @if(isset($data['location_type'][$data['request']['province']]))
          @foreach($data['location_type'][$data['request']['province']] as $id_location_type =>  $val)
          <button type="button" class="btn mb-2 rounded-pill bg-dark-gray-hover border-0 text-white btn_location_type {{ ($data['request']['id_location_type']==$id_location_type)?'active':'' }}" data-id_province="{{$val['id_province']}}" data-id_location_type="{{$id_location_type}}" data-select_pickup="{{ (isset($data['request'])&&($data['request']['select_pickup']==1))?1:0 }}" data-select_return="{{ (isset($data['request'])&&($data['request']['select_pickup']==1))?0:1 }}">{{ (app()->getLocale()=='th')?$val['location_type_title']:((app()->getLocale()=='en')?$val['location_type_title_en']:$val['location_type_title_cn']) }}</button>
          @endforeach
        @endif
        </div>
        <div class="col-12 mt-4 location_content_choice {{ (isset($data['location'][$data['request']['province']][$data['request']['id_location_type']])&&$data['location'][$data['request']['province']][$data['request']['id_location_type']])?'active':'' }}">
            <div class="row">
            @if(isset($data['location'][$data['request']['province']][$data['request']['id_location_type']]['location'])&&$data['location'][$data['request']['province']][$data['request']['id_location_type']]['location'])
              @foreach($data['location'][$data['request']['province']][$data['request']['id_location_type']]['location'] as $item_location)
                <div class="col-4 py-1"><a href="javascript:void(0)" class="select_location" data-id_province="{{$data['request']['province']}}" data-id_location_type="{{$data['request']['id_location_type']}}" data-id_car_location="{{$item_location->id_car_location}}" data-car_location_title="{{$item_location->car_location_title}}"> {{ (app()->getLocale()=='th')?$item_location->car_location_title:((app()->getLocale()=='en')?$item_location->car_location_title_en:$item_location->car_location_title_cn) }}</a></div>
              @endforeach
            @endif
          </div>
        </div>
      </div>
      @else
        <div class="col-10 text-center">
          <h4>ขออภัยค่ะ สาขานี้ปิดรับจองชั่วคราวค่ะ</h4>
          <h4>Sorry, this branch is temporarily closed for reservations.</h4>
          <img src="{{ url('public/assets/images/mascot-sad.png') }}" class="w-20">
        </div>
      @endif
    </div>
  </div>
@else
<div class="col-12 py-3 bg-white rounded-top box-shadow-gray pickup-box" style="bottom: 0px; overflow: auto; max-height: 90%;">
  <div class="row pb-2">
    <div class="col-6">
      <h6 class="text-orange">{{ (isset($data['request'])&&($data['request']['select_pickup']==1))? __('main.pickup_location') : __('main.dropoff_location') }}</h6>
    </div>
    <div class="col-6 text-right"><a href="javascript:void(0)" class="close-location-box"><i class="fa-solid fa-circle-xmark fontsize26 text-orange"></i></a></div>
  </div>
  <div class="location-menu mt-2">
    @if(isset($data['location_province'])&&$data['location_province'])
      @foreach($data['location_province'] as $id_province => $item)
        @if($id_province==1)
          @php $province_name = (app()->getLocale()=='th')?'กรุงเทพฯและปริมณฑล':((app()->getLocale()=='en')?'Bangkok Metropolitan Region':'曼谷和周围') @endphp
        @else
          @php $province_name = (app()->getLocale()=='th')?$item['province_name']:((app()->getLocale()=='en')?$item['province_name_en']:$item['province_name_cn']) @endphp
        @endif
        <button type="button" class="col-12 btn py-3 border-0 rounded-0 pointer bg-light text-left btn_province_location {{ ($data['request']['province']==$id_province)?'active':'' }}" data-id_province="{{$id_province}}" data-province_name="{{ $province_name }}" data-id_province="{{$id_province}}" data-id_location_type="{{$data['request']['id_location_type']}}" data-select_pickup="{{ (isset($data['request'])&&($data['request']['select_pickup']==1))?1:0 }}" data-select_return="{{ (isset($data['request'])&&($data['request']['select_pickup']==1))?0:1 }}">{{ $province_name }}
          @if($id_province!=1)
            <img src="{{ url('public/assets/images/tag-new-branch.png') }}" class="img-tag-branch animation-flash-3">
            @endif
        </button>
      @endforeach
    @endif
  </div>
  <div class="location_content" style="display: none;">
    <a href="javascript:void(0)" class="province_back"><h5 class="text-province-name"></h5></a>
    <div class="box-location-type">
      @include('layouts.boxLocationType')
    </div>
  </div>
</div>
@endif
