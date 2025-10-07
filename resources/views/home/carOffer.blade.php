<div class="row mt-5">
  <div class="col-12 col-md-5 col-lg-7 mt-4">
    <h3 class=" break-border-bottom">{{ __('main.title_car_offer') }}</h3>
    <h6 class="mb-2">{{ __('home.detail_car_offer') }}</h6>
  </div>
    <ul class="nav col-12 col-md-7 col-lg-5 mt-4 pr-0 justify-content-end brand-car">
      <li class="nav-item pr-3 mr-3 break-border-righ">
        <button type="button" class="btn-brand px-0 border-0 img-size-50 text-center bg-color-gd-hover rounded-circle font-weight-bold text-white padding-top-5 active" data-id_brand="0">ALL</button>
      </li>
      @if(isset($data['car_brand']))
        @foreach($data['car_brand'] as $item)
        <li class="nav-item mr-3">
          <button type="button" class="btn-brand px-0 border-0 img-size-50 text-center bg-color-gd-hover rounded-circle padding-top-5" data-id_brand="{{$item->id}}"><img src="{{url('public/assets/images/icon/'.strtolower($item->car_title).'-logo.png')}}" class="img-size-30"></button>
        </li>
        @endforeach
      @endif
    </ul>
  </div>
  <div class="content-loading"></div>
  <div id="content" class="row mt-5">
    @include('home.carAllBrand')
  </div>
