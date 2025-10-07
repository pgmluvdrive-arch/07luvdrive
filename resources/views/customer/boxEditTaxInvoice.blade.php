@php $tax_info = json_decode($data['customer']->tax_info) @endphp
@if((new \Jenssegers\Agent\Agent())->isDesktop())
<div class="box-shadow-gray rounded px-3 pt-4 pb-5">
  <form id="frm-update-tax-invoince" novalidate action="{{ url('update-tax-invoince/'.app()->getLocale()) }}" method="post">
    <h4 class="col-12 break-border-bottom"><a href="{{ url('profile/'.app()->getLocale())}}"><span class="font-weight-bold fontsize20 px-3 d-lg-none text-orange"><i class="fa-solid fa-bars"></i></span></a> {{ __('customer.text_edit_tax_invoice') }}</h4>
    <div class="row m-0">
      {{ csrf_field() }}
      <?php /*
      <div class="col-12 form-group">
        <div class="form-check form-check-inline">
          <input type="checkbox" name="tax_type" class="tax_type form-check-input" value="personal" {{ ($tax_info&&$tax_info->tax_type=='personal')?'checked':'' }}>
          <label class="form-check-label">บุคคลธรรมดา</label>
        </div>
        <div class="form-check form-check-inline">
          <input type="checkbox" name="tax_type" class="tax_type form-check-input" value="company" {{ ($tax_info&&$tax_info->tax_type=='company')?'checked':'' }}>
          <label class="form-check-label">นิติบุคคล</label>
        </div>
      </div>
      */?>

      <div class="col-12 form-group">
        <label>{{ __('customer.text_tax_id_card') }}</label>
        <input type="text" name="tax_id_card" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_tax_id_card') }}" value="{{ ($tax_info&&$tax_info->tax_id_card)?$tax_info->tax_id_card:'' }}">
      </div>
      <?php /*
      <div id="box-personal" class="row col-12">
        <div class="col-12">
          <label>ชื่อ-นามสกุล</label>
          <input type="text" name="tax_person_name" class="form-control rounded-0 input-border-buttom" placeholder="กรอกชื่อ" value="{{ ($tax_info&&$tax_info->tax_person_name)?$tax_info->tax_person_name:'' }}">
        </div>
      </div>
      */?>
      <div id="box-company" class="row col-12">
        <div class="col-6">
          <label>{{ __('customer.text_tax_company') }}</label>
          <input type="text" name="tax_company_name" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_tax_company') }}" value="{{ ($tax_info&&$tax_info->tax_company_name)?$tax_info->tax_company_name:'' }}">
        </div>
        <div class="col-6">
          <label>{{ __('customer.text_tax_branch_company') }}</label>
          <input type="text" name="tax_company_branch" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_tax_branch_company') }}" value="{{ ($tax_info&&$tax_info->tax_company_branch)?$tax_info->tax_company_branch:'' }}">
        </div>
      </div>
      <div class="col-3 form-group">
        <label>{{ __('customer.text_address_no') }}</label>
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
        <input type="text" name="address_soi" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_soi') }}" value="{{ ($tax_info&&$tax_info->address_soi)?$tax_info->address_soi:'' }}">
      </div>
      <div class="col-6 form-group">
        <label>{{ __('customer.text_address_road') }}</label>
        <input type="text" name="address_road" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_road') }}" value="{{ ($tax_info&&$tax_info->address_road)?$tax_info->address_road:'' }}">
      </div>
      <div class="col-6 form-group">
        <label>{{ __('customer.text_address_province') }}</label>
        <select id="tax_province" name="province" class="form-control rounded-0 input-border-buttom" data-id_province="{{ $tax_info&&$tax_info->province?$tax_info->province:'' }}">
          <option value="">-{{ __('customer.text_address_province') }}-</option>
        </select>
      </div>
      <div class="col-6 form-group">
        <label>{{ __('customer.text_address_amphur') }}</label>
        <select id="tax_amphur" name="amphur" class="form-control rounded-0 input-border-buttom" data-id_amphur="{{ $tax_info&&$tax_info->amphur?$tax_info->amphur:'' }}">
          <option value="">-{{ __('customer.text_address_amphur') }}-</option>
        </select>
      </div>
      <div class="col-6 form-group">
        <label>{{ __('customer.text_address_tumbon') }}</label>
        <select id="tax_district" name="district" class="form-control rounded-0 input-border-buttom" data-id_district="{{ $tax_info&&$tax_info->district?$tax_info->district:'' }}">
          <option value="">-{{ __('customer.text_address_tumbon') }}-</option>
        </select>
      </div>
      <div class="col-6 form-group">
        <label>{{ __('customer.text_address_zipcode') }}</label>
        <input type="text" id="tax_postcode" name="postcode" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_zipcode') }}" value="{{ ($tax_info&&$tax_info->zip_code)?$tax_info->zip_code:'' }}">
      </div>
      <div class="col-12 text-center profile_edit">
        <button type="submit" class="btn rounded-pill btn-block rounded bg-color-gd-hover border-0 text-white w-50 fontsize18 w-lg-25 d-inline-block box-shadow-gray">{{ __('main.text_btn_update') }}</button>
      </div>
    </div>
  </form>
</div>
@else
<div class="pt-4">
  <form id="frm-update-tax-invoince" novalidate action="{{ url('update-tax-invoince/'.app()->getLocale()) }}" method="post">
    <h4 class="col-12 break-border-bottom px-0"><a href="{{ url('profile/'.app()->getLocale())}}"><span class="font-weight-bold fontsize22 d-lg-none text-orange"><i class="fa-solid fa-circle-left"></i></span></a> {{ __('customer.text_edit_tax_invoice') }}</h4>
    <div class="row m-0">
      {{ csrf_field() }}
      <?php /*
      <div class="col-12 form-group">
        <div class="form-check form-check-inline">
          <input type="checkbox" name="tax_type" class="tax_type form-check-input" value="personal" {{ ($tax_info&&$tax_info->tax_type=='personal')?'checked':'' }}>
          <label class="form-check-label">บุคคลธรรมดา</label>
        </div>
        <div class="form-check form-check-inline">
          <input type="checkbox" name="tax_type" class="tax_type form-check-input" value="company" {{ ($tax_info&&$tax_info->tax_type=='company')?'checked':'' }}>
          <label class="form-check-label">นิติบุคคล</label>
        </div>
      </div>
      */?>

      <div class="col-12 form-group">
        <label>{{ __('customer.text_tax_id_card') }}</label>
        <input type="text" name="tax_id_card" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_tax_id_card') }}" value="{{ ($tax_info&&$tax_info->tax_id_card)?$tax_info->tax_id_card:'' }}">
      </div>
      <?php /*
      <div id="box-personal" class="row col-12">
        <div class="col-12">
          <label>ชื่อ-นามสกุล</label>
          <input type="text" name="tax_person_name" class="form-control rounded-0 input-border-buttom" placeholder="กรอกชื่อ" value="{{ ($tax_info&&$tax_info->tax_person_name)?$tax_info->tax_person_name:'' }}">
        </div>
      </div>
      */?>
      <div id="box-company" class="row col-12">
        <div class="col-12">
          <label>{{ __('customer.text_tax_company') }}</label>
          <input type="text" name="tax_company_name" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_tax_company') }}" value="{{ ($tax_info&&$tax_info->tax_company_name)?$tax_info->tax_company_name:'' }}">
        </div>
        <div class="col-12">
          <label>{{ __('customer.text_tax_branch_company') }}</label>
          <input type="text" name="tax_company_branch" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_tax_branch_company') }}" value="{{ ($tax_info&&$tax_info->tax_company_branch)?$tax_info->tax_company_branch:'' }}">
        </div>
      </div>
      <div class="col-6 form-group">
        <label>{{ __('customer.text_address_no') }}</label>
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
        <input type="text" name="address_soi" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_soi') }}" value="{{ ($tax_info&&$tax_info->address_soi)?$tax_info->address_soi:'' }}">
      </div>
      <div class="col-12 form-group">
        <label>{{ __('customer.text_address_road') }}</label>
        <input type="text" name="address_road" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_road') }}" value="{{ ($tax_info&&$tax_info->address_road)?$tax_info->address_road:'' }}">
      </div>
      <div class="col-12 form-group">
        <label>{{ __('customer.text_address_province') }}</label>
        <select id="tax_province" name="province" class="form-control rounded-0 input-border-buttom" data-id_province="{{ $tax_info&&$tax_info->province?$tax_info->province:'' }}">
          <option value="">-{{ __('customer.text_address_province') }}-</option>
        </select>
      </div>
      <div class="col-12 form-group">
        <label>{{ __('customer.text_address_amphur') }}</label>
        <select id="tax_amphur" name="amphur" class="form-control rounded-0 input-border-buttom" data-id_amphur="{{ $tax_info&&$tax_info->amphur?$tax_info->amphur:'' }}">
          <option value="">-{{ __('customer.text_address_amphur') }}-</option>
        </select>
      </div>
      <div class="col-12 form-group">
        <label>{{ __('customer.text_address_tumbon') }}</label>
        <select id="tax_district" name="district" class="form-control rounded-0 input-border-buttom" data-id_district="{{ $tax_info&&$tax_info->district?$tax_info->district:'' }}">
          <option value="">-{{ __('customer.text_address_tumbon') }}-</option>
        </select>
      </div>
      <div class="col-12 form-group">
        <label>{{ __('customer.text_address_zipcode') }}</label>
        <input type="text" id="tax_postcode" name="postcode" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_zipcode') }}" value="{{ ($tax_info&&$tax_info->zip_code)?$tax_info->zip_code:'' }}">
      </div>
      <div class="col-12 text-center profile_edit">
        <button type="submit" class="btn rounded-pill btn-block rounded bg-color-gd-hover border-0 text-white w-50 fontsize18 w-lg-25 d-inline-block box-shadow-gray">{{ __('main.text_btn_update') }}</button>
      </div>
    </div>
  </form>
</div>
@endif