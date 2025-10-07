<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-light text-orange">
        <h4 class="modal-title">{{ __('main.text_login') }}</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-12">
            <form id="frm-login" novalidate action="{{ $data['request']['url'] }}" method="post">
              <div class="box-loading"></div>
              <div class="box-alert-message"></div>
              {{ csrf_field() }}  
              <input type="hidden" name="id_branch" value="{{ $data['request']['id_branch'] }}">
              <input type="hidden" name="id_brand" value="{{ $data['request']['id_brand'] }}">
              <input type="hidden" name="id_car_model" value="{{ $data['request']['id_car_model'] }}">
              <input type="hidden" name="id_car_model_year" value="{{ $data['request']['id_car_model_year'] }}">
              <input type="hidden" name="car_generation" value="{{ $data['request']['car_generation'] }}">
              <input type="hidden" name="id_model_type" value="{{ $data['request']['id_model_type'] }}">
              <input type="hidden" name="id_pickup_location" value="{{ $data['request']['pickup_location'] }}">
              <input type="hidden" name="pickup_location_title" value="{{ $data['request']['pickup_location_title'] }}">
              <input type="hidden" name="id_return_location" value="{{ $data['request']['return_location'] }}">
              <input type="hidden" name="return_location_title" value="{{ $data['request']['return_location_title'] }}">
              <input type="hidden" name="pickup_date" value="{{ $data['request']['pickup_date'] }}">
              <input type="hidden" name="return_date" value="{{ $data['request']['return_date'] }}">
              <input type="hidden" name="pickup_time" value="{{ $data['request']['pickup_time'] }}">
              <input type="hidden" name="return_time" value="{{ $data['request']['return_time'] }}">
              <div class="col-12 pl-0 form-group">
                <label class="m-0 font-weight-500 request">{{ __('customer.text_username') }}</label>
                <input type="text" id="customer_username" name="customer_username" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_alert_message_username') }}">
                <div class="invalid-feedback">{{ __('customer.text_alert_message_username') }}</div>
                <div class="fontsize12 text-danger found-username"></div>
              </div>
              <div class="col-12 pl-0 form-group">
                <label class="request m-0 font-weight-500">{{ __('customer.text_password') }}</label>
                <input type="password" id="customer_password" name="customer_password" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_alert_message_password') }}">
                <span class="position-absolute right-2 icon-show-password text-secondary"><i class="fa-solid fa-eye show-password mr-3"></i></span>
                <div class="invalid-feedback">{{ __('customer.text_alert_message_password') }}</div>            
                <div class="fontsize12 text-danger password-not-correct"></div>
              </div>
              <div class="col-12 text-center">
                <div class="text-right"><a href="{{ url('forgot-password') }}" class="text-orange fontsize14">{{ __('customer.text_forgot_password') }}</a></div>
                <button type="button" class="btn box-shadow-gray-hover rounded-pill px-4 bg-dark-gray-hover border-0 text-white mr-3" data-dismiss="modal">{{ __('main.text_close_popup') }}</button>
                <button type="submit" id="btn-customer-login" class="btn rounded-pill bg-color-gd-hover border-0 px-4 text-white font-weight-500 box-shadow-gray" data-page_type="modal">{{ __('main.text_login') }}</button>
              </div>
            </form>
          </div>          
        </div>
      </div>
      <div class="modal-footer border-0"></div>
    </div>
  </div>
</div>
<script src="{{ url('public/assets/js/customer.js?ver=1.2.3') }}"></script>