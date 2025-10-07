@if((new \Jenssegers\Agent\Agent())->isDesktop())
<div class="box-shadow-gray rounded px-3 pt-4 pb-4 form_password">
  <h4 class="col-12 break-border-bottom m-0"><a href="{{ url('profile/'.app()->getLocale()) }}"><span class="font-weight-bold fontsize20 px-3 d-lg-none text-orange"><i class="fa-solid fa-bars"></i></span> </a> คะแนนทั้งหมด</h4>
  <div class="col-12 py-3 mb-3 text-center tab-order ">
    <button type="button" class="btn-point-status btn btn-block mt-0 rounded-pill bg-dark-gray-hover border-0 text-white w-25 d-inline-block active" data-point_status="1">คะแนนทั้งหมด</button>
    <button type="button" class="btn-point-status btn btn-block mt-0 rounded-pill bg-dark-gray-hover border-0 text-white w-25 d-inline-block" data-point_status="3">หมดอายุ</button>
  </div>
  <div class="content-loading"></div>
  <div id="box-history-score"></div>
</div>
@else
<div class="pt-4">
  <h4 class="col-12 break-border-bottom px-0"><a href="{{ url('profile/'.app()->getLocale()) }}"><span class="font-weight-bold fontsize22 d-lg-none text-orange"><i class="fa-solid fa-circle-left"></i></span></a> คะแนนทั้งหมด</h4>
  <div class="col-12 py-3 px-0 mb-3 text-center tab-order ">
    <button type="button" class="btn-point-status btn btn-block mt-0 rounded-pill bg-dark-gray-hover border-0 text-white d-inline-block active w-35" data-point_status="1">คะแนนทั้งหมด</button>
    <button type="button" class="btn-point-status btn btn-block mt-0 rounded-pill bg-dark-gray-hover border-0 text-white d-inline-block w-35" data-point_status="3">ใช้งานแล้ว/หมดอายุ</button>
  </div>
  <div class="content-loading"></div>
  <div id="box-history-score"></div>
</div>
@endif