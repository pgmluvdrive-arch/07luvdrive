@if((new \Jenssegers\Agent\Agent())->isDesktop())
  @if((count($data['history_reward'])>0)&&$data['history_reward'])
    @foreach($data['history_reward'] as $item)
      @php $coupon_disable = ($item['reward_status']==0)?'':'coupon-disable'; @endphp
      <div class="col-12 mt-4 border-orange rounded {{ $coupon_disable }}">
        <div class="row">
          <div class="col-4 col-lg-3 px-0">
            <div class="py-3 bg-color-gd text-center">
              <i class="col-12 left-0 text-center text-white fa-solid fa-ticket-simple fontsize100 p-0"></i>
              <h2 class="col-12 text-center text-dark position-absolute left-0 coupon-text-fix" style="z-index:1;">฿{{ number_format($item['reward_amount']) }}</h2>
            </div>
          </div>
          <div class="col-8 col-lg-9">
            <div class="row align-items-center">
              <div class="col-8 col-lg-8 pt-3">
                <h5 class="mb-0">{{ $item['reward_title'] }}</h5>
                <div class="fontsize14 text-danger"><b>{{ __('customer.title_code_expired') }} : </b>
                @if(app()->getLocale()=='th')
                  {{ \App\Helpers\GlobalHelper::displayDateFormatTh($item['reward_expired']) }} เวลา {{ date('H:i:s', strtotime(($item['reward_expired']))) }} น.
                @else
                  {{ date('d M Y', strtotime($item['reward_expired'])).', '.date('H:i A', strtotime($item['reward_expired'])) }}
                @endif
                </div>
              </div>
              <div class="col-4 col-lg-4 text-center pt-3">
                <h4 id="{{ $item['id_customer_exchange'] }}">{{ $item['reward_promotion_code'] }}</h4>
                @if($item['reward_status']==-1)
                  <div class="cancel">{{ __('customer.title_code_expired') }}</div>
                @elseif($item['reward_status']==0)
                  <button type="button" class="btn btn-block rounded bg-color-gd-hover-rounded border-0 text-white d-inline-block" onclick="copy_text('#{{ $item['id_customer_exchange'] }}')">{{ __('main.text_btn_copy') }}</button>
                @elseif($item['reward_status']==1)
                  <div class="sucsess">{{ __('customer.title_used_code') }}</div>
                @endif
              </div>
              <div class="col-12">
                <div class="fontsize14"><a data-toggle="collapse" href="#remark_{{ $item['id_reward'] }}" role="button"><i class="fa-solid fa-circle-info"></i> เงื่อนไขการใช้โค้ดส่วนลด</a></div>
                <div class="collapse" id="remark_{{ $item['id_reward'] }}">
                  <div class="card card-body mb-3 px-0 pt-2 pb-0 fontsize14">@php echo json_decode($item['reward_remark']); @endphp</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endforeach
    <div class="row justify-content-center my-4" style="display: grid;">{{ $data['total_reward']->links() }}</div>
  @else
  <div class="col-12 text-center my-4"><h3>{{ __('main.text_data_not_found') }}</h3></div>
  @endif
@else
  @if((count($data['history_reward'])>0)&&$data['history_reward'])
    @foreach($data['history_reward'] as $item)
      @php $coupon_disable = ($item['reward_status']==0)?'':'coupon-disable'; @endphp
      <div class="col-12 mt-4 border-orange rounded {{ $coupon_disable }}">
        <div class="row">
          <div class="col-4 py-3 bg-color-gd text-center d-flex align-items-center">
            <div class="py-3 bg-color-gd text-center">
              <i class="col-12 px-0 left-0 text-center text-white fa-solid fa-ticket-simple fontsize-vh p-0"></i>
              <h4 class="col-12 text-center text-dark position-absolute left-0 coupon-text-fix" style="margin-top: -62px !important;font-size: 22px !important;">฿{{ number_format($item['reward_amount']) }}</h4>
            </div>
          </div>
          <div class="col-8 py-1">
            <h5>{{ $item['reward_title'] }}</h5>
            <div class="row">
              <div class="col-6"><h6><span id="{{ $item['id_customer_exchange'] }}">{{ $item['reward_promotion_code'] }}</span></h6></div>
              <div class="col-6">
                @if($item['reward_status']==-1)
                <h6 class="cancel">{{ __('customer.title_code_expired') }}</h6>
                @elseif($item['reward_status']==0)
                  <button type="button" class="btn btn-block btn-sm rounded bg-color-gd-hover-rounded border-0 text-white d-inline-block" onclick="copy_text('#{{ $item['id_customer_exchange'] }}')">{{ __('main.text_btn_copy') }}</button>
                @elseif($item['reward_status']==1)
                  <h6 class="sucsess">{{ __('customer.title_used_code') }}</h6>
                @endif
              </div>
            </div>
            <div class="text-danger fontsize14">
              <b>{{ __('customer.title_code_expired') }} : </b>
              @if(app()->getLocale()=='th')
                {{ \App\Helpers\GlobalHelper::displayDateFormatTh($item['reward_expired']) }} เวลา {{ date('H:i:s', strtotime(($item['reward_expired']))) }} น.
              @else
                {{ date('d M Y', strtotime($item['reward_expired'])).', '.date('H:i A', strtotime($item['reward_expired'])) }}
              @endif
            </div>
              <div class="fontsize14"><a data-toggle="collapse" href="#remark_{{ $item['id_reward'] }}" role="button"><i class="fa-solid fa-circle-info"></i> เงื่อนไขการใช้โค้ดส่วนลด</a></div>
              <div class="collapse" id="remark_{{ $item['id_reward'] }}">
                <div class="card card-body mb-3 px-0 pt-2 pb-0 fontsize14">@php echo json_decode($item['reward_remark']); @endphp</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endforeach
    <div class="row justify-content-center my-4" style="display: grid;">{{ $data['total_reward']->links() }}</div>
  @else
  <div class="col-12 text-center my-4"><h3>{{ __('main.text_data_not_found') }}</h3></div>
  @endif
@endif