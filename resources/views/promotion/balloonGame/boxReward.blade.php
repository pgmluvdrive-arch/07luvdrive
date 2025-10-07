@php
  $point = $data['point'];
  $use_point = $data['point_use'];
  $total_point = $point-$use_point;
  $total_point = ($total_point>=0)?$total_point:0;
@endphp
@if((new \Jenssegers\Agent\Agent())->isDesktop())
<div class="rounded px-4 pt-4 pb-5">
  <h4 class="col-12 px-0 break-border-bottom m-0"><a href="{{ url('profile/'.app()->getLocale()) }}"><span class="font-weight-bold fontsize20 px-3 d-lg-none text-orange"><i class="fa-solid fa-bars"></i></span> </a> {{ __('customer.title_redeem_reward') }} <span class="fontsize14 text-orange">คะแนนที่ใช้แล้ว {{ number_format($use_point) }} คะแนน</span> <span class="fontsize14">คงเหลือ {{ number_format($total_point) }} คะแนน</span></h4>
  <div class="content-loading"></div>
  @if(isset($data['reward'])&&$data['reward'])
    @foreach($data['reward'] as $item)
      @php $coupon_disable = ($total_point >= $item->reward_minimum_point)?'':'coupon-disable' @endphp
    <div class="col-12 mt-4 border-orange rounded {{ $coupon_disable }}">
      <div class="row align-items-center">
        <div class="col-4 col-lg-3 py-3 bg-color-gd text-center d-flex align-items-center">
          <i class="col-12 left-0 text-center text-white fa-solid fa-ticket-simple fontsize100 ">
            <h2 class="col-12 text-center text-dark position-absolute left-0 coupon-text-fix">฿{{ number_format($item->reward_amount) }}</h2>
          </i>
        </div>
        <div class="col-4 col-lg-5">
          <h5 class="text-orange">{{ $item->reward_title }}</h5>
          <p>{{ __('customer.text_use_redeem') }} {{ number_format($item->reward_minimum_point) }} {{ __('customer.text_point') }}</p>
        </div>
        <div class="col-4 col-lg-4">
          @if($total_point >= $item->reward_minimum_point)
            <button type="button" class="btn-exchange btn btn-block rounded bg-color-gd-hover-rounded border-0 text-white d-inline-block" data-id_reward="{{ $item->id_reward }}" data-customer_point="{{ $total_point }}" data-reward_point="{{ $item->reward_minimum_point }}">{{ __('customer.text_btn_redeem_now') }}</button>
          @else
            @php 
            $progress_point = $item->reward_minimum_point - $total_point;
            $progress_percent = ($total_point * 100)/$item->reward_minimum_point;
            @endphp
            <h6>{{ __('customer.text_missing_point') }} <span class="text-orange">{{ number_format($progress_point) }}</span> {{ __('customer.text_point') }}</h6>
            <div class="progress w-100">
              <div class="progress-bar progress-bar-orange" role="progressbar" style="width: {{{ round($progress_percent) }}}%;" aria-valuenow="{{ $total_point }}" aria-valuemin="0" aria-valuemax="{{ $item->reward_minimum_point }}">{{ number_format($progress_percent) }}%</div>
            </div>
          @endif
        </div>
      </div>
    </div>
    @endforeach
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
      <li style="list-style: disc;">โค้ดส่วนลดใช้สำหรับการจองตั้งแต่ 2 วันขึ้นไป และไม่เข้าร่วมการจองช่วงวันหยุดนักขัตฤกษ์และเทศกาล</li>
      <li style="list-style: disc;">คะแนนสะสมที่ใช้แลกของรางวัลแล้ว ไม่สามารถขอคืนได้ไม่ว่ากรณีใดๆ ทั้งสิ้น และบริษัทฯ จะไม่รับผิดชอบใดๆ</li>
    </ul>
</div>
@else
<div class="pt-4">
  <h4 class="col-12 px-0 break-border-bottom m-0">{{ __('customer.title_redeem_reward') }}</h4>
  <div class="content-loading"></div>
  @if(isset($data['reward'])&&$data['reward'])
    @foreach($data['reward'] as $item)
      @php $coupon_disable = ($total_point >= $item->reward_minimum_point)?'':'coupon-disable' @endphp
    <div class="col-12 mt-4 border-orange rounded {{ $coupon_disable }}">
      <div class="row align-items-center">
        <div class="col-4 py-3 bg-color-gd text-center d-flex align-items-center">
          <i class="col-12 px-0 left-0 text-center text-white fa-solid fa-ticket-simple fontsize-vh">
            <h4 class="col-12 text-center text-dark position-absolute left-0 coupon-text-fix">฿{{ number_format($item->reward_amount) }}</h4>
          </i>
        </div>
        <div class="col-8">
          <div class="row">
            <div class="col-12">
              <h5 class="text-orange fontsize16 mb-0">{{ $item->reward_title }}</h5>
              <span>{{ __('customer.text_use_redeem') }} {{ number_format($item->reward_minimum_point) }} {{ __('customer.text_point') }}</span>
            </div>
            <div class="col-12">
              @if($total_point >= $item->reward_minimum_point)
                <button type="button" class="btn-exchange btn btn-block rounded bg-color-gd-hover-rounded border-0 text-white d-inline-block" data-id_reward="{{ $item->id_reward }}" data-customer_point="{{ $total_point }}" data-reward_point="{{ $item->reward_minimum_point }}">{{ __('customer.text_btn_redeem_now') }}</button>
              @else
                @php 
                $progress_point = $item->reward_minimum_point - $total_point;
                $progress_percent = ($total_point * 100)/$item->reward_minimum_point;
                @endphp
                <div class="fontsize12">{{ __('customer.text_missing_point') }} <span class="text-orange">{{ number_format($progress_point) }}</span> {{ __('customer.text_point') }}</div>
                <div class="progress w-100">
                  <div class="progress-bar progress-bar-orange" role="progressbar" style="width: {{{ round($progress_percent) }}}%;" aria-valuenow="{{ $total_point }}" aria-valuemin="0" aria-valuemax="{{ $item->reward_minimum_point }}">{{ number_format($progress_percent) }}%</div>
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
    @endforeach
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
      <li style="list-style: disc;">โค้ดส่วนลดใช้สำหรับการจองตั้งแต่ 2 วันขึ้นไป และไม่เข้าร่วมการจองช่วงวันหยุดนักขัตฤกษ์และเทศกาล</li>
      <li style="list-style: disc;">คะแนนสะสมที่ใช้แลกของรางวัลแล้ว ไม่สามารถขอคืนได้ไม่ว่ากรณีใดๆ ทั้งสิ้น และบริษัทฯ จะไม่รับผิดชอบใดๆ</li>
    </ul>
</div>
@endif
