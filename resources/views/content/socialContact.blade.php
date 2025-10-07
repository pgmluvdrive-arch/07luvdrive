@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | Social Contacts')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
<section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-4 mb-4 pt-3' }}">
    <div class="row {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'mt-5':'mt-4' }}">
        <div class="col-12">
            <h4 class="font-weight-500 mb-0">LuvDrive Car Rental Social Contacts</h4>
            <div class="break-footer-toppic py-2">
                <div class="break-footer-box"></div>
            </div>
        </div>
        <div class="col-12">Please select any of your favorite social contact details to add us.</div>
        <div class="col-12 mt-3">
            <div class="row">
                <div class="col-4 text-center">
                    <img src="{{ url('public/assets/images/wechat.png') }}" class="img-fluid w-50 border-orange p-2 rounded">
                    <h5 class="font-weight-500 mt-2">We Chat</h5>
                </div>
                <div class="col-4 text-center">
                    <img src="{{ url('public/assets/images/line.png') }}" class="img-fluid w-50 border-orange p-2 rounded">
                    <h5 class="font-weight-500 mt-2">Line</h5>
                </div>
                <div class="col-4 text-center">
                    <img src="{{ url('public/assets/images/whatsapp.png') }}" class="img-fluid w-50 border-orange p-2 rounded">
                    <h5 class="font-weight-500 mt-2">Whatsapp</h5>
                </div>
            </div>
        </div>
        <div class="col-12 mt-4">
            <h4 class="mb-0">LuvDrive Car Rental  Transfer Guide</h4>
            <div class="break-footer-toppic py-2">
                <div class="break-footer-box"></div>
            </div>
        </div>
        <div class="col-12 mt-3"><h5>Donmueang International Airport Guide</h5></div>
        <div class="col-12 mt-2">
            <div class="row">
                <div class="col-6 text-center">
                    <img src="{{ url('public/assets/images/location/don-mueang-airport/t1-international-terminal/pick-up-t1-international-terminal-1.jpg') }}" class="img-fluid w-75 rounded">
                    <h6 class="mt-2">Pick-up : T1 Terminal, 3rd Floor, Gate 4</h6>
                </div>
                <div class="col-6 text-center">
                    <img src="{{ url('public/assets/images/location/don-mueang-airport/t1-international-terminal/drop-off-t1-international-terminal-1.jpg') }}" class="img-fluid w-75 rounded">
                    <h6 class="mt-2">Drop-off : T1 Terminal, 2nd Floor, Gate 4</h6>
        </div>
        <div class="col-12 mt-3"><h5>Suvarnabhumi International Airport Guide</h5></div>
        <div class="col-12 mt-2">
            <div class="row">
                <div class="col-6 text-center">
                    <img src="{{ url('public/assets/images/location/suvarnabhumi-international-airport/pick-up-suvarnabhumi-international-airport-1.jpg') }}" class="img-fluid w-75 rounded">
                    <h6 class="mt-2">Pick-up : 4th floor, Gate 4</h6>
                </div>
                <div class="col-6 text-center">
                    <img src="{{ url('public/assets/images/location/suvarnabhumi-international-airport/pick-up-suvarnabhumi-international-airport-1.jpg') }}" class="img-fluid w-75 rounded">
                    <h6 class="mt-2">Drop-off : 4th floor, Gate 4</h6>
                </div>
            </div>
        </div>
        <div class="col-12 mt-3"><h5>Phuket International Airport : International Terminal Guide</h5></div>
        <div class="col-12 mt-2">
            <div class="row">
                <div class="col-6 text-center">
                    <img src="{{ url('public/assets/images/location/phuket/international/pickup_car_phuket_airport_ENG_0.jpg') }}" class="img-fluid w-75 rounded">
                    <h6 class="mt-2">Pick-up : International Terminal, 1st floor, Exit 2<br>(first go out through the 2nd door, then go left to the E pillar)</h6>
                </div>
                <div class="col-6 text-center">
                    <img src="{{ url('public/assets/images/location/phuket/international/drop_off_car_phuket_airport_2.jpg') }}" class="img-fluid w-75 rounded">
                    <h6 class="mt-2">Drop-off : International Terminal, 2nd floor, Gate 1</h6>
                </div>
            </div>
        </div>
        <div class="col-12 mt-3"><h5>Phuket International Airport : Domestic Terminal Guide</h5></div>
        <div class="col-12 mt-2">
            <div class="row">
                <div class="col-6 text-center">
                    <img src="{{ url('public/assets/images/location/phuket/dometic/pick_up_dometic_1.jpg') }}" class="img-fluid w-75 rounded">
                    <h6 class="mt-2">Pick-up : Domestic Terminal, 1st floor, Gate 1</h6>
                </div>
                <div class="col-6 text-center">
                    <img src="{{ url('public/assets/images/location/phuket/dometic/drop_off_dometic_1.jpg') }}" class="img-fluid w-75 rounded">
                    <h6 class="mt-2">Drop-off : Domestic Terminal, 2nd Floor, Gate 1</h6>
                </div>
            </div>
        </div>
    </div>
</section> 
@endsection