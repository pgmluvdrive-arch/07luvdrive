<div class="col-12 px-0 mt-3">
@if(isset($data['location_type'][$data['request']['province']]))
  @foreach($data['location_type'][$data['request']['province']] as $id_location_type =>  $val)
  <button type="button" id="location_type_{{ $id_location_type }}" class="btn mb-2 rounded-pill bg-dark-gray-hover border-0 text-white btn_location_type {{ ($data['request']['id_location_type']==$id_location_type)?'active':'' }}" data-id_province="{{$val['id_province']}}" data-id_location_type="{{ $id_location_type }}" data-select_pickup="{{ (isset($data['request'])&&($data['request']['select_pickup']==1))?1:0 }}" data-select_return="{{ (isset($data['request'])&&($data['request']['select_pickup']==1))?0:1 }}">{{ (app()->getLocale()=='th')?$val['location_type_title']:((app()->getLocale()=='en')?$val['location_type_title_en']:$val['location_type_title_cn']) }}</button>
  @endforeach
@endif
</div>
<div class="clearfix"></div>
<div class="col-12 mt-3">
  <div class="row box-location-type">
  @if(isset($data['location'][$data['request']['province']][$data['request']['id_location_type']]['location']))
    @foreach($data['location'][$data['request']['province']][$data['request']['id_location_type']]['location'] as $item_location)
      <div class="col-6 py-1 px-0"><a href="javascript:void(0)" class="select_location" data-id_province="{{$data['request']['province']}}" data-id_location_type="{{$data['request']['id_location_type']}}" data-id_car_location="{{$item_location->id_car_location}}" data-car_location_title="{{ (app()->getLocale()=='th')?$item_location->car_location_title:$item_location->car_location_title_en }}"> {{ (app()->getLocale()=='th')?$item_location->car_location_title:((app()->getLocale()=='en')?$item_location->car_location_title_en:$item_location->car_location_title_cn) }}</a></div>
    @endforeach
  @elseif($data['location'][$data['request']['province']])
    @foreach($data['location'][$data['request']['province']] as $item_location_type)
      @foreach($item_location_type['location'] as $item_location)
      <div class="col-6 py-1 px-0"><a href="javascript:void(0)" class="select_location" data-id_province="{{$data['request']['province']}}" data-id_location_type="{{$data['request']['id_location_type']}}" data-id_car_location="{{$item_location->id_car_location}}" data-car_location_title="{{ (app()->getLocale()=='th')?$item_location->car_location_title:$item_location->car_location_title_en }}"> {{ (app()->getLocale()=='th')?$item_location->car_location_title:((app()->getLocale()=='en')?$item_location->car_location_title_en:$item_location->car_location_title_cn) }}</a></div>
      @endforeach
    @endforeach
  @endif
  </div>
</div>
