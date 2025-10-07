@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | ร่วมงานกับเรา')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
<section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-5 mb-4 pt-3' }}">
    <h3 class="mb-2 mt-4">{{ __('about.title_work_with_us') }}</h3>
    <div class="row mt-4">
        <div class="col-md-6 col-12 mb-6">            
            <div class="col-12 px-0 box-shadow-gray rounded mb-4">
                <img src="{{ url('public/assets/images/join-us/admin-banner.jpg') }}" class="w-100 rounded-top" title="พนักงานAdmin สำรองจองรถเช่า">
                <div class="col-12 pb-3 pt-4 text-center">
                    <a href="javascript:void(0)" class="btn rounded px-4 bg-color-gd-hover rounded-pill border-0 text-white btn-join-us" data-careers_detail="admin-detail.jpg" data-careers_detail_mobile="admin-detail-mobile.jpg">รายละเอียด <i class="fa-solid fa-angles-right fontsize12"></i></a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-12 mb-3">
            <div class="col-12 px-0 box-shadow-gray rounded mb-4">
                <img src="{{ url('public/assets/images/join-us/driver-banner.jpg') }}" class="w-100 rounded-top" title="พนักงานAdmin สำรองจองรถเช่า">
                <div class="col-12 pb-3 pt-4 text-center">
                    <a href="javascript:void(0)" class="btn rounded px-4 bg-color-gd-hover rounded-pill border-0 text-white btn-join-us" data-careers_detail="driver-detail.jpg" data-careers_detail_mobile="driver-detail-mobile.jpg">รายละเอียด <i class="fa-solid fa-angles-right fontsize12"></i></a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-12 mb-3">
            <div class="col-12 px-0 box-shadow-gray rounded mb-4">
                <img src="{{ url('public/assets/images/join-us/web-developer-banner.jpg') }}" class="w-100 rounded-top" title="Web Developer">
                <div class="col-12 pb-3 pt-4 text-center">
                    <a href="javascript:void(0)" class="btn rounded px-4 bg-color-gd-hover rounded-pill border-0 text-white btn-join-us" data-careers_detail="web-developer-detail.jpg" data-careers_detail_mobile="web-developer-detail-mobile.jpg">รายละเอียด <i class="fa-solid fa-angles-right fontsize12"></i></a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-12 mb-3">
            <div class="col-12 px-0 box-shadow-gray rounded mb-4">
                <img src="{{ url('public/assets/images/join-us/frontend-developer-banner.jpg') }}" class="w-100 rounded-top" title="Web Developer">
                <div class="col-12 pb-3 pt-4 text-center">
                    <a href="javascript:void(0)" class="btn rounded px-4 bg-color-gd-hover rounded-pill border-0 text-white btn-join-us" data-careers_detail="frontend-developer-detail.jpg" data-careers_detail_mobile="frontend-developer-detail-mobile.jpg">รายละเอียด <i class="fa-solid fa-angles-right fontsize12"></i></a>
                </div>
            </div>
        </div>      
    </div>
</section>
@endsection