<div class="row justify-content-around pt-5">
    @if(isset($data['promotion'])&&$data['promotion'])
        @if($data['promotion']->is_exchange==1)
        <!--<input type="hidden" id="arr_card" value="{{ (isset($data['suffle_reward'])&&$data['suffle_reward'])?implode(',',$data['suffle_reward']):'' }}">-->
        @php
        if($data['promotion']->id_reward==44)
            $image_code = 'card-B300.png';
        else
        if($data['promotion']->id_reward==45)
            $image_code = 'card-B500.png';
        else
        if($data['promotion']->id_reward==46)
            $image_code = 'card-B1000.png';
        else
        if($data['promotion']->id_reward==47)
            $image_code = 'card-P1000.png';
        else
        if($data['promotion']->id_reward==48)
            $image_code = 'card-P2000.png';
        else
        if($data['promotion']->id_reward==49)
            $image_code = 'card-free300.png';
        @endphp
        <div class="col-lg-4 col-md-6 col-10 pt-5">
            <div class="flip-card pt-3 modal-card-selected text-center">
                <div class="btn-close-random">
                    <a href="javascript:void(0)" class="close_random fontsize20"><i class="fa-solid fa-circle-xmark fontsize22 text-white"></i></a>
                </div>
                <img src="{{ url('public/assets/images/random/7-7-luvdrive-spin/'.$image_code) }}" class="w-75">
                <?php /*<<div class="flip-card-inner show-card">
                    <div class="flip-card-front">
                        <img src="{{ url('public/assets/images/random/card11_11/cover.png') }}" class="w-100">
                    </div>
                    <div class="flip-card-back">
                        <img src="{{ url('public/assets/images/random/card11_11/'.$data['promotion']->data_code->reward_amount.'.png') }}" class="w-100 card-selected">
                        <div class="text-white">ตรวจสอบโค้ดส่วนลดของท่านได้ที่<br><span class="fontsize20">"โค้ดส่วนลดของฉัน"</span></div>
                    </div>
                </div>*/?>
            </div>
        </div>
        @else
        <div class="col-lg-4 col-10 pt-5 modal-card-selected">
            <div class="btn-close-random">
                <a href="javascript:void(0)" class="close_random fontsize20"><i class="fa-solid fa-circle-xmark fontsize22 text-white" style="opacity: 0.8;"></i></a>
            </div>
            <div class="box-message-random text-center">
                <h1 class="font-weight-500 pt-lg-5 pt-4 text-orange fontsize30 fontsize-lg-36">ขออภัย</h1>
                <h1 class="mt-3 font-weight-normal text-dark fontsize26 fontsize-lg-32">ท่านได้รับ โค้ดส่วนลดแล้วค่ะ</h1>
                <img src="{{ url('public/assets/images/mascot-sad.png') }}" style="width:30%;">
            </div>
        </div>
        @endif
    @endif
</div>
