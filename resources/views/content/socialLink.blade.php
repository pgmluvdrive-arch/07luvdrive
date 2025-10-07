@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | Social Contacts')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
<section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-4 mb-5 pt-3' }}">
    <div class="row justify-content-center text-center mt-5">
        <div class="col-12 d-flex justify-content-center {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-3' }}">
            <div class="logo-round">
                <img src="{{ url('public/assets/images/web-logo-luvdrive.jpg') }}">
            </div>
        </div>
        <div class="col-12 mt-3">
            <h4 class="font-weight-500 mb-0">LuvDrive Car Rent</h4>
        </div> 
        <div class="col-xl-4 col-10 rounded-50 border d-inline justify-content-around align-items-center py-3 mt-4 shadow website-link btn padding-sm-11">
            <div class="row no-gutters align-items-center text-left">
                <div class="col-4 ml-3"><div class="bg-circle35 mr-3"><i class="fa-solid fa-globe"></i></div></div>
                <div class="col text-center fontsize-sm-18 font-weight-500">Website</div>
                <div class="col-3 text-right mr-4"><i class="fa-solid fa-ellipsis-vertical"></i></div>
            </div>
        </div>
        <div class="col-12"></div>
        <div class="col-xl-4 col-10 rounded-50 border d-inline justify-content-around align-items-center py-3 mt-4 line-link shadow btn padding-sm-11">
            <div class="row no-gutters align-items-center text-left">
                <div class="col-4 ml-3">
                    <img src="{{ url('public/assets/images/icon/line-footer.png') }}" style="width: 35px;"></div>
                <div class="col text-center fontsize-sm-18 font-weight-500">Line Offical</div>
                <div class="col-3 text-right mr-4"><i class="fa-solid fa-ellipsis-vertical"></i></div>
            </div>
        </div>
        <div class="col-12"></div>
        <div class="col-xl-4 col-10 rounded-50 border d-inline justify-content-around align-items-center py-3 mt-4 shadow facebook-link btn padding-sm-11">
            <div class="row no-gutters align-items-center text-left">
                <div class="col-4 ml-3"><div class="bg-circle35 mr-3"><i class="fa-brands fa-facebook-f"></i></div></div>
                <div class="col text-center fontsize-sm-18 font-weight-500">Facebook</div>
                <div class="col-3 text-right mr-4"><i class="fa-solid fa-ellipsis-vertical"></i></div>
            </div>
        </div>
        <div class="col-12"></div>
        <div class="col-xl-4 col-10 rounded-50 border d-inline justify-content-between align-items-center py-3 mt-4 shadow instagram-link btn padding-sm-11">
            <div class="row no-gutters align-items-center text-left">
                <div class="col-4 ml-3"><div class="bg-circle35 mr-3"><i class="fa-brands fa-instagram"></i></div></div>
                <div class="col text-center fontsize-sm-18 font-weight-500">Instagram</div>
                <div class="col-3 text-right mr-4"><i class="fa-solid fa-ellipsis-vertical"></i></div>
            </div>
        </div>
        <div class="col-12"></div>
        <div class="col-xl-4 col-10 rounded-50 border d-inline justify-content-between align-items-center py-3 mt-4 shadow tiktok-link btn padding-sm-11">
            <div class="row no-gutters align-items-center text-left">
                <div class="col-4 ml-3"><div class="bg-circle35 mr-3"><i class="fa-brands fa-tiktok"></i></div></div>
                <div class="col text-center fontsize-sm-18 font-weight-500">Tiktok</div>
                <div class="col-3 text-right mr-4"><i class="fa-solid fa-ellipsis-vertical"></i></div>
            </div>
        </div>
        <div class="col-12"></div>
        <div class="col-xl-4 col-10 rounded-50 border d-inline justify-content-between align-items-center py-3 mt-4 shadow youtube-link btn padding-sm-11">
            <div class="row no-gutters align-items-center text-left">
                <div class="col-4 ml-3"><div class="bg-circle35 mr-3"><i class="fa-brands fa-youtube"></i></div></div>
                <div class="col text-center fontsize-sm-18 font-weight-500">Youtube</div>
                <div class="col-3 text-right mr-4"><i class="fa-solid fa-ellipsis-vertical"></i></div>
            </div>
        </div>
    </div>
</section> 
@endsection