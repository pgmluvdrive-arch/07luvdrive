<div id="homeSlide" class="home-slider carousel slide" data-ride="carousel">
  <div class="carousel-inner">
    @if(isset($data['promotion']))
      @foreach($data['promotion'] as $key => $item)
      <div class="carousel-item img-blur {{ $key==0?'active':'' }}">
        <img class="d-block w-100" src="{{url('public/'.$item->banner_path)}}" alt="รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, โปรโมชั่นรถเช่า, โปรโมชั่นรถเช่ารายเดือน, รถเช่ากรุงเทพรายเดือน, เช่ารถกรุงเทพขับเอง">
      </div>
      @endforeach
    @endif
    
  </div>
  <a class="carousel-control-prev" href="#homeSlide" id="p_button" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"  ></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#homeSlide" id="n_button" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true" ></span>
    <span class="sr-only">Next</span>
  </a>
</div>
