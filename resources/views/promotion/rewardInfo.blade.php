@extends('layouts.master')
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | โปรโมชั่น'.((isset($data['reward']->reward_title)&&$data['reward']->reward_title)?$data['reward']->reward_title:'') )
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
<div class="{{ (isset($data['reward']->reward_title)&&$data['reward']->reward_title)?'lucky-bg':'' }}">
    <section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-5' }}">
      	<div class="row justify-content-center flex-column mb-5 px-3">
            @if(isset($data['reward']->reward_title)&&$data['reward']->reward_title)
            <div class="col-12 d-flex justify-content-center">
                <input type="hidden" id="id_customer" value="{{ (session()->has('customer'))?session('customer')->id_customer:'' }}">
                <input type="hidden" id="is_exchange" value="{{ (isset($data['exchange_reward'])&&$data['exchange_reward'])?0:1 }}">            
                <div class="box-loading-random"></div>
                <div class="show-random-code" style="z-index: 5;"></div>                
            </div>
            <div class="col-12 d-flex justify-content-center mt-md-0 mt-4"><img src="{{ url('public/assets/images/random/11-11-spin-game/11-11-title.png') }}" class="w-35 w-sm-45"></div>
            <div class="col-12 d-flex justify-content-center mt-4 mb-md-4"><img src="{{ url('public/assets/images/random/11-11-spin-game/text-spin-game.png') }}" class="w-50 w-sm-100"></div>
            <div class="d-flex justify-content-center my-5 position-relative h-spin mx-auto">
                <img src="{{ url('public/assets/images/random/11-11-spin-game/spin-window.png') }}" class="h-spin position-absolute" alt="spin-window">
                <div class="spin-window overflow-hidden rounded-lg m-3 position-absolute position-first">
                    <div class="boxes"></div>
                </div>
                <div class="spin-window overflow-hidden rounded-lg m-3 position-absolute position-second">
                    <div class="boxes"></div>
                </div>
                <div class="spin-window overflow-hidden rounded-lg m-3 position-absolute position-third">
                    <div class="boxes"></div>
                </div>
            </div>
            <div class="col-12 text-center mt-md-4">
                <button type="button" class="btn rounded-pill bg-color-gd-hover shadow text-white fontsize18 fontsize-lg-20 font-weight-bold mr-4 px-4" id="spinner"><i class="fa-solid fa-play mr-2"></i>เล่น</button>
                <button type="button" class="btn rounded-pill bg-dark-gray-hover shadow text-white fontsize18 fontsize-lg-20 font-weight-bold px-4" id="reseter"><i class="fa-solid fa-rotate-right mr-2"></i>เริ่มใหม่</button>
            </div>
            <div class="col-12 mt-5">
                <div class="card">
                    <div class="card-body">
                        <h5 class="font-weight-500">วิธีร่วมกิจกรรมและเงื่อนไข</h5>
                        <ul>
                            <li>
                                ให้ผู้เล่น <span class="font-weight-500 text-orange">กดปุ่มเล่น</span> ภาพตรงกันตามเงื่อนไขรับรางวัลตามกติกา<br>
                                <img src="{{ url('public/assets/images/random/11-11-spin-game/icon-logo.png') }}" width="50px"> เรียงกัน 3 ภาพ รับรางวัลส่วนลด 1,000 บาท<br>
                                <img src="{{ url('public/assets/images/random/11-11-spin-game/icon-mascot.png') }}" width="20px"> เรียงกัน 3 ภาพ รับรางวัลส่วนลด 500 บาท<br>
                                ภาพอื่นๆ รับรางวัลส่วนลด 300 บาท
                            </li>
                            <li>โค้ดส่วนลดใช้สำหรับการจองตั้งแต่ 2 วันขึ้นไป และไม่เข้าร่วมการจองช่วงวันหยุดนักขัตฤกษ์และเทศกาล</li>
                            <li>สงวนสิทธิ์ 1 คน ต่อ 1 สิทธิ์ เท่านั้น</li>
                            <li>โค้ดส่วนลดไม่สามารถเปลี่ยนเป็นเงินสด หรือแลกเปลี่ยนเป็นของรางวัลอื่น ๆ ได้ รวมทั้งไม่สามารถขอคืนได้ไม่ว่ากรณีใดๆ ทั้งสิ้น และบริษัทฯ จะไม่รับผิดชอบใดๆ</li>
                        </ul>
                    </div>
                </div>
            </div>
            @else
            <div class="col-12 py-5 mt-3 border text-center">
                <h3>{{ __('main.text_no_promotion')}}</h3>
                <h3>{{ __('main.text_no_promotion_2')}}</h3>
                <img src="{{ url('public/assets/images/mascot-sad.png') }}" class="w-20">
            </div>
            @endif
        </div>
    </section>
</div>
@endsection
