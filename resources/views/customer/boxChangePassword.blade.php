@if((new \Jenssegers\Agent\Agent())->isDesktop())
<div class="box-shadow-gray rounded px-3 pt-4 pb-4 form_password">
  <form id="frm-update-password" novalidate action="{{ url('update-password/'.app()->getLocale()) }}" method="post">
    <h4 class="col-12 break-border-bottom m-0"><a href="{{ url('profile/'.app()->getLocale()) }}"><span class="font-weight-bold fontsize22 d-lg-none text-orange"><i class="fa-solid fa-bars"></i></span></a> {{ __('customer.text_change_password') }}</h4>
    {{ csrf_field() }}
    <div class="col-12  text-orange mb-2">*{{ __('customer.text_message_password') }}</div>
    <div class="col-12 form-group">
      <label class="request font-weight-500">{{ __('customer.text_old_password') }}</label>
      <input type="password" id="customer_old_password" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_old_password') }}" required value="{{ $data['customer']->password }}">
      <span class="position-absolute right-2 icon-show-password"><i class="fa-solid fa-eye show-old-password mr-3"></i></span>
      <div class="invalid-feedback">{{ __('customer.text_alert_message_old_password') }}</div>
       <div class="fontsize12 text-danger message_password"></div>
    </div>
    <div class="col-12 form-group">
      <label class="request font-weight-500">{{ __('customer.text_new_password') }}</label>
      <input type="password" id="customer_password" name="customer_password" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_new_password') }}" required>
      <span class="position-absolute right-2 icon-show-password"><i class="fa-solid fa-eye show-password mr-3"></i></span>
      <div class="invalid-feedback">{{ __('customer.text_alert_message_new_password') }}</div>     
      <div class="fontsize12 text-danger password-not-correct"></div>
    </div>
    <div class="col-12 form-group">
      <label class="request font-weight-500">{{ __('customer.text_confirm_new_password') }}</label>
      <input type="password" id="customer_confirm_password" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_confirm_new_password') }}" required>
      <span class="position-absolute right-2 icon-show-password"><i class="fa-solid fa-eye show-confirm-password mr-3"></i></span>
      <div class="invalid-feedback">{{ __('customer.text_alert_message_confirm_new_password') }}</div>
    </div>
    <div class="col-12 text-center pt-4 pb-3">
      <button type="button" id="btn-update-password" class="btn rounded-pill btn-block rounded bg-color-gd-hover border-0 text-white w-50 fontsize18 w-lg-25 d-inline-block box-shadow-gray">{{ __('main.text_btn_update') }}</button>
    </div>
  </form>
</div>
@else
<div class="pt-4 form_password">
  <form id="frm-update-password" novalidate action="{{ url('update-password/'.app()->getLocale()) }}" method="post">
    <h4 class="col-12 break-border-bottom px-0"><a href="{{ url('profile/'.app()->getLocale()) }}"><span class="font-weight-bold fontsize22 d-lg-none text-orange"><i class="fa-solid fa-circle-left"></i></span></a> {{ __('customer.text_change_password') }}</h4>
    {{ csrf_field() }}
    <div class="col-12 text-orange mb-2">*{{ __('customer.text_message_password') }}</div>
    <div class="col-12 form-group">
      <label class="request font-weight-500">{{ __('customer.text_old_password') }}</label>
      <input type="password" id="customer_old_password" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_old_password') }}" required value="{{ $data['customer']->password }}">
      <span class="position-absolute right-2 icon-show-password"><i class="fa-solid fa-eye show-old-password mr-3"></i></span>
      <div class="invalid-feedback">{{ __('customer.text_alert_message_old_password') }}</div>
       <div class="fontsize12 text-danger message_password"></div>
    </div>
    <div class="col-12 form-group">
      <label class="request font-weight-500">{{ __('customer.text_new_password') }}</label>
      <input type="password" id="customer_password" name="customer_password" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_new_password') }}" required>
      <span class="position-absolute right-2 icon-show-password"><i class="fa-solid fa-eye show-password mr-3"></i></span>
      <div class="invalid-feedback">{{ __('customer.text_alert_message_new_password') }}</div>     
      <div class="fontsize12 text-danger password-not-correct"></div>
    </div>
    <div class="col-12 form-group">
      <label class="request font-weight-500">{{ __('customer.text_confirm_new_password') }}</label>
      <input type="password" id="customer_confirm_password" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_confirm_new_password') }}" required>
      <span class="position-absolute right-2 icon-show-password"><i class="fa-solid fa-eye show-confirm-password mr-3"></i></span>
      <div class="invalid-feedback">{{ __('customer.text_alert_message_confirm_new_password') }}</div>
    </div>
    <div class="col-12 text-center pt-4 pb-3">
      <button type="button" id="btn-update-password" class="btn rounded-pill btn-block rounded bg-color-gd-hover border-0 text-white w-50 fontsize18 w-lg-25 d-inline-block box-shadow-gray">{{ __('main.text_btn_update') }}</button>
    </div>
  </form>
</div>
@endif