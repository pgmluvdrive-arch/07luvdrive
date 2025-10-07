@if((new \Jenssegers\Agent\Agent())->isDesktop())
<div class="box-shadow-gray rounded px-4 pt-4 pb-5">
  <h4 class="col-12 px-0 break-border-bottom m-0"><a href="{{ url('profile/'.app()->getLocale()) }}"><span class="font-weight-bold fontsize20 px-3 d-lg-none text-orange"><i class="fa-solid fa-bars"></i></span> </a> {{ __('customer.title_my_reward') }}</h4>
  <div class="col-12 py-3 mb-3 text-center tab-order ">
    <button type="button" class="btn-reward-status btn btn-block mt-0 rounded-pill bg-dark-gray-hover border-0 text-white w-25 d-inline-block active" data-reward_status="0">{{ __('customer.title_unused_code') }}</button>
    <button type="button" class="btn-reward-status btn btn-block mt-0 rounded-pill bg-dark-gray-hover border-0 text-white w-25 d-inline-block" data-reward_status="1">{{ __('customer.title_used_code') }}</button>
    <button type="button" class="btn-reward-status btn btn-block mt-0 rounded-pill bg-dark-gray-hover border-0 text-white w-25 d-inline-block" data-reward_status="-1">{{ __('customer.title_code_expired') }}</button>
  </div>
  <div class="content-loading"></div>
  <div id="box-history-reward"></div>
</div>
@else
<div class="pt-4">
  <h4 class="col-12 px-0 break-border-bottom m-0"><a href="{{ url('profile/'.app()->getLocale()) }}"><span class="font-weight-bold fontsize22 d-lg-none text-orange"><i class="fa-solid fa-circle-left"></i></span></a> {{ __('customer.title_my_reward') }}</h4>
  <div class="col-12 py-3 px-0 mb-3 text-center tab-order ">
    <button type="button" class="btn-reward-status btn btn-block mt-0 rounded-pill bg-dark-gray-hover border-0 text-white d-inline-block active" data-reward_status="0">{{ __('customer.title_unused_code') }}</button>
    <button type="button" class="btn-reward-status btn btn-block mt-0 rounded-pill bg-dark-gray-hover border-0 text-white d-inline-block" data-reward_status="1">{{ __('customer.title_used_code') }}</button>
    <button type="button" class="btn-reward-status btn btn-block mt-0 rounded-pill bg-dark-gray-hover border-0 text-white d-inline-block" data-reward_status="-1">{{ __('customer.title_code_expired') }}</button>
  </div>
  <div class="content-loading"></div>
  <div id="box-history-reward"></div>
</div>
@endif