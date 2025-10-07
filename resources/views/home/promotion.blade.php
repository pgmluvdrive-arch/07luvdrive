<div class="bg-fcfcfc mt-5 py-5">
  <section class="container">
    <div class="row">
      <div class="col-8">
        <h3 class="px-0 break-border-bottom">{{ __('home.title_promotion_for_you') }}</h3>
        <h6 class="mb-4">{{ __('home.detail_promotion') }}</h6>
      </div>
      <div class="col-4 text-right">
          <a href="{{url('promotion/'.app()->getLocale())}}" class="btn rounded-pill border-0 bg-color-gd-hover box-shadow-main-hover text-white">{{ __('main.text_read_more') }}</a>
      </div>
      <div class="col-12">
        <div class="promotion-slide owl-carousel">
          @if(isset($data['promotion']))
            @foreach($data['promotion'] as $item)
              <img class="d-block w-100" src="{{url('public/'.$item->banner_path)}}" title="รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, โปรโมชั่นรถเช่า, โปรโมชั่นรถเช่ารายเดือน, รถเช่ากรุงเทพรายเดือน, เช่ารถกรุงเทพขับเอง">
            @endforeach
          @endif
        </div>
      </div>
    </div>
  </section>
</div>