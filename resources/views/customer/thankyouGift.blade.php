@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | ขอบคุณสำหรับการแลกของรางวัล')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
<section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-5 mb-4 pt-3' }}">
    <div class="col-12 text-center {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'p-4 p-lg-5 px-3 mt-5 rounded box-shadow-gray':'pt-4' }}">
      	<h3>ขอบคุณสำหรับการแลก {{ $data['data_exchange']['reward']->reward_title }}</h3>
      	<div class="break-border-bottom-center"></div>
        <h5 class="mt-4 font-weight-normal">บริษัทจะจัดส่งสินค้าให้ท่านภายใน 3-7 วันทำการ</h5>
        <h5 class="font-weight-normal">ท่านสามารถตรวจสอบรายละเอียดการแลกสินค้าได้ที่อีเมลของท่าน</h5>
    	<h5 class="font-weight-normal">{{ __('customer.text_check_inbox') }}</h5>
        <h5 class="text-orange text-left mt-3">รายละเอียดการแลกสินค้า</h5>
        <div class="row text-left align-items-center pb-5">
            <div class="col-md-3 col-12"><img src="{{ url('public/'.$data['data_exchange']['reward']->reward_file) }}" class="w-100"></div>
            <div class="col">
                หมายเลขคำสั่งแลก : {{ $data['data_exchange']['booking_code'] }}<br>
                วันที่แลก : {{ $data['data_exchange']['add_datetime'] }}<br>
                จำนวน : 1 อัน<br>
                คะแนนที่ใช้แลก : {{ $data['data_exchange']['reward']->reward_minimum_point }} คะแนน
            </div>
        </div>
    </div>
</section>
@endsection