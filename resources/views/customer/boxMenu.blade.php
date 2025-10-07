@if((new \Jenssegers\Agent\Agent())->isDesktop())
<div class="col-12 pr-0 pt-2 rounded my-4" style="height:680px; background:#f7f7f7;">
  <div class="col-12 pl-0 pr-0 ">
    <div class="col-12  p-3 ml-2 bg-color-gd rounded box-shadow-main text-white mt--5">
      <div class="row">
        <div class="col-12 pb-3"><h5>คุณ{{ $data['customer']->name }} {{ $data['customer']->lastname }}</h5></div>
        <img src="{{ url('public/assets/images/icon/card-right.png') }}" class="card-right">
        <img src="{{ url('public/assets/images/icon/card-left.png') }}" class="card-left">
        <div class="col-6 d-flex align-items-end">
          <img src="{{ url('public/assets/images/car-card.png') }}" class="w-100">
        </div>
        <div class="col-6 text-right d-flex align-items-end justify-content-end">
          <div >
            <h6 class="m-0">{{ __('customer.text_point') }}</h6>
            <h3 class="m-0">{{ ($data['customer']->point>=0)?number_format($data['customer']->point):0 }}</h3>
            <div class="fontsize12"><a href="{{ url('view-score/'.app()->getLocale()) }}" class="text-white">ดูคะแนน</a></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 mt-3 ml-2 pt-2 pr-0 bg-white box-shadow-main rounded user_menu" id="menu_user">
    <div class="col-12 py-3 border-bottom-orange {{ (request()->segment(1) == 'profile')?'active':'' }}">
      <a href="{{ url('profile/'.app()->getLocale()) }}">
        <i class="col-3 pl-0 fa-solid fa-file-invoice {{ (request()->segment(1) == 'profile')?'text-white':'text-orange' }} text-center fontsize30"></i>{{ __('customer.text_personal_information') }}<span class="menu-right d-lg-none"><i class="fa-solid fa-angle-right"></i></span>
      </a>
    </div>
    <div class="col-12 py-3 border-bottom-orange {{ (request()->segment(1) == 'change-password')?'active':'' }}">
      <a href="{{ url('change-password/'.app()->getLocale()) }}">
        <i class="col-3 pl-0 fa-solid fa-lock {{ (request()->segment(1) == 'change-password')?'text-white':'text-orange' }} text-center fontsize30"></i>{{ __('customer.text_change_password') }}<span class="menu-right d-lg-none"><i class="fa-solid fa-angle-right"></i></span>
      </a>
    </div>
    <div class="col-12 py-3 border-bottom-orange {{ (request()->segment(1) == 'edit-tax-invoice')?'active':'' }}">
      <a href="{{ url('edit-tax-invoice/'.app()->getLocale()) }}">
        <i class="col-3 pl-0 fa-solid fa-file-lines {{ (request()->segment(1) == 'edit-tax-invoice')?'text-white':'text-orange' }} text-center fontsize30"></i>{{ __('customer.text_title_tax_invoice') }}<span class="menu-right d-lg-none"><i class="fa-solid fa-angle-right"></i></span>
      </a>
    </div>
    <div class="col-12 py-3 border-bottom-orange {{ (request()->segment(1) == 'upload-file')?'active':'' }}">
      <a href="{{ url('upload-file/'.app()->getLocale()) }}">
        <i class="col-3 pl-0 fa-solid fa-cloud-arrow-up {{ (request()->segment(1) == 'upload-file')?'text-white':'text-orange' }} text-center fontsize30"></i>{{ __('customer.text_upload_file') }}<span class="menu-right d-lg-none"><i class="fa-solid fa-angle-right"></i></span>
      </a>
    </div>
    <div class="col-12 py-3 border-bottom-orange {{ (request()->segment(1) == 'history-carrent')?'active':'' }}">
      <a href="{{ url('history-carrent/'.app()->getLocale()) }}">
        <i class="col-3 pl-0 fa-solid fa-timeline {{ (request()->segment(1) == 'history-carrent')?'text-white':'text-orange' }} text-center fontsize30"></i>{{ __('customer.text_car_rental_history') }}<span class="menu-right d-lg-none"><i class="fa-solid fa-angle-right"></i></span>
      </a>
    </div>
    <div class="col-12 py-3 border-bottom-orange {{ (request()->segment(1) == 'reward')?'active':'' }}">
      <a href="{{ url('reward/'.app()->getLocale()) }}">
        <i class="col-3 pl-0 fa-solid fa-gift {{ (request()->segment(1) == 'reward')?'text-white':'text-orange' }} text-center fontsize30 animation-flash-3"></i>{{ __('customer.title_redeem_reward') }}<span class="menu-right d-lg-none"><i class="fa-solid fa-angle-right"></i></span>
      </a>
    </div>
    <div class="col-12 py-3 border-bottom-orange {{ (request()->segment(1) == 'my-coupon')?'active':'' }}">
      <a href="{{ url('my-coupon/'.app()->getLocale()) }}">
        <i class="col-3 pl-0 fa-solid fa-ticket {{ (request()->segment(1) == 'my-coupon')?'text-white':'text-orange' }} text-center fontsize30 "></i>{{ __('customer.title_my_reward') }}<span class="menu-right d-lg-none"><i class="fa-solid fa-angle-right"></i></span>
      </a>
    </div>
    <div class="col-12 py-3">
      <a href="{{ url('sign-out') }}">
        <i class="col-3 pl-0 fa-solid fa-circle-xmark text-orange text-center fontsize30"></i>{{ __('main.text_logout') }}
      </a>
    </div>
  </div>
</div>
@else
<div class="row">
  <div class="col-12 bg-color-gd pb-5">
    <div class="row py-3 px-3 text-white">
      <div class="col-7">คุณ{{ $data['customer']->name }} {{ $data['customer']->lastname }}</div>
      <div class="col-5 text-right fontsize14"><i class="fa-solid fa-right-from-bracket"></i> {{ __('main.text_logout') }}</div>
      <div class="col-3 bg-white ml-3 rounded px-1 fontsize12 text-orange text-center"><i class="fa-solid fa-pencil"></i> <a href="{{ url('edit-profile/'.app()->getLocale()) }}">แก้ไขข้อมูล</a></div>
      <div class="col-12 pb-3"></div>
      <img src="{{ url('public/assets/images/icon/card-right.png') }}" class="card-right pr-2">
      <img src="{{ url('public/assets/images/icon/card-left.png') }}" class="card-left pl-2">
      <div class="col-6 d-flex align-items-end"><img src="{{ url('public/assets/images/car-card.png') }}" class="w-100"></div>
      <div class="col-6 text-right">
        <h5 class="m-0">{{ __('customer.text_point') }}</h5>
        <h2 class="m-0">{{ ($data['customer']->point>=0)?number_format($data['customer']->point):0 }}</h2>
        <div class="fontsize12"><a href="{{ url('view-score/'.app()->getLocale()) }}" class="text-white">ดูคะแนน</a></div>
      </div>
    </div>
  </div>
  <div class="col-12 px-4 pt-4 bg-white booking-content">
    <div class="bg-booking-car rounded p-3 box-shadow-gray">
      <div class="row mt-4 align-items-end">
        <div class="col-12">
          <h5>สร้างทริปใหม่สุดพิเศษ</h5>
          <button class="bg-white text-white text-center bg-color-gd-hover text-orange border-0 rounded-pill px-4">เลือกรถยนต์</button>
        </div>
      </div>
    </div>
  </div>
  <div class="text-center bg-content px-3">
    <div class="row px-2 pt-4 mt-2 row-cols-3 align-items-end">
      <div class="col mt-3 mb-4 px-2">
        <div class="border shadow-sm rounded py-3 px-1">
          <a href="{{ url('change-password/'.app()->getLocale()) }}">
            <div class="booking-icon pt-3">
                <i class="fa-solid fa-lock text-white fontsize24"></i>
            </div>
            <div class="fontsize12 mt-4 pt-3">{{ __('customer.text_change_password') }}</div>
          </a>
        </div>
      </div>
      <div class="col mt-3 mb-4 px-2">
        <div class="border shadow-sm rounded py-3 px-1">
          <a href="{{ url('edit-tax-invoice/'.app()->getLocale()) }}">
            <div class="booking-icon pt-3">
                <i class="fa-solid fa-file-lines text-white fontsize24"></i>
            </div>
            <div class="fontsize12 mt-4 pt-3">{{ __('customer.text_title_tax_invoice') }}</div>
          </a>
        </div>
      </div>
      <div class="col mt-3 mb-4 px-2">
        <div class="border shadow-sm rounded py-3 px-1">
          <a href="{{ url('upload-file/'.app()->getLocale()) }}">
            <div class="booking-icon pt-3">
                <i class="fa-solid fa-cloud-arrow-up text-white fontsize24"></i>
            </div>
            <div class="fontsize12 mt-4 pt-3">{{ __('customer.text_upload_file') }}</div>
          </a>
        </div>
      </div>
      <div class="col mt-3 mb-4 px-2">
        <div class="border shadow-sm rounded py-3 px-1">
          <a href="{{ url('history-carrent/'.app()->getLocale()) }}">
            <div class="booking-icon pt-3">
                <i class="fa-solid fa-timeline text-white fontsize24"></i>
            </div>
            <div class="fontsize12 mt-4 pt-3">{{ __('customer.text_car_rental_history') }}</div>
          </a>
        </div>
      </div>
      <div class="col mt-3 mb-4 px-2">
        <div class="border shadow-sm rounded py-3 px-1">
          <a href="{{ url('reward/'.app()->getLocale()) }}">
            <div class="booking-icon pt-3">
                <i class="fa-solid fa-gift text-white fontsize24"></i>
            </div>
            <div class="fontsize12 mt-4 pt-3">{{ __('customer.title_redeem_reward') }}</div>
          </a>
        </div>
      </div>
      <div class="col mt-3 mb-4 px-2">
        <div class="border shadow-sm rounded py-3 px-1">
          <a href="{{ url('my-coupon/'.app()->getLocale()) }}">
            <div class="booking-icon pt-3">
                <i class="fa-solid fa-ticket text-white fontsize24"></i>
            </div>
            <div class="fontsize12 mt-4 pt-3">{{ __('customer.title_my_reward') }}</div>
          </a>
        </div>
      </div>
      <div class="col-12 mt-2 mb-3 px-2">
        <div class="border shadow-sm rounded py-2 px-1 bg-light">
          <a href="{{ url('sign-out') }}"><i class="fa-solid fa-right-from-bracket text-orange"></i> {{ __('main.text_logout') }}</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endif