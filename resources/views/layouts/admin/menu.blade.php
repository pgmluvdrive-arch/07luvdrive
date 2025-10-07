<nav class="navbar navbar-expand-lg navbar-light bg-light font14">
  <a class="navbar-brand" href="{{ url('/'.app()->getLocale()) }}" target="_blank">
    <img src="{{ url('public/assets/images/logo-luvdrive.gif') }}" style="width: 100px;">
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse mt-2 justify-content-between" id="navbarNavDropdown">
    <ul class="navbar-nav">
    @php
    $active_menu = '';
    $main_menu_th = '';
    $main_menu_en = '';
    $select_main_menu_th = '';
    $select_main_menu_en = '';
    $select_menu_list = '';
    $link_select_menu_list = '';
    $use_menu = explode(',', session('admin')->menu_display);
    $menu = \App\Helpers\AdminHelper::menuHelper($branch['id_branch']);
    foreach($menu as $index => $item)
    {
      if(in_array($index,$use_menu))
      {
        if(isset($item['menu_list'])&&$item['menu_list'])
        {
          $class_dropdown = 'dropdown';
          $dropdown_toggle = 'dropdown-toggle';
        }
        else
        {
          $class_dropdown = '';
          $dropdown_toggle = '';
        }

        if($item['main_menu_en']==$data['menu_title_en'])
        {
          $active_menu = 'active';
          $main_menu_th = $item['main_menu_th'];
          $main_menu_en = $item['main_menu_en'];
          $select_main_menu_th = $item['main_menu_th'];
          $select_main_menu_en = $item['main_menu_en'];
        }
        else
        {
          $active_menu = '';
          $main_menu_th = '';
          $main_menu_en = '';
        }
    @endphp
      <li class="nav-item {{ $class_dropdown }}">
        <a class="nav-link {{ $dropdown_toggle }} text-dark {{ $active_menu }}" href="{{ $item['link_menu'] }}" id="navbarDropdownMenuLink" data-toggle="{{ $class_dropdown }}">{{ $item['main_menu_th'] }}</a>
        @if(isset($item['menu_list'])&&$item['menu_list'])
        <div class="dropdown-menu font14" aria-labelledby="navbarDropdownMenuLink">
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
    @php
      }
    }
    @endphp
    </ul>
    <ul class="navbar-nav">
      <li><span class="navbar-text"><a href="http://www.harleyboyd.com/harley-boyd-admin/th" class="text-orange" target="_blank"><img src="{{ url('public/assets/images/admin/logo-harley-boyd.png') }}" width="24px" class="mr-1">รถจักรยานยนต์</a></span></li>
      <li class="nav-item dropdown mx-3">
        <a class="nav-link dropdown-toggle text-primary" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">เปลี่ยนสาขา</a>
        <div class="dropdown-menu font14" aria-labelledby="navbarDropdownMenuLink">
          <a class="dropdown-item" href="{{ url('luvdrive-admin/dashboard/'.app()->getLocale().'/1') }}" target="_blank">กรุงเทพฯและดอนเมือง</a>
          <a class="dropdown-item" href="{{ url('luvdrive-admin/dashboard/'.app()->getLocale().'/3') }}" target="_blank">ภูเก็ต</a>
          <a class="dropdown-item" href="{{ url('luvdrive-admin/dashboard/'.app()->getLocale().'/5') }}" target="_blank">สุวรรณภูมิ</a>
          <a class="dropdown-item" href="{{ url('luvdrive-admin/dashboard/'.app()->getLocale().'/2') }}" target="_blank">เชียงใหม่</a>
        </div>
      </li>
      <li><span class="navbar-text"><a href="{{ url('luvdrive-admin/logout/'.app()->getLocale()) }}" class="text-orange"><i class="fa-solid fa-right-from-bracket"></i> ออกจากระบบ</a></span></li>
    </ul>
  </div>
</nav>

<div class="container-fluid my-4">
  <section>
    <div class="row">
      <div class="col-lg-6 col-12">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-white p-0 mb-0 d-flex align-items-end">
            <li class="breadcrumb-item"><h4 class="mb-0">{{ str_replace('Luv Drive', '', $branch['branch_title']) }}</h4></li>
            @if(isset($data['menu_title_en'])&&($data['menu_title_en'] != 'dashboard'))
            <li class="breadcrumb-item"><a href="{{ url('luvdrive-admin/dashboard/'.app()->getLocale().'/'.$branch['id_branch']) }}" class="text-muted">หน้าหลัก</a></li>
              @if($select_main_menu_th)
              <li class="breadcrumb-item {{ $select_menu_list?'':'active' }} text-muted" aria-current="page">{{ $select_main_menu_th }}</li>
              @endif

              @if($select_menu_list)
                <li class="breadcrumb-item active text-orange" aria-current="page"><a href="{{ url('luvdrive-admin/'.$link_select_menu_list.'/'.app()->getLocale().'/'.$branch['id_branch']) }}" class="text-orange">{{ $select_menu_list }}</a></li>
              @endif
            @endif
          </ol>
        </nav>
      </div>
      <div class="col-6 text-right">
        @if(((session('admin')->id_department==2)&&(request()->segment(2) != 'edit-booking'))||((session('admin')->user_role==1)&&(request()->segment(2) != 'edit-booking')))
        <a href="javascript:void(0)" class="btn btn-sm btn-orange mr-1 btn-check-customer"><i class="fa-solid fa-user"></i> ตรวจคุณสมบัติผู้เช่า</a>
        <a href="javascript:void(0)" class="btn btn-sm btn-5655d5 mx-1 btn-calculator-booking-morich"><i class="fa-solid fa-calculator"></i> คำนวณราคาโมริช</a>
        <a href="javascript:void(0)" class="btn btn-sm btn-orange mx-1 btn-calculator-booking"><i class="fa-solid fa-calculator"></i> คำนวณราคาเลิฟไดร์ฟ</a>
        @endif
        <!--<a href="#" class="btn btn-sm btn-warning mx-1"><i class="fas fa-file-invoice"></i> ใบสั่งจราจร</a>
        <a href="#" class="btn btn-sm btn-danger mx-1"><i class="fa-solid fa-user-secret"></i> ค้นหาแบล็คลิสต์</a>
        <a href="#" class="btn btn-sm btn-primary mx-1"><i class="fas fa-tools"></i> แจ้งปัญหารถยนต์</a>-->
      </div>
    </div>
  </section>
</div>
