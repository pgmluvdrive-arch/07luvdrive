@if((new \Jenssegers\Agent\Agent())->isDesktop())
<div class="col-12 bg-white rounded box-shadow-gray d-inline-block p-3">
  <div class="row">
    <h4 class="col-5 break-border-bottom">{{ __('booking.title_booking_driver') }}</h4>
    <div class="col-7 text-right">
      @if(!session()->has('customer'))
      <div class="pt-2 mr-2">{{ __('main.text_is_member') }}? <span><button type="button" class="{{ (session()->has('customer'))?'':'btn-login' }} btn text-white bg-color-gd-hover border-0 rounded-pill px-3" data-url="{{ url()->current() }}" data-id_branch="{{ $data['car_price']->booking_info->id_branch }}"  data-id_car_model="{{ $data['car_price']->booking_info->id_car_model }}" data-id_car_model_year="{{ $data['car_price']->booking_info->id_car_model_year }}" data-car_generation="{{ $data['car_price']->booking_info->car_generation }}" data-id_model_type="{{ $data['car_price']->booking_info->id_car_model_type }}" data-id_brand="{{ $data['car_price']->booking_info->id_brand }}" data-id_pickup_location="{{ $data['car_price']->booking_info->id_pickup_location }}" data-id_return_location="{{ $data['car_price']->booking_info->id_return_location }}" data-pickup_date="{{ $data['car_price']->booking_info->pickup_date }}" data-return_date="{{ $data['car_price']->booking_info->return_date }}" data-pickup_time="{{ $data['car_price']->booking_info->pickup_time }}" data-return_time="{{ $data['car_price']->booking_info->return_time }}" data-pickup_location_title="{{ $data['car_price']->booking_info->pickup_location_title}}" data-return_location_title="{{ $data['car_price']->booking_info->return_location_title}}">{{ __('main.text_login') }}</button></span></div>
      @endif
    </div>
    <div class="col-6 form-group">
      <label class="request m-0 font-weight-500">{{ __('customer.text_name') }}</label>
      <input type="text" id="customer_name" name="customer_name" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_name') }}" value="{{ ($data['customer']&&$data['customer']->name)?$data['customer']->name:'' }}">
      <div class="invalid-feedback">{{ __('customer.text_alert_message_name') }}</div>
    </div>
    <div class="col-6 form-group">
      <label class="request m-0 font-weight-500">{{ __('customer.text_lastname') }}</label>
      <input type="text" id="customer_lastname" name="customer_lastname" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_lastname') }}" value="{{ ($data['customer']&&$data['customer']->lastname)?$data['customer']->lastname:'' }}">
      <div class="invalid-feedback">{{ __('customer.text_alert_message_lastname') }}</div>
    </div>
    <div class="col-6 form-group">
      <label class="request m-0 font-weight-500">{{ __('customer.text_email') }}</label>
      <input type="email" id="customer_email" name="customer_email" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_email') }}" value="{{ ($data['customer']&&$data['customer']->email)?$data['customer']->email:'' }}">
      <div class="invalid-feedback">{{ __('customer.text_alert_message_email') }}</div>
      <div class="fontsize12 text-danger found-email"></div>
    </div>
    <div class="col-6 form-group">
      <label class="request m-0 font-weight-500">{{ __('customer.text_phone') }} <span class="font-weight-normal fontsize14">(08xxxxxxxx)</span></label>
      <input type="text" id="customer_mobile" name="customer_mobile" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_phone') }} 08xxxxxxxx" pattern="[0-9]*" required value="{{ ($data['customer']&&$data['customer']->phone)?$data['customer']->phone:'' }}">
      <div class="invalid-feedback">{{ __('customer.text_alert_message_phone') }}</div>
    </div>
    <div class="col-12 form-group">
      <label>{{ __('booking.text_note') }}</label>
      <textarea name="customer_remark" rows="3" class=" form-control rounded border-dark" cols="40"></textarea>
    </div>
    <div class="col-12 form-group">
      <input type="checkbox" data-toggle="collapse" data-target="#collaptaxinvoice" aria-expanded="false" aria-controls="collaptaxinvoice" name="get_tax" value="1"><span class="ml-2">{{ __('booking.text_need_a_tax_invoice') }}</span>
    </div>

    <div class="col-12 collapse row" id="collaptaxinvoice">
      @php $tax_info = (isset($data['customer']->tax_info)&&$data['customer']->tax_info)?json_decode($data['customer']->tax_info):''; @endphp
      <div class="col-12 form-group row m-0 px-0 legalentity">
        <div class="col-12 form-group">
          <label class="request">{{ __('customer.text_tax_id_card') }}</label>
          <input type="text" name="tax_id_card" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_tax_id_card') }}" value="{{ ($tax_info&&$tax_info->tax_id_card)?$tax_info->tax_id_card:'' }}">
        </div>
        <div class="col-6 ">
          <label class="request">{{ __('customer.text_tax_company') }}</label>
          <input type="text" name="tax_company_name" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_tax_company') }}" value="{{ ($tax_info&&$tax_info->tax_company_name)?$tax_info->tax_company_name:'' }}">
        </div>
        <div class="col-6 ">
          <label class="request">{{ __('customer.text_tax_branch_company') }}</label>
          <input type="text" name="tax_company_branch" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_tax_branch_company') }}" value="{{ ($tax_info&&$tax_info->tax_company_branch)?$tax_info->tax_company_branch:'' }}">
        </div>
      </div>
      <div class="col-3 form-group">
        <label class="request">{{ __('customer.text_address_no') }}</label>
        <input type="text" name="address_no" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_no') }}" value="{{ ($tax_info&&$tax_info->address_no)?$tax_info->address_no:'' }}">
      </div>
      <div class="col-3 form-group">
        <label>{{ __('customer.text_address_moo') }}</label>
        <input type="text" name="address_moo" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_moo') }}" value="{{ ($tax_info&&$tax_info->address_moo)?$tax_info->address_moo:'' }}">
      </div>
      <div class="col-6 form-group">
        <label>{{ __('customer.text_address_village_building') }}</label>
        <input type="text" name="address_place" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_village_building') }}" value="{{ ($tax_info&&$tax_info->address_place)?$tax_info->address_place:'' }}">
      </div>
      <div class="col-6 form-group">
        <label>{{ __('customer.text_address_soi') }}</label>
        <input type="text" name="address_soi" class="form-control rounded-0  input-border-buttom" placeholder="{{ __('customer.text_address_soi') }}" value="{{ ($tax_info&&$tax_info->address_soi)?$tax_info->address_soi:'' }}">
      </div>
      <div class="col-6 form-group">
        <label>{{ __('customer.text_address_road') }}</label>
        <input type="text" name="address_road" class="form-control rounded-0  input-border-buttom" placeholder="{{ __('customer.text_address_road') }}" value="{{ ($tax_info&&$tax_info->address_road)?$tax_info->address_road:'' }}">
      </div>
      <div class="col-6 form-group">
        <label class="request">{{ __('customer.text_address_province') }}</label>
        <select id="tax_province" name="province" class="form-control rounded-0 input-border-buttom" data-id_province="{{ $tax_info&&$tax_info->province?$tax_info->province:'' }}">
          <option value="">-{{ __('customer.text_address_province') }}-</option>
        </select>
      </div>
      <div class="col-6 form-group">
        <label class="request">{{ __('customer.text_address_amphur') }}</label>
        <select id="tax_amphur" name="amphur" class="form-control rounded-0 input-border-buttom" data-id_amphur="{{ $tax_info&&$tax_info->amphur?$tax_info->amphur:'' }}">
          <option value="">-{{ __('customer.text_address_amphur') }}-</option>
        </select>
      </div>
      <div class="col-6 form-group">
        <label class="request">{{ __('customer.text_address_tumbon') }}</label>
        <select id="tax_district" name="district" class="form-control rounded-0 input-border-buttom" data-id_district="{{ $tax_info&&$tax_info->district?$tax_info->district:'' }}">
          <option value="">-{{ __('customer.text_address_tumbon') }}-</option>
        </select>
      </div>
      <div class="col-6 form-group">
        <label class="request">{{ __('customer.text_address_zipcode') }}</label>
        <input type="text" id="tax_postcode" name="postcode" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_zipcode') }}" value="{{ ($tax_info&&$tax_info->zip_code)?$tax_info->zip_code:'' }}">
      </div>
    </div>
  </div>
</div>
<div class="col-12 mt-4 px-0">
  <h4 class="col-12 break-border-bottom m-0 px-0">{{ __('booking.text_must_know_info') }}</h4>
  <ol class="px-4">
    <li class="pb-2"> {{ __('booking.text_must_know_info2') }}</li>
    <li class="pb-2"> {{ __('booking.text_must_know_info3') }}</li>
    <li class="pb-2"> {{ __('booking.text_must_know_info4') }} <a class="text-orange" href="{{ url('car-rental-document/'.app()->getLocale()) }}" target="_blank">{{ __('booking.text_must_know_info5') }} </a> </li>
    <li class="pb-2"> {{ __('booking.text_must_know_info6') }}</li>
    <li class="pb-2"> {{ __('booking.text_must_know_info7') }}</li>
    <li> {{ __('booking.text_must_know_info8') }}</li>
  </ol>
</div>
<div class="col-12 mt-4 px-0">
  <h4 class="col-12 break-border-bottom m-0 px-0">{{ __('rental_document.text_title_rental_doc') }}</h4>
  <div class="col-12 px-0">
    @if(app()->getLocale()=='th')
    <h5>{{ __('rental_document.text_employee') }}</h5>
    <ul class="pl-3" style="list-style: none;">
      <li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_thai_national_identification_card_22') }}</li>
      <li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_driver_license_proof') }}</li>
      <li><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_employee2') }}</li>
    </ul>
    @else
    <h5>For Traveler</h5>
    <ul class="pl-3" style="list-style: none;">
      <li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> Thai National Identification Card (Must present original proof on agreement date)</li>
      <li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> Driver License (Must present original proof on agreement date)</li>
      <li><i class="fa-solid fa-circle-check text-orange"></i> Flight Ticket Round Trip</li>
    </ul>
    @endif
  </div>
</div>
@else
<h5 class="col-5 mt-3 break-border-bottom">{{ __('booking.title_booking_driver') }}</h5>
<div class="col-7 text-right">
  @if(!session()->has('customer'))
  <div class="pt-2 mr-2">{{ __('main.text_is_member') }}? <span><button type="button" class="{{ (session()->has('customer'))?'':'btn-login' }} btn text-white bg-color-gd-hover border-0 rounded-pill px-3" data-url="{{ url()->current() }}" data-id_branch="{{ $data['car_price']->booking_info->id_branch }}"  data-id_car_model="{{ $data['car_price']->booking_info->id_car_model }}" data-id_car_model_year="{{ $data['car_price']->booking_info->id_car_model_year }}" data-car_generation="{{ $data['car_price']->booking_info->car_generation }}" data-id_model_type="{{ $data['car_price']->booking_info->id_car_model_type }}" data-id_brand="{{ $data['car_price']->booking_info->id_brand }}" data-id_pickup_location="{{ $data['car_price']->booking_info->id_pickup_location }}" data-id_return_location="{{ $data['car_price']->booking_info->id_return_location }}" data-pickup_date="{{ $data['car_price']->booking_info->pickup_date }}" data-return_date="{{ $data['car_price']->booking_info->return_date }}" data-pickup_time="{{ $data['car_price']->booking_info->pickup_time }}" data-return_time="{{ $data['car_price']->booking_info->return_time }}" data-pickup_location_title="{{ $data['car_price']->booking_info->pickup_location_title}}" data-return_location_title="{{ $data['car_price']->booking_info->return_location_title}}">{{ __('main.text_login') }}</button></span></div>
  @endif
</div>
<div class="col-12 form-group">
  <label class="request m-0 font-weight-500">{{ __('customer.text_name') }}</label>
  <input type="text" id="customer_name" name="customer_name" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_name') }}" value="{{ ($data['customer']&&$data['customer']->name)?$data['customer']->name:'' }}">
  <div class="invalid-feedback">{{ __('customer.text_alert_message_name') }}</div>
</div>
<div class="col-12 form-group">
  <label class="request m-0 font-weight-500">{{ __('customer.text_lastname') }}</label>
  <input type="text" id="customer_lastname" name="customer_lastname" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_lastname') }}" value="{{ ($data['customer']&&$data['customer']->lastname)?$data['customer']->lastname:'' }}">
  <div class="invalid-feedback">{{ __('customer.text_alert_message_lastname') }}</div>
</div>
<div class="col-12 form-group">
  <label class="request m-0 font-weight-500">{{ __('customer.text_email') }}</label>
  <input type="email" id="customer_email" name="customer_email" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_email') }}" value="{{ ($data['customer']&&$data['customer']->email)?$data['customer']->email:'' }}">
  <div class="invalid-feedback">{{ __('customer.text_alert_message_email') }}</div>
  <div class="fontsize12 text-danger found-email"></div>
</div>
<div class="col-12 form-group">
  <label class="request m-0 font-weight-500">{{ __('customer.text_phone') }} <span class="font-weight-normal fontsize14">(08xxxxxxxx)</span></label>
  <input type="text" id="customer_mobile" name="customer_mobile" class="form-control rounded-0 input-border-buttom" required placeholder="{{ __('customer.text_phone') }} 08xxxxxxxx" pattern="[0-9]*" required value="{{ ($data['customer']&&$data['customer']->phone)?$data['customer']->phone:'' }}">
  <div class="invalid-feedback">{{ __('customer.text_alert_message_phone') }}</div>
</div>
<div class="col-12 form-group">
  <label>{{ __('booking.text_note') }}</label>
  <textarea name="customer_remark" rows="3" class=" form-control rounded border-dark" cols="40"></textarea>
</div>
<div class="col-12 form-group">
  <input type="checkbox" data-toggle="collapse" data-target="#collaptaxinvoice" aria-expanded="false" aria-controls="collaptaxinvoice" name="get_tax" value="1"><span class="ml-2">{{ __('booking.text_need_a_tax_invoice') }}</span>
</div>

<div class="col-12 collapse row" id="collaptaxinvoice">
  @php $tax_info = (isset($data['customer']->tax_info)&&$data['customer']->tax_info)?json_decode($data['customer']->tax_info):''; @endphp
  <div class="col-12 form-group row m-0 px-0 legalentity">
    <div class="col-12 form-group">
      <label class="request">{{ __('customer.text_tax_id_card') }}</label>
      <input type="text" name="tax_id_card" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_tax_id_card') }}" value="{{ ($tax_info&&$tax_info->tax_id_card)?$tax_info->tax_id_card:'' }}">
    </div>
    <div class="col-12 ">
      <label class="request">{{ __('customer.text_tax_company') }}</label>
      <input type="text" name="tax_company_name" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_tax_company') }}" value="{{ ($tax_info&&$tax_info->tax_company_name)?$tax_info->tax_company_name:'' }}">
    </div>
    <div class="col-12 ">
      <label class="request">{{ __('customer.text_tax_branch_company') }}</label>
      <input type="text" name="tax_company_branch" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_tax_branch_company') }}" value="{{ ($tax_info&&$tax_info->tax_company_branch)?$tax_info->tax_company_branch:'' }}">
    </div>
  </div>
  <div class="col-6 form-group">
    <label class="request">{{ __('customer.text_address_no') }}</label>
    <input type="text" name="address_no" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_no') }}" value="{{ ($tax_info&&$tax_info->address_no)?$tax_info->address_no:'' }}">
  </div>
  <div class="col-6 form-group">
    <label>{{ __('customer.text_address_moo') }}</label>
    <input type="text" name="address_moo" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_moo') }}" value="{{ ($tax_info&&$tax_info->address_moo)?$tax_info->address_moo:'' }}">
  </div>
  <div class="col-12 form-group">
    <label>{{ __('customer.text_address_village_building') }}</label>
    <input type="text" name="address_place" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_village_building') }}" value="{{ ($tax_info&&$tax_info->address_place)?$tax_info->address_place:'' }}">
  </div>
  <div class="col-12 form-group">
    <label>{{ __('customer.text_address_soi') }}</label>
    <input type="text" name="address_soi" class="form-control rounded-0  input-border-buttom" placeholder="{{ __('customer.text_address_soi') }}" value="{{ ($tax_info&&$tax_info->address_soi)?$tax_info->address_soi:'' }}">
  </div>
  <div class="col-12 form-group">
    <label>{{ __('customer.text_address_road') }}</label>
    <input type="text" name="address_road" class="form-control rounded-0  input-border-buttom" placeholder="{{ __('customer.text_address_road') }}" value="{{ ($tax_info&&$tax_info->address_road)?$tax_info->address_road:'' }}">
  </div>
  <div class="col-12 form-group">
    <label class="request" >{{ __('customer.text_address_province') }}</label>
    <select id="tax_province" name="province" class="form-control rounded-0 input-border-buttom" data-id_province="{{ $tax_info&&$tax_info->province?$tax_info->province:'' }}">
      <option value="">-{{ __('customer.text_address_province') }}-</option>
    </select>
  </div>
  <div class="col-12 form-group">
    <label class="request" >{{ __('customer.text_address_amphur') }}</label>
    <select id="tax_amphur" name="amphur" class="form-control rounded-0 input-border-buttom" data-id_amphur="{{ $tax_info&&$tax_info->amphur?$tax_info->amphur:'' }}">
      <option value="">-{{ __('customer.text_address_amphur') }}-</option>
    </select>
  </div>
  <div class="col-12 form-group">
    <label class="request">{{ __('customer.text_address_tumbon') }}</label>
    <select id="tax_district" name="district" class="form-control rounded-0 input-border-buttom" data-id_district="{{ $tax_info&&$tax_info->district?$tax_info->district:'' }}">
      <option value="">-{{ __('customer.text_address_tumbon') }}-</option>
    </select>
  </div>
  <div class="col-12 form-group">
    <label class="request">{{ __('customer.text_address_zipcode') }}</label>
    <input type="text" id="tax_postcode" name="postcode" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_zipcode') }}" value="{{ ($tax_info&&$tax_info->zip_code)?$tax_info->zip_code:'' }}">
  </div>
</div>
@endif