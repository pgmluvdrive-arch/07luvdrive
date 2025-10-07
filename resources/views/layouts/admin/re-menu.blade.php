<header class="header">
  <div class="container-fluid py-2 bg-light d-none d-md-none d-lg-block d-xl-block">
    <div class="d-flex justify-content-between align-items-center">
      <ul class="nav">
        <a href="{{ url('/'.app()->getLocale()) }}" class="text-orange" target="_blank">
          <img src="{{ url('public/assets/images/logo-luvdrive-new.png') }}" style="width: 150px;">
        </a>
      </ul>
      <ul class="nav">
        <li class="nav-item">
          <a class="nav-link text-orange" href="http://www.harleyboyd.com/harley-boyd-admin/th" class="text-orange" target="_blank"><img src="{{ url('public/assets/images/admin/logo-harley-boyd.png') }}" width="24px" class="mr-1"> รถจักรยานยนต์</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-orange" data-toggle="dropdown" href="#" role="button" aria-expanded="false">
            @if($branch['id_branch']==1)
              สาขากรุงเทพฯและดอนเมือง
            @elseif($branch['id_branch']==3)
              สาขาภูเก็ต
            @elseif($branch['id_branch']==5)
              สาขาสุวรรณภูมิ
            @endif
            </a>
          <div class="dropdown-menu font-size-14">
            <a class="dropdown-item" href="{{ url('luvdrive-admin/dashboard/'.app()->getLocale().'/1') }}" target="_blank">กรุงเทพฯและดอนเมือง</a>
            <!--<a class="dropdown-item" href="{{ url('luvdrive-admin/dashboard/'.app()->getLocale().'/2') }}" target="_blank">เชียงใหม่</a>-->
            <a class="dropdown-item" href="{{ url('luvdrive-admin/dashboard/'.app()->getLocale().'/5') }}" target="_blank">สุวรรณภูมิ</a>
            <a class="dropdown-item" href="{{ url('luvdrive-admin/dashboard/'.app()->getLocale().'/3') }}" target="_blank">ภูเก็ต</a>
          </div>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-333 px-0" data-toggle="dropdown" href="#" role="button" aria-expanded="false">{{ (isset(session('admin')->display_name)&&session('admin')->display_name)?session('admin')->display_name:((isset(session('admin')->firstname)&&session('admin')->firstname)?session('admin')->firstname:'') }}</a>
          <div class="dropdown-menu font-size-14">
            <a class="dropdown-item edit-profile" href="javascript:void(0)" data-id_admin="{{ (isset(session('admin')->id)&&session('admin')->id)?session('admin')->id:'' }}">ข้อมูลส่วนตัว</a>
          </div>
        </li>
        <li class="nav-item mr-3"><span class="navbar-text"></span></li>
        <li class="nav-item"><span class="navbar-text"><a href="{{ url('luvdrive-admin/logout/'.app()->getLocale()) }}" class="text-orange"><i class="fa-solid fa-right-from-bracket"></i> ออกจากระบบ</a></span></li>
      </ul>
    </div>
  </div>
  <div class="nav-menu">
    <nav class="navbar navbar-expand-lg navbar-light bg-white pb-0">
      <a href="{{ url('/'.app()->getLocale()) }}" class="navbar-brand d-sm-block d-md-block d-lg-none d-xl-none" target="_blank"><img src="{{ url('public/assets/images/logo-luvdrive-new.png') }}" style="width: 150px;"></a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNavDropdown">
        <ul class="nav d-sm-block d-md-none d-lg-none">
          <li class="nav-item">
            <a class="nav-link text-orange edit-profile" href="javascript:void(0)" data-id_admin="{{ (isset(session('admin')->id)&&session('admin')->id)?session('admin')->id:'' }}">ข้อมูลส่วนตัว</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-orange" href="http://www.harleyboyd.com/harley-boyd-admin/th" class="text-orange" target="_blank"><img src="{{ url('public/assets/images/admin/logo-harley-boyd.png') }}" width="24px" class="mr-1"> รถจักรยานยนต์</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-orange" data-toggle="dropdown" href="#" role="button" aria-expanded="false">เปลี่ยนสาขา</a>
            <div class="dropdown-menu font-size-14">
              <a class="dropdown-item" href="{{ url('luvdrive-admin/dashboard/'.app()->getLocale().'/1') }}" target="_blank">กรุงเทพฯและดอนเมือง</a>
              <!--<a class="dropdown-item" href="{{ url('luvdrive-admin/dashboard/'.app()->getLocale().'/2') }}" target="_blank">เชียงใหม่</a>-->
              <a class="dropdown-item" href="{{ url('luvdrive-admin/dashboard/'.app()->getLocale().'/5') }}" target="_blank">สุวรรณภูมิ</a>
              <a class="dropdown-item" href="{{ url('luvdrive-admin/dashboard/'.app()->getLocale().'/3') }}" target="_blank">ภูเก็ต</a>
            </div>
          </li>
          <li class="nav-item"><span class="navbar-text"><a href="{{ url('luvdrive-admin/logout/'.app()->getLocale()) }}" class="text-orange"><i class="fa-solid fa-right-from-bracket"></i> ออกจากระบบ</a></span></li>
        </ul>
        <ul class="navbar-nav">
          @php
            $active_menu = '';
            $main_menu_th = '';
            $main_menu_en = '';
            $select_main_menu_th = '';
            $select_main_menu_en = '';
            $select_menu_list = '';
            $link_select_menu_list = '';
            $use_menu = (isset(session('admin')->menu_display)&&session('admin')->menu_display)?explode(',', session('admin')->menu_display):array();
            $menu = \App\Helpers\MenuHelper::menuHelper($branch['id_branch']);
          @endphp

          @foreach($menu as $index => $item)
            @if(in_array($index,$use_menu))
              @if(isset($item['menu_list'])&&$item['menu_list'])
                @php
                  $class_dropdown = 'dropdown';
                  $dropdown_toggle = 'dropdown-toggle';
                @endphp
              @else
                @php
                  $class_dropdown = '';
                  $dropdown_toggle = '';
                @endphp
              @endif

              @if($item['main_menu_en']==$data['menu_title_en'])
                @php
                  $active_menu = 'active';
                  $main_menu_th = $item['main_menu_th'];
                  $main_menu_en = $item['main_menu_en'];
                  $select_main_menu_th = $item['main_menu_th'];
                  $select_main_menu_en = $item['main_menu_en'];
                @endphp
              @else
                @php
                  $active_menu = '';
                  $main_menu_th = '';
                  $main_menu_en = '';
                @endphp
              @endif
              <li class="nav-item {{ $class_dropdown }}">
                <a class="nav-link font-size-16 {{ $active_menu }} {{ $dropdown_toggle }}" href="{{ $item['link_menu'] }}" data-toggle="{{ $class_dropdown }}"><i class="fa-solid {{ $item['main_menu_icon'] }} mr-1"></i>{{ $item['main_menu_th'] }}</a>

                @if(isset($item['menu_list'])&&$item['menu_list'])
                <div class="dropdown-menu font-size-16">
                  @foreach($item['menu_list'] as $menu_list_key => $val)
                    @php
                    if(isset($data['menu_list_en'])&&($data['menu_list_en']==$menu_list_key))
                    { 
                      $select_menu_list = $val['menu_title'];
                      $link_select_menu_list = $menu_list_key;
                    }
                    @endphp
                    <a class="dropdown-item" href="{{ $val['link_menu'] }}">{{ $val['menu_title'] }}</a>
                  @endforeach
                </div>
                @endif
              </li>              
            @endif
          @endforeach
        </ul>
      </div>
    </nav>
  </div>
</header>

<div class="container-fluid mt-4">
  <div class="row no-gutters justify-content-md-between">
    <div class="col-md-4 col-12">
      <h5 class="font-weight-500">{{ $select_main_menu_th }}
        @if($select_menu_list)
         : <span class="text-orange">{{ $select_menu_list }}</span>
        @endif
      </h5>
    </div>
    @if(session()->has('app')&&(session('app')==1))
    @else
    <div class="col-md-8 col-12 text-md-right">
        
        @if(isset(session('admin')->user_role)&&(session('admin')->user_role==1))
        <a href="{{ url('luvdrive-admin/generate-link/'.app()->getLocale().'/'.$branch['id_branch']) }}" class="btn btn-sm btn-orange mr-1 mb-2"><i class="fa-solid fa-link mr-1 "></i>จัดการลิงก์</a>
        @endif
        <a href="{{ url('luvdrive-admin/time-work/'.app()->getLocale().'/'.$branch['id_branch']) }}" class="btn btn-sm btn-333 mr-1 mb-2"><i class="fa-solid fa-clock mr-1 "></i>เช็คเวลาเข้า-ออกงาน </a>  
        @if(isset(session('admin')->id_department)&&((session('admin')->id_department==2)&&(request()->segment(2) != 'edit-booking'))||(isset(session('admin')->user_role)&&(session('admin')->user_role==1)))
        <a href="{{ url('luvdrive-admin/notify-car-problem/'.app()->getLocale().'/'.$branch['id_branch']) }}" class="btn btn-sm btn-orange mr-1 mb-2"><i class="fa-solid fa-envelope-open-text mr-1"></i>แจ้งปัญหารถยนต์</a>
        <a href="javascript:void(0)" class="btn btn-sm btn-333 mr-1 mb-2 btn-find-booking"><i class="fa-solid fa-magnifying-glass mr-1"></i>ค้นหา Booking/ทะเบียนรถ</a>
        <!--<a href="{{ url('luvdrive-admin/ticket/'.app()->getLocale().'/'.$branch['id_branch']) }}" class="btn btn-sm btn-333 mr-1 mb-2"><i class="fa-solid fa-envelope-open-text mr-1"></i>ใบสั่งจราจร</a>-->
        <a href="{{ url('luvdrive-admin/swindler/'.app()->getLocale().'/'.$branch['id_branch']) }}" class="btn btn-sm btn-orange mr-1 mb-2"><i class="fa-solid fa-user-secret mr-1"></i>ตรวจสอบมิจฉาชีพ</a>
        <a href="javascript:void(0)" class="btn btn-sm btn-333 mr-1 mb-2 btn-sendmail-customer"><i class="fa-solid fa-paper-plane mr-1"></i>ส่งอีเมลหาลูกค้า</a>
        <a href="javascript:void(0)" class="btn btn-sm btn-orange mr-1 mb-2 btn-check-customer"><i class="fa-solid fa-user mr-1"></i>ตรวจคุณสมบัติผู้เช่า</a>
        <a href="javascript:void(0)" class="btn btn-sm btn-333 mr-1 mb-2 btn-calculator-booking-morich"><i class="fa-solid fa-calculator mr-1"></i>คำนวณโมริช</a>
        <a href="javascript:void(0)" class="btn btn-sm btn-orange mb-2 mr-1 btn-calculator-booking"><i class="fa-solid fa-calculator mr-1"></i>คำนวณเลิฟไดร์ฟ</a>
        <a href="javascript:void(0)" class="btn btn-sm btn-333 btn-move-car mb-2"><i class="fas fa-car mr-1"></i>ย้ายรถยนต์</a>
        @endif    
    </div>
    @endif
  </div>
</div>

