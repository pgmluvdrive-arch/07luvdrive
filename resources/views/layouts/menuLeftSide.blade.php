<div class="menu-mobile p-3 box-shadow-gray rounded-right">
  <div class="col-12 px-0 text-right"><i class="fa-solid fa-circle-xmark fontsize24 text-orange close_menu"></i></div>
  <div class="col-12 pb-2 border-bottom"><a href="{{ url('/') }}">{{ __('main.title_menu_home') }}</a></div>
  <div class="col-12 py-2 border-bottom"><a href="{{ url('long-term/'.app()->getLocale()) }}">{{ __('main.title_weekly_monthly_rental') }}</a></div>
  <a href="document.php">
  <div class="col-12 py-2 border-bottom"><a href="{{ url('car-rental-document/'.app()->getLocale()) }}">{{ __('main.title_car_rental_documents') }}</a></div>
  <a href="about_me.php">
  <div class="col-12 py-2 border-bottom"><a href="{{ url('about-us/'.app()->getLocale()) }}">{{ __('main.title_about_us') }}</a></div>
  <div class="col-12 py-2 border-bottom"><a href="{{ url('luvdrive-guide/'.app()->getLocale()) }}">{{ __('main.title_luvdrive_guide') }}</a></div>
  <div class="col-12 py-2 border-bottom"><a href="{{ url('privacy-policy/'.app()->getLocale()) }}">{{ __('main.title_privacy_policy') }}</a></div>
  <div class="col-12 py-2 border-bottom"><a href="{{ url('condition-rent-car/'.app()->getLocale()) }}">{{ __('main.title_condition_rent_car') }}</a></div>
  <div class="col-12 pt-2 border-bottom"><a href="{{ url('contact-us/'.app()->getLocale()) }}">{{ __('main.title_contact_us') }}</a></div>
  <div class="col-12 pt-2 border-bottom"><a href="{{ url('join-us/'.app()->getLocale()) }}">{{ __('about.title_work_with_us') }}</a></div>
  <div class="col-12 pt-2"><a href="{{ url('partner-register/'.app()->getLocale()) }}" class="{{ (request()->segment(1) == 'partner-register')?'active':'' }}">{{ __('main.title_partner') }}</a></div>
</div>
