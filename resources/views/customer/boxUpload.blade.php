@if((new \Jenssegers\Agent\Agent())->isDesktop())
<div class=" box-shadow-gray rounded px-3 pt-4 pb-5">
  <form action="{{ url('update-upload-file/'.app()->getLocale()) }}" method="post" enctype="multipart/form-data">
  <h4 class="col-12 break-border-bottom m-0"><a href="{{ url('profile/'.app()->getLocale()) }}"><span class="font-weight-bold fontsize20 px-3 d-lg-none text-orange"><i class="fa-solid fa-bars"></i></span> </a> {{ __('customer.text_upload_file') }}</h4>
  <div class="col-12 mt-2">
    {{ csrf_field() }}
    <h5 class="mb-3">{{ __('customer.text_passport') }}</h5>
    <div class="col-12 rounded border-orange p-2 mt-2">
     <input type="file" name="upload_id_card" class="choose_file" data-upload_type="id_card" accept="image/*">
     <div class="choosen_id_card"></div>
     <i class="fas fa-upload" aria-hidden="true"></i> {{ __('customer.text_upload_file') }} {{ __('customer.text_passport') }}
   </div>
  </div>
  @if($data['customer']->id_card_file)
  <div class="col-12 mt-3">
    <img src="{{ url($data['customer']->id_card_file) }}" class="w-50">
    <a href="{{ url('delete-image/'.app()->getLocale().'?image_type=id_card')}}" class="btn box-shadow-gray-hover rounded-pill px-4 bg-dark-gray-hover border-0 text-white float-right"><i class="fa-solid fa-trash"></i> {{ __('customer.text_btn_delete') }}</a>
  </div> 
  @endif
  <div class="col-12 mt-5">
    <h5 class="mb-3">{{ __('customer.text_driver_license') }}</h5>
    <div class="col-12 rounded border-orange p-2 mt-2">
     <input type="file" name="upload_driver_card" class="choose_file" data-upload_type="driver_card" accept="image/*">
     <div class="choosen_driver_card"></div>
     <i class="fas fa-upload" aria-hidden="true"></i> {{ __('customer.text_upload_file') }} {{ __('customer.text_driver_license') }}
    </div>
  </div> 
  @if($data['customer']->driver_card_file)
  <div class="col-12 mt-3">
    <img src="{{ url($data['customer']->driver_card_file) }}" class="w-50">
    <a href="{{ url('delete-image/'.app()->getLocale().'?image_type=driver_card')}}" class="btn box-shadow-gray-hover rounded-pill px-4 bg-dark-gray-hover border-0 text-white float-right"><i class="fa-solid fa-trash"></i> {{ __('customer.text_btn_delete') }}</a>
  </div> 
  @endif
  <div class="col-12 text-center mt-5">
    <button type="submit" class="btn rounded-pill btn-block rounded bg-color-gd-hover border-0 text-white w-50 fontsize18 w-lg-25 d-inline-block box-shadow-gray">{{ __('main.text_btn_update') }}</button>
  </div>
</div>
@else
<div class="pt-4">
  <form action="{{ url('update-upload-file/'.app()->getLocale()) }}" method="post" enctype="multipart/form-data">
  <h4 class="col-12 break-border-bottom px-0"><a href="{{ url('profile/'.app()->getLocale()) }}"><span class="font-weight-bold fontsize22 d-lg-none text-orange"><i class="fa-solid fa-circle-left"></i></span> {{ __('customer.text_upload_file') }}</h4>
  <div class="col-12 mt-2">
    {{ csrf_field() }}
    <h5 class="mb-3">{{ __('customer.text_passport') }}</h5>
    <div class="col-12 rounded border-orange p-2 mt-2">
     <input type="file" name="upload_id_card" class="choose_file" data-upload_type="id_card" accept="image/*">
     <div class="choosen_id_card"></div>
     <i class="fas fa-upload" aria-hidden="true"></i> {{ __('customer.text_upload_file') }} {{ __('customer.text_passport') }}
   </div>
  </div>
  @if($data['customer']->id_card_file)
  <div class="col-12 mt-3">
    <img src="{{ url($data['customer']->id_card_file) }}" class="w-50">
    <a href="{{ url('delete-image/'.app()->getLocale().'?image_type=id_card')}}" class="btn box-shadow-gray-hover rounded-pill px-4 bg-dark-gray-hover border-0 text-white float-right"><i class="fa-solid fa-trash"></i> {{ __('customer.text_btn_delete') }}</a>
  </div> 
  @endif
  <div class="col-12 mt-5">
    <h5 class="mb-3">{{ __('customer.text_driver_license') }}</h5>
    <div class="col-12 rounded border-orange p-2 mt-2">
     <input type="file" name="upload_driver_card" class="choose_file" data-upload_type="driver_card" accept="image/*">
     <div class="choosen_driver_card"></div>
     <i class="fas fa-upload" aria-hidden="true"></i> {{ __('customer.text_upload_file') }} {{ __('customer.text_driver_license') }}
    </div>
  </div> 
  @if($data['customer']->driver_card_file)
  <div class="col-12 mt-3">
    <img src="{{ url($data['customer']->driver_card_file) }}" class="w-50">
    <a href="{{ url('delete-image/'.app()->getLocale().'?image_type=driver_card')}}" class="btn box-shadow-gray-hover rounded-pill px-4 bg-dark-gray-hover border-0 text-white float-right"><i class="fa-solid fa-trash"></i> {{ __('customer.text_btn_delete') }}</a>
  </div> 
  @endif
  <div class="col-12 text-center mt-5">
    <button type="submit" class="btn rounded-pill btn-block rounded bg-color-gd-hover border-0 text-white w-50 fontsize18 w-lg-25 d-inline-block box-shadow-gray">{{ __('main.text_btn_update') }}</button>
  </div>
</div>
@endif