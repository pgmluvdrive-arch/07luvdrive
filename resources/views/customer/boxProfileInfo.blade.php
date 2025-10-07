<div class="{{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'box-shadow-gray rounded px-3':'' }} pt-4 pb-5 form_profile">
  <form id="frm-update-profile" novalidate action="{{ url('update-profile/'.app()->getLocale()) }}" method="post">
    <div class="row m-0">
      <h4 class="col-12 break-border-bottom m-0"><a href="{{ url('profile/'.app()->getLocale()) }}">
        @if((new \Jenssegers\Agent\Agent())->isDesktop())?
        <span class="font-weight-bold fontsize22 d-lg-none text-orange"><i class="fa-solid fa-bars"></i></span>
        @else
        <span class="font-weight-bold fontsize22 d-lg-none text-orange"><i class="fa-solid fa-circle-left"></i></span>
        @endif
        </a> {{ __('customer.text_personal_information') }}</h4>
      {{ csrf_field() }} 
      <div class="col-md-6 col-12 form-group">
        <label class="font-weight-500 request">{{ __('customer.text_id_card') }}</label>
        <input type="text" name="id_card" class="form-control rounded-0 input-border-buttom" value="{{ $data['customer']->id_card }}" placeholder="{{ __('customer.text_id_card') }}" required>
      </div>
      <div class="col-md-6 col-12 form-group">
        <label class="font-weight-500 request">{{ __('customer.text_driver_license_number') }}</label>
        <input type="text" name="driver_license" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_driver_license_number') }}" value="{{ $data['customer']->driver_license }}" required>
      </div>
      <div class="col-md-6 col-12 form-group">
        <label class="font-weight-500 request">{{ __('customer.text_name') }}</label>
        <input type="text" name="name" class="form-control rounded-0 input-border-buttom" value="{{ $data['customer']->name }}" placeholder="{{ __('customer.text_name') }}" required>
      </div>
      <div class="col-md-6 col-12 form-group">
        <label class="font-weight-500 request">{{ __('customer.text_lastname') }}</label>
        <input type="text" name="lastname" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_lastname') }}" value="{{ $data['customer']->lastname }}" required>
      </div>
      <div class="col-md-6 col-12 form-group">
        <label class="font-weight-500">{{ __('customer.text_email') }}</label>
        <input type="email" name="email" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_email') }}" value="{{ $data['customer']->email }}">
      </div>
      <div class="col-md-6 col-12 form-group">
        <label class="font-weight-500 request">{{ __('customer.text_phone') }}<span class="font-weight-normal fontsize14"> {{ __('customer.text_only_numbers') }}</span></label>
        <input type="text" name="phone" class="form-control rounded-0  input-border-buttom" placeholder="{{ __('customer.text_phone') }}" pattern="[0-9]*" value="{{ $data['customer']->phone }}" required>
      </div>
      <div class="col-12 my-2 border-top-dot"></div>
      <h4 class="col-12 mt-3 break-border-bottom">{{ __('customer.text_address_on_id_card') }}</h4>
      @php $address = json_decode($data['customer']->address) @endphp
      <div class="col-md-3 col-12 form-group">
        <label>{{ __('customer.text_address_no') }}</label>
        <input type="text" name="address_no" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_no') }}" value="{{ ($address&&$address->address_no)?$address->address_no:'' }}">
      </div>
      <div class="col-md-3 col-12 form-group">
        <label>{{ __('customer.text_address_moo') }}</label>
        <input type="text" name="address_moo" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_moo') }}" value="{{ ($address&&$address->address_moo)?$address->address_moo:'' }}">
      </div>
      <div class="col-md-6 col-12 form-group">
        <label>{{ __('customer.text_address_village_building') }}</label>
        <input type="text" name="address_place" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_village_building') }}" value="{{ ($address&&$address->address_place)?$address->address_place:'' }}">
      </div>
      <div class="col-md-6 col-12 form-group">
        <label>{{ __('customer.text_address_soi') }}</label>
        <input type="text" name="address_soi" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_soi') }}" value="{{ ($address&&$address->address_soi)?$address->address_soi:'' }}">
      </div>
      <div class="col-md-6 col-12 form-group">
        <label>{{ __('customer.text_address_road') }}</label>
        <input type="text" name="address_road" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_road') }}" value="{{ ($address&&$address->address_road)?$address->address_road:'' }}">
      </div>
      <div class="col-md-6 col-12 form-group">
        <label>{{ __('customer.text_address_province') }}</label>
        <select id="province" name="province" class="form-control rounded-0 input-border-buttom" data-id_province="{{ ($address&&$address->province)?$address->province:'' }}">
          <option value="">-{{ __('customer.text_address_province') }}-</option>
        </select>
      </div>
      <div class="col-md-6 col-12 form-group">
        <label>{{ __('customer.text_address_amphur') }}</label>
        <select id="amphur" name="amphur" class="form-control rounded-0 input-border-buttom" data-id_amphur="{{ ($address&&$address->amphur)?$address->amphur:'' }}">
          <option value="">-{{ __('customer.text_address_amphur') }}-</option>
        </select>
      </div>
      <div class="col-md-6 col-12 form-group">
        <label>{{ __('customer.text_address_tumbon') }}</label>
        <select id="district" name="district" class="form-control rounded-0 input-border-buttom" data-id_district="{{ ($address&&$address->district)?$address->district:'' }}">
          <option value="">-{{ __('customer.text_address_tumbon') }}-</option>
        </select>
      </div>
      <div class="col-md-6 col-12 form-group">
        <label>{{ __('customer.text_address_zipcode') }}</label>
        <input type="text" id="postcode" name="postcode" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_zipcode') }}" value="{{ ($address&&$address->postcode)?$address->postcode:'' }}">
      </div>
      <div class="col-12 text-center">
        <button type="button" id="btn-update-profile" class="btn rounded-pill btn-block rounded bg-color-gd-hover border-0 text-white w-50 fontsize18 w-lg-25 d-inline-block box-shadow-gray">{{ __('main.text_btn_update') }}</button>
      </div>
    </div>
  </form>
</div>
