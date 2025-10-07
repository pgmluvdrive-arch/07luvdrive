@extends('layouts.master')
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | โปรโมชั่น'.$data['reward']->reward_title )
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
<div class="lucky-bg">
    <section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-5' }}">
      	<div class="row justify-content-around">
            <input type="hidden" id="id_customer" value="{{ (session()->has('customer'))?session('customer')->id_customer:'' }}">
            <input type="hidden" id="is_exchange" value="{{ (isset($data['exchange_reward'])&&$data['exchange_reward'])?0:1 }}">
            <div class="box-loading-random"></div>
            <div class="show-random-code" style="z-index: 5;"></div>
            <div class="col-12 mb-3 mb-sm-4 text-center ">
                <h1 class="text-white fontsize28 fontsize-lg-40 text-shadow-c90303 text-title-random mt-3 mb-0 {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'pt-4' }}"><span class="fontsize40 fontsize-lg-60"><i>"สุ่มการ์ด"</span>&nbsp;&nbsp;รับรางวัล</i></h1>
                <h1 class="text-white fontsize24 fontsize-lg-30 text-shadow-c90303 text-title-random"><i>ลุ้นส่วนลดสูงสุด <span class="fontsize40 fontsize-lg-60 text-border-red text-red">1,000</span>&nbsp;&nbsp;บาท</i></h1>
            </div>
            <div class="flip-card-main d-inline-block ml-lg-3 mt-4 mt-lg-0">
                <input type="hidden" id="card" value="1,2,3,4,5,6">
                @for($i=1; $i<=6; $i++)
                <div class="flip-card card_{{ $i }}">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <img src="{{ url('public/assets/images/random/card11_11/cover.png') }}" class="w-100">
                        </div>
                        <div class="flip-card-back"></div>
                    </div>
                </div>
                @endfor
            </div>
            <div class="col-12 mt-3 mb-5 text-center ">
                <button type="button" class="btn-flipcard btn px-5 rounded-pill bg-dark-gray-hover box-shadow-gray text-white fontsize18 fontsize-lg-24 font-weight-bold">สลับการ์ด</button>
            </div>
        </div>
        <div class="col-12 text-white fontsize14 pb-3">
            <h5>เงื่อนไขการใช้โค้ดส่วนลด</h5>
            <ul>
                <li>โค้ดส่วนลดใช้สำหรับการจองตั้งแต่ 2 วันขึ้นไป และไม่เข้าร่วมการจองช่วงวันหยุดนักขัตฤกษ์และเทศกาล</li>
                <li>สงวนสิทธิ์ 1 คน ต่อ 1 สิทธิ์ เท่านั้น</li>
                <li>โค้ดส่วนลดไม่สามารถเปลี่ยนเป็นเงินสด หรือแลกเปลี่ยนเป็นของรางวัลอื่น ๆ ได้ รวมทั้งไม่สามารถขอคืนได้ไม่ว่ากรณีใดๆ ทั้งสิ้น และบริษัทฯ จะไม่รับผิดชอบใดๆ</li>
            </ul>
        </div>
    </section>
</div>
@endsection
