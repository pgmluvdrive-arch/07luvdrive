@extends('layouts.master')
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | โปรโมชั่น'.$data['reward']->reward_title )
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า,บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, หรู, กรุงเทพ, กทม, ขับเอง, พร้อมคนขับ, ดอนเมือง, รายเดือน, นนทบุรี, ราคาถูก, รายวัน, รายปี, สมุทรปราการ, สุวรรณภูมิ')@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')

@section('content')
<div class="lucky-bg">
    <section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-5' }}">
      	<div class="row justify-content-around">
            <input type="hidden" id="id_customer" value="{{ (session()->has('customer'))?session('customer')->id_customer:'' }}">
            <input type="hidden" id="is_exchange" value="{{ (isset($data['exchange_reward'])&&$data['exchange_reward'])?0:1 }}">            
            <div class="box-loading-random"></div>
            <div class="show-random-code" style="z-index: 5;"></div>
            <div class="col-12 mb-lg-5 text-center ">
                <h1 class="text-white fontsize40 fontsize-md-60 fontsize-lg-80 text-shadow-title text-title-random mt-lg-3 mt-md-5 mb-0 {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'pt-4' }}"><i>เปิดกล่องสุดว้าว</i></span></h1>
                <h1 class="text-white fontsize40 fontsize-md-45 fontsize-lg-60 mt-lg-2 mt-md-3 text-shadow-c90303 text-title-random"><i>ลุ้นรับส่วนลด</i></h1>
                <h1 class="text-white fontsize40 fontsize-md-45 fontsize-lg-30 text-shadow-c90303 text-title-random"><i><span class="fontsize40 fontsize-lg-60 text-white">สูงสุด <span class="text-shadow-title">1,000</span>&nbsp;&nbsp;บาท</i></span></h1>
            </div>            
            <div class="col-xl-4 col-lg-5 col-md-7 col-12 text-center">
                <div class="birthday-gift">
                    <div class="gift animation-shake-05">
                        <input id='click' type='checkbox'>
                        <label class='click' for='click'></label>
                    </div>
                </div>
            </div>
            <div class="w-100"></div>
            <div class="col-lg-4 col-12 mt-4 text-center">
                <button class="btn box-shadow-gray-hover rounded-pill fontsize24 px-5 bg-dark-gray-hover border-0 text-white btn-open-box">{{ (app()->getLocale()=='th')?'เปิดของขวัญ':'Open the box' }}</button>
            </div>            
        </div>
        <div class="col-12 col-md-8 col-lg-10 offset-lg-2 bg-ffffffa1 rounded-10 pt-3 text-dark fontsize14 px-4 mt-4 text-dark fontsize14">
            <h5 class="font-weight-500">เงื่อนไขการใช้โค้ดส่วนลด</h5>
            <ul class="pb-1">
                <li>โค้ดส่วนลดใช้สำหรับการจองตั้งแต่ 2 วันขึ้นไป และไม่เข้าร่วมการจองช่วงวันหยุดนักขัตฤกษ์และเทศกาล</li>
                <li>สงวนสิทธิ์ 1 คน ต่อ 1 สิทธิ์ เท่านั้น</li>
                <li>โค้ดส่วนลดไม่สามารถเปลี่ยนเป็นเงินสด หรือแลกเปลี่ยนเป็นของรางวัลอื่น ๆ ได้ รวมทั้งไม่สามารถขอคืนได้ไม่ว่ากรณีใดๆ ทั้งสิ้น และบริษัทฯ จะไม่รับผิดชอบใดๆ</li>
            </ul>
        </div>
    </section>
</div>
@endsection
