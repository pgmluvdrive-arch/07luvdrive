@if((new \Jenssegers\Agent\Agent())->isDesktop())
<div class="{{ (request()->segment(2) == 'modal-exchange-reward')?'':'box-shadow-gray' }} rounded px-4 pt-4 pb-5">
  <h4 class="col-12 px-0 break-border-bottom m-0"><a href="{{ url('profile/'.app()->getLocale()) }}"><span class="font-weight-bold fontsize20 px-3 d-lg-none text-orange"><i class="fa-solid fa-bars"></i></span> </a> {{ __('customer.title_redeem_reward') }}</h4>
  <div class="content-loading"></div>
  @if(isset($data['reward'])&&$data['reward'])
    @foreach($data['reward'] as $item)
      @php $coupon_disable = ($data['customer']->point>=$item->reward_minimum_point)?'':'coupon-disable' @endphp
    <div class="col-12 mt-4 border-orange rounded {{ $coupon_disable }}">
      <div class="row align-items-center">
        <div class="col-4 col-lg-3 py-3 bg-color-gd text-center d-flex align-items-center">
          <i class="col-12 left-0 text-center text-white fa-solid fa-ticket-simple fontsize100 p-0"></i>
          <h2 class="col-12 text-center text-dark position-absolute left-0 coupon-text-fix" style="z-index:1;margin-top:0!important;">฿{{ number_format($item->reward_amount) }}</h2>
        </div>
        <div class="col-4 col-lg-5">
          <h5 class="text-orange">{{ $item->reward_title }}</h5>
          <p>{{ __('customer.text_use_redeem') }} {{ number_format($item->reward_minimum_point) }} {{ __('customer.text_point') }}</p>
        </div>
        <div class="col-4 col-lg-4">
          @if($data['customer']->point >= $item->reward_minimum_point)
            <button type="button" class="btn-exchange btn btn-block rounded bg-color-gd-hover-rounded border-0 text-white d-inline-block" data-id_reward="{{ $item->id_reward }}" data-customer_point="{{ $data['customer']->point }}" data-reward_point="{{ $item->reward_minimum_point }}">{{ __('customer.text_btn_redeem_now') }}</button>
          @else
            @php 
            $progress_point = $item->reward_minimum_point - $data['customer']->point;
            $progress_percent = ($data['customer']->point * 100)/$item->reward_minimum_point;
            @endphp
            <h6>{{ __('customer.text_missing_point') }} <span class="text-orange">{{ number_format($progress_point) }}</span> {{ __('customer.text_point') }}</h6>
            <div class="progress w-100">
              <div class="progress-bar progress-bar-orange" role="progressbar" style="width: {{{ round($progress_percent) }}}%;" aria-valuenow="{{ $data['customer']->point }}" aria-valuemin="0" aria-valuemax="{{ $item->reward_minimum_point }}">{{ number_format($progress_percent) }}%</div>
            </div>
          @endif
        </div>
      </div>
    </div>
    @endforeach
  @endif

  @if(isset($data['gift'])&&$data['gift'])
    @foreach($data['gift'] as $item)
      <div class="col-12 mt-4 border-orange rounded {{ $coupon_disable }}">
      <div class="row align-items-center">
        <div class="col-4 col-lg-3 py-3 bg-color-gd text-center d-flex align-items-center">
          <a href="{{ url('public/'.$item->reward_file) }}" data-lightbox="image-{{ $item->id_reward }}" data-title="{{ $item->reward_title }}"><img src="{{ url('public/'.$item->reward_file) }}" class="img-fluid rounded"></a>
        </div>
        <div class="col-4 col-lg-5">
          <h5 class="text-orange">{{ $item->reward_title }}</h5>
            <div>{{ __('customer.text_use_redeem') }} {{ number_format($item->reward_minimum_point) }} {{ __('customer.text_point') }}</div>
        </div>
        <div class="col-4 col-lg-4">
          @if($data['customer']->point >= $item->reward_minimum_point)
            <a href="{{ url('customer/exchange-gifts-premium/'.app()->getLocale().'?id_reward='.$item->id_reward.'&reward_category='.$item->reward_category)}}" class="btn-exchange-gift btn btn-block rounded bg-color-gd-hover-rounded border-0 text-white d-inline-block">แลก</a>
          @else
            @php 
            $progress_point = $item->reward_minimum_point - $data['customer']->point;
            $progress_percent = ($data['customer']->point * 100)/$item->reward_minimum_point;
            @endphp
            <h6>{{ __('customer.text_missing_point') }} <span class="text-orange">{{ number_format($progress_point) }}</span> {{ __('customer.text_point') }}</h6>
            <div class="progress w-100">
              <div class="progress-bar progress-bar-orange" role="progressbar" style="width: {{{ round($progress_percent) }}}%;" aria-valuenow="{{ $data['customer']->point }}" aria-valuemin="0" aria-valuemax="{{ $item->reward_minimum_point }}">{{ number_format($progress_percent) }}%</div>
            </div>
          @endif
        </div>
      </div>
    </div>
    @endforeach
  @endif

  @if( (strtotime(date('Y-m-d 23:59:59')) >= strtotime('2023-03-16 00:00:00')) && (strtotime(date('Y-m-d 23:59:59')) <= strtotime('2023-03-31 23:59:59')) )
    @php  
    $today_use = 0;
    $today_use_5 = 0;
    if(isset($data['customer_exchange_gifts'])&&$data['customer_exchange_gifts'])
    {      
      if(count($data['customer_exchange_gifts'])<5)
      {
          $text_play = 'เหลืออีก '.(5-count($data['customer_exchange_gifts'])).' สิทธิ์';

          if(($data['customer']->point>500)&&(5-count($data['customer_exchange_gifts'])==5))
            $today_use_5 = 0;
          else
          if(count($data['customer_exchange_gifts'])!=5)
            $today_use_5 = 1;
      }
      else
      {
        $today_use = 1;
        $today_use_5 = 1;
        $text_play = 'สุ่มครบ 5 ครั้งแล้ว ลุ้นใหม่วันพรุ่งนี้ค่ะ';
      }
    }
    else
      $text_play = '';
    @endphp
    <div class="box-loading-random"></div>
    <div class="show-random-code" style="z-index: 5;"></div>
    <div class="col-12 mt-4 border-orange rounded">
      <div class="row align-items-center">
        <div class="col-4 col-lg-3 py-3 bg-color-gd text-center d-flex align-items-center justify-content-center">
          <img src="{{ url('public/assets/images/icon/icon-luvdrive-5-year.png') }}" width="120px">
        </div>
        <div class="col-4 col-lg-5">
          <h5 class="text-orange">กิจกรรมเลิฟไดร์ฟครบรอบ 5 ปี</h5>
          <p class="fontsize12">กดลุ้นรับสิทธิ์ฟรี 5 ครั้ง/วัน (100 คะแนน = 1 สิทธิ์)</p>
        </div>
        <div class="col-4 col-lg-4">
            <div class="fontsize12 font-weight-500">{{ $text_play }}</div>
            <div class="d-flex justify-content-between">
              <button type="button" class="{{ ($data['customer']->point>=100)?'btn-exchange-gifts':'' }} btn rounded bg-color-gd-hover-rounded border-0 text-white d-inline-block" {{ (($today_use)||($data['customer']->point<100))?'disabled':'' }} data-customer_point="100" data-item_gifts="1" data-reward_point="100">สุ่ม 1 ครั้ง</button>
              <button type="button" class="{{ ($data['customer']->point>=500)?'btn-exchange-gifts':'' }} btn rounded bg-color-gd-hover-rounded border-0 text-white d-inline-block" {{ (($today_use_5)||($data['customer']->point<500))?'disabled':'' }} data-customer_point="500" data-item_gifts="5" data-reward_point="500">สุ่ม 5 ครั้ง</button>
            </div>
        </div>
      </div>
    </div>
  @endif
  <div class="col-12 px-0 mt-4">
    <div class="col-12 px-0 mt-5 mb-4">
      <div class="border-bottom-orange">
      </div>
    </div>
    <div class="text-danger font-weight-bold">เงื่อนไขการใช้โค้ดส่วนลด :</div>
    <ul>
      <li style="list-style: disc;">โค้ดส่วนลดที่ได้จากการแลกของรางวัล สามารถใช้ได้ 1 ครั้งต่อ 1 การจองเท่านั้น</li>
      <li style="list-style: disc;">โค้ดส่วนลดที่ได้จากการแลกของรางวัล มีอายุ 1 เดือนนับจากวันที่กดแลกของรางวัล</li>
      <li style="list-style: disc;">โค้ดส่วนลดใช้สำหรับการจองตั้งแต่ 2 วันขึ้นไป ไม่เข้าร่วมการจองช่วงวันหยุดนักขัตฤกษ์และเทศกาล รวมถึงไม่เข้าร่วมการจองแบบรายสัปดาห์และรายเดือน</li>
      <li style="list-style: disc;">คะแนนสะสมที่ใช้แลกของรางวัลแล้ว ไม่สามารถขอคืนได้ไม่ว่ากรณีใดๆ ทั้งสิ้น และบริษัทฯ จะไม่รับผิดชอบใดๆ</li>
    </ul>
</div>
@else
<div class="pt-4">
  <h4 class="col-12 px-0 break-border-bottom m-0"><a href="{{ url('profile/'.app()->getLocale())}}"><span class="font-weight-bold fontsize22 d-lg-none text-orange"><i class="fa-solid fa-circle-left"></i></span></a> {{ __('customer.title_redeem_reward') }}</h4>
  <div class="content-loading"></div>
  @if(isset($data['reward'])&&$data['reward'])
    @foreach($data['reward'] as $item)
      @php $coupon_disable = ($data['customer']->point>=$item->reward_minimum_point)?'':'coupon-disable' @endphp
    <div class="col-12 mt-4 border-orange rounded {{ $coupon_disable }}">
      <div class="row align-items-center">
        <div class="col-4 py-3 bg-color-gd text-center d-flex align-items-center">
          <i class="col-12 px-0 left-0 text-center text-white fa-solid fa-ticket-simple fontsize-vh p-0"></i>
          <h4 class="col-12 text-center text-dark position-absolute left-0 coupon-text-fix" style="z-index:1;margin-top:0!important;">฿{{ number_format($item->reward_amount) }}</h4>
        </div>
        <div class="col-8">
          <div class="row">
            <div class="col-12">
              <h5 class="text-orange">{{ $item->reward_title }}</h5>
              <span>{{ __('customer.text_use_redeem') }} {{ number_format($item->reward_minimum_point) }} {{ __('customer.text_point') }}</span>
            </div>
            <div class="col-12">
              @if($data['customer']->point >= $item->reward_minimum_point)
                <button type="button" class="btn-exchange btn btn-block rounded bg-color-gd-hover-rounded border-0 text-white d-inline-block" data-id_reward="{{ $item->id_reward }}" data-customer_point="{{ $data['customer']->point }}" data-reward_point="{{ $item->reward_minimum_point }}">{{ __('customer.text_btn_redeem_now') }}</button>
              @else
                @php 
                $progress_point = $item->reward_minimum_point - $data['customer']->point;
                $progress_percent = ($data['customer']->point * 100)/$item->reward_minimum_point;
                @endphp
                <div class="fontsize12">{{ __('customer.text_missing_point') }} <span class="text-orange">{{ number_format($progress_point) }}</span> {{ __('customer.text_point') }}</div>
                <div class="progress w-100">
                  <div class="progress-bar progress-bar-orange" role="progressbar" style="width: {{{ round($progress_percent) }}}%;" aria-valuenow="{{ $data['customer']->point }}" aria-valuemin="0" aria-valuemax="{{ $item->reward_minimum_point }}">{{ number_format($progress_percent) }}%</div>
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
    @endforeach
  @endif
  @if( (strtotime(date('Y-m-d 23:59:59')) >= strtotime('2023-03-16 00:00:00')) && (strtotime(date('Y-m-d 23:59:59')) <= strtotime('2023-03-31 23:59:59')) )
    @php  
    $today_use = 0;
    $today_use_5 = 0;
    if(isset($data['customer_exchange_gifts'])&&$data['customer_exchange_gifts'])
    {      
      if(count($data['customer_exchange_gifts'])<5)
      {
          $text_play = 'เหลืออีก '.(5-count($data['customer_exchange_gifts'])).' สิทธิ์';

          if(($data['customer']->point>500)&&(5-count($data['customer_exchange_gifts'])==5))
            $today_use_5 = 0;
          else
          if(count($data['customer_exchange_gifts'])!=5)
            $today_use_5 = 1;
      }
      else
      {
        $today_use = 1;
        $today_use_5 = 1;
        $text_play = 'สุ่มครบ 5 ครั้งแล้ว ลุ้นใหม่วันพรุ่งนี้ค่ะ';
      }
    }
    else
      $text_play = '';
    @endphp
    <div class="box-loading-random"></div>
    <div class="show-random-code" style="z-index: 5;"></div>
    <div class="col-12 mt-4 border-orange rounded">
      <div class="row align-items-center">
        <div class="col-4 py-2 bg-color-gd text-center d-flex align-items-center justify-content-center">
          <img src="{{ url('public/assets/images/icon/icon-luvdrive-5-year.png') }}" width="120px">
        </div>
        <div class="col-8">
          <div class="row no-gutters">
            <div class="col-12">
              <h6 class="text-orange mb-0">กิจกรรมเลิฟไดร์ฟครบรอบ 5 ปี</h6>
              <div class="fontsize10">กดลุ้นรับสิทธิ์ฟรี 5 ครั้ง/วัน (100 คะแนน = 1 สิทธิ์)</div>            
              <div class="fontsize12 font-weight-500">{{ $text_play }}</div>
              <div class="d-flex justify-content-between">
                <button type="button" class="{{ ($data['customer']->point>=100)?'btn-exchange-gifts':'' }} btn rounded bg-color-gd-hover-rounded border-0 text-white d-inline-block" {{ (($today_use)||($data['customer']->point<100))?'disabled':'' }} data-customer_point="100" data-item_gifts="1" data-reward_point="100">สุ่ม 1 ครั้ง</button>
                <button type="button" class="{{ ($data['customer']->point>=500)?'btn-exchange-gifts':'' }} btn rounded bg-color-gd-hover-rounded border-0 text-white d-inline-block" {{ (($today_use_5)||($data['customer']->point<500))?'disabled':'' }} data-customer_point="500" data-item_gifts="5" data-reward_point="500">สุ่ม 5 ครั้ง</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  @endif
  <div class="col-12 px-0 mt-4">
    <div class="col-12 px-0 mt-5 mb-4">
      <div class="border-bottom-orange">
      </div>
    </div>
    <div class="text-danger font-weight-bold">เงื่อนไขการใช้โค้ดส่วนลด :</div>
    <ul>
      <li style="list-style: disc;">โค้ดส่วนลดที่ได้จากการแลกของรางวัล สามารถใช้ได้ 1 ครั้งต่อ 1 การจองเท่านั้น</li>
      <li style="list-style: disc;">โค้ดส่วนลดที่ได้จากการแลกของรางวัล มีอายุ 1 เดือนนับจากวันที่กดแลกของรางวัล</li>
      <li style="list-style: disc;">โค้ดส่วนลดใช้สำหรับการจองตั้งแต่ 2 วันขึ้นไป ไม่เข้าร่วมการจองช่วงวันหยุดนักขัตฤกษ์และเทศกาล รวมถึงไม่เข้าร่วมการจองแบบรายสัปดาห์และรายเดือน</li>
      <li style="list-style: disc;">คะแนนสะสมที่ใช้แลกของรางวัลแล้ว ไม่สามารถขอคืนได้ไม่ว่ากรณีใดๆ ทั้งสิ้น และบริษัทฯ จะไม่รับผิดชอบใดๆ</li>
    </ul>
</div>
@endif
