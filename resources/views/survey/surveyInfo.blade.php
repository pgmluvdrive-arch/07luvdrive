@extends('layouts.masterNoHeader')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | จองรถยนต์')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
@php
    $scoreEmoji = [
        1 => '😞',
        2 => '😕',
        3 => '🙂',
        4 => '😊',
        5 => '😄'
    ];
    $scoreDescriptions = [
        1 => 'ควรปรับปรุง',
        2 => 'พอใช้',
        3 => 'ไม่ค่อยพอใจ',
        4 => 'พอใจ',
        5 => 'พอใจอย่างยิ่ง'
    ];
    $scoreDescriptionsEn = [
        1 => 'Needs Improvement',
        2 => 'Dissatisfied',
        3 => 'Acceptable',
        4 => 'Satisfied',
        5 => 'Absolutely Satisfied'
    ];
@endphp
<section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mb-4 pt-2' }}" data-link-status="{{ $data['linkStatus'] }}" data-already-submitted="{{ $data['alreadySubmitted'] ? 'true' : 'false' }}">
    <div class="mt-lg-5 mt-5">
        <div class="d-flex justify-content-center mb-3">
            <img src="{{ url('public/assets/images/logo-luvdrive-new.png') }}" alt="LuvDrive Logo" class="{{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'w-35':'w-75' }}">
        </div>
        <h2 class="text-orange text-center mb-0 {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'fontsize28' }}">แบบประเมินความพึงพอใจในการใช้บริการเลิฟไดร์ฟรถเช่า</h2>
        <div class="radio-options d-flex flex-column flex-md-row">
        @foreach (range(5, 1) as $score)
            <div class="radio-option border-0">
                <div class="desktop-text">{{ $scoreEmoji[$score] }}<br>{{ $scoreDescriptions[$score] }}<br>{{ $scoreDescriptionsEn[$score] }}</div>
                <div class="mobile-text">{{ $scoreEmoji[$score] }} {{ $scoreDescriptions[$score] }}({{ $scoreDescriptionsEn[$score] }})</div>
            </div>
        @endforeach
        </div>
        <form id="survey-form">
            <input type="hidden" name="id_booking" value="{{ (isset($data['request']['booking'])&&$data['request']['booking'])?$data['request']['booking']:'' }}">
            <script src="https://www.google.com/recaptcha/api.js?render=6LeIIL8rAAAAABIzjCofhI4X7R2iI816pECeNS1G"></script>
            <input type="hidden" name="recaptcha_token" id="recaptcha_token">
            <!-- Part 1: Chat Staff Service -->
            <h5 class="text-orange font-weight-500">ส่วนที่ 1: การให้บริการของเจ้าหน้าที่จองรถ</h5>
            <div class="question-group" data-group="chat">
                <label class="font-weight-500">ความรวดเร็วในการตอบกลับ</label>
                <div class="radio-options d-flex flex-column flex-md-row">
                    @foreach (range(5, 1) as $score)
                        <div class="radio-option">
                            <span class="desktop-text emoji-size40">{{ $scoreEmoji[$score] }}</span>
                            <input type="radio" name="chat_speed" value="{{ $score }}" id="chat_speed_{{ $score }}" {{ (isset($data['surveyAnswer']->chat_speed)&&($data['surveyAnswer']->chat_speed==$score))?'checked':'' }}>
                            <span class="mobile-text emoji-size30">{{ $scoreEmoji[$score] }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="error-message" id="chat_speed_error"></div>
            </div>

            <div class="question-group" data-group="chat">
                <label class="font-weight-500">ความสุภาพและเป็นมิตร</label>
                <div class="radio-options">
                    @foreach (range(5, 1) as $score)
                        <div class="radio-option">
                            <span class="desktop-text emoji-size40">{{ $scoreEmoji[$score] }}</span>
                            <input type="radio" name="chat_politeness" value="{{ $score }}" id="chat_politeness_{{ $score }}" {{ (isset($data['surveyAnswer']->chat_politeness)&&($data['surveyAnswer']->chat_politeness==$score))?'checked':'' }}>
                            <span class="mobile-text emoji-size30">{{ $scoreEmoji[$score] }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="error-message" id="chat_politeness_error"></div>
            </div>

            <div class="question-group" data-group="chat">
                <label class="font-weight-500">ความสามารถในการให้ข้อมูลที่ถูกต้องและครบถ้วน</label>
                <div class="radio-options">
                    @foreach (range(5, 1) as $score)
                        <div class="radio-option">
                            <span class="desktop-text emoji-size40">{{ $scoreEmoji[$score] }}</span>
                            <input type="radio" name="chat_info_accuracy" value="{{ $score }}" id="chat_info_accuracy_{{ $score }}" {{ (isset($data['surveyAnswer']->chat_info_accuracy)&&($data['surveyAnswer']->chat_info_accuracy==$score))?'checked':'' }}>
                            <span class="mobile-text emoji-size30">{{ $scoreEmoji[$score] }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="error-message" id="chat_info_accuracy_error"></div>
            </div>

            <div class="question-group" data-group="chat">
                <label class="font-weight-500">ความช่วยเหลือในการแก้ไขปัญหา</label>
                <div class="radio-options">
                    @foreach (range(5, 1) as $score)
                        <div class="radio-option">
                            <span class="desktop-text emoji-size40">{{ $scoreEmoji[$score] }}</span>
                            <input type="radio" name="chat_problem_solving" value="{{ $score }}" id="chat_problem_solving_{{ $score }}" {{ (isset($data['surveyAnswer']->chat_problem_solving)&&($data['surveyAnswer']->chat_problem_solving==$score))?'checked':'' }}>
                            <span class="mobile-text emoji-size30">{{ $scoreEmoji[$score] }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="error-message" id="chat_problem_solving_error"></div>
            </div>
            <div class="feedback-box">
                <label class="font-weight-500" for="chat_feedback">ข้อเสนอแนะเพิ่มเติม:</label>
                <textarea name="chat_feedback" id="chat_feedback">{{ (isset($data['surveyAnswer']->chat_feedback)&&$data['surveyAnswer']->chat_feedback)?json_decode($data['surveyAnswer']->chat_feedback):'' }}</textarea>
            </div>

            <!-- Part 2: Vehicle Delivery Staff Service -->
            <h5 class="text-orange font-weight-500 mt-3">ส่วนที่ 2: การให้บริการของพนักงานส่งรถ</h5>
            <div class="question-group" data-group="pickup">
                <label class="font-weight-500">ความตรงต่อเวลาในการส่งมอบรถ</label>
                <div class="radio-options">
                    @foreach (range(5, 1) as $score)
                        <div class="radio-option">
                            <span class="desktop-text emoji-size40">{{ $scoreEmoji[$score] }}</span>
                            <input type="radio" name="pickup_punctuality" value="{{ $score }}" id="pickup_punctuality_{{ $score }}" {{ (isset($data['surveyAnswer']->pickup_punctuality)&&($data['surveyAnswer']->pickup_punctuality==$score))?'checked':'' }}>
                            <span class="mobile-text emoji-size30">{{ $scoreEmoji[$score] }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="error-message" id="pickup_punctuality_error"></div>
            </div>

            <div class="question-group" data-group="pickup">
                <label class="font-weight-500">ความสุภาพและเป็นมิตร</label>
                <div class="radio-options">
                    @foreach (range(5, 1) as $score)
                        <div class="radio-option">
                            <span class="desktop-text emoji-size40">{{ $scoreEmoji[$score] }}</span>
                            <input type="radio" name="pickup_politeness" value="{{ $score }}" id="pickup_politeness_{{ $score }}" {{ (isset($data['surveyAnswer']->pickup_politeness)&&($data['surveyAnswer']->pickup_politeness==$score))?'checked':'' }}>
                            <span class="mobile-text emoji-size30">{{ $scoreEmoji[$score] }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="error-message" id="pickup_politeness_error"></div>
            </div>

            <div class="question-group" data-group="pickup">
                <label class="font-weight-500">การอธิบายข้อมูลและเอกสารได้อย่างชัดเจน</label>
                <div class="radio-options">
                    @foreach (range(5, 1) as $score)
                        <div class="radio-option">
                            <span class="desktop-text emoji-size40">{{ $scoreEmoji[$score] }}</span>
                            <input type="radio" name="pickup_explanation" value="{{ $score }}" id="pickup_explanation_{{ $score }}" {{ (isset($data['surveyAnswer']->pickup_explanation)&&($data['surveyAnswer']->pickup_explanation==$score))?'checked':'' }}>
                            <span class="mobile-text emoji-size30">{{ $scoreEmoji[$score] }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="error-message" id="pickup_explanation_error"></div>
            </div>

            <div class="question-group" data-group="pickup">
                <label class="font-weight-500">ความสะอาดและความเรียบร้อยของรถยนต์</label>
                <div class="radio-options">
                    @foreach (range(5, 1) as $score)
                        <div class="radio-option">
                            <span class="desktop-text emoji-size40">{{ $scoreEmoji[$score] }}</span>
                            <input type="radio" name="pickup_cleanliness" value="{{ $score }}" id="pickup_cleanliness_{{ $score }}" {{ (isset($data['surveyAnswer']->pickup_cleanliness)&&($data['surveyAnswer']->pickup_cleanliness==$score))?'checked':'' }}>
                            <span class="mobile-text emoji-size30">{{ $scoreEmoji[$score] }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="error-message" id="pickup_cleanliness_error"></div>
            </div>
            <div class="feedback-box">
                <label class="font-weight-500" for="pickup_feedback">ข้อเสนอแนะเพิ่มเติม:</label>
                <textarea name="pickup_feedback" id="pickup_feedback">{{ (isset($data['surveyAnswer']->pickup_feedback)&&$data['surveyAnswer']->pickup_feedback)?json_decode($data['surveyAnswer']->pickup_feedback):'' }}</textarea>
            </div>

            <!-- Part 3: Vehicle Return Staff Service -->
            <h5 class="text-orange font-weight-500 mt-3">ส่วนที่ 3: การให้บริการของพนักงานรับรถ</h5>
            <div class="question-group" data-group="dropoff">
                <label class="font-weight-500">ความตรงต่อเวลาในการนัดหมาย</label>
                <div class="radio-options">
                    @foreach (range(5, 1) as $score)
                        <div class="radio-option">
                            <span class="desktop-text emoji-size40">{{ $scoreEmoji[$score] }}</span>
                            <input type="radio" name="dropoff_punctuality" value="{{ $score }}" id="dropoff_punctuality_{{ $score }}" {{ (isset($data['surveyAnswer']->dropoff_punctuality)&&($data['surveyAnswer']->dropoff_punctuality==$score))?'checked':'' }}>
                            <span class="mobile-text emoji-size30">{{ $scoreEmoji[$score] }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="error-message" id="dropoff_punctuality_error"></div>
            </div>

            <div class="question-group" data-group="dropoff">
                <label class="font-weight-500">ความสุภาพและเป็นมิตร</label>
                <div class="radio-options">
                    @foreach (range(5, 1) as $score)
                        <div class="radio-option">
                            <span class="desktop-text emoji-size40">{{ $scoreEmoji[$score] }}</span>
                            <input type="radio" name="dropoff_politeness" value="{{ $score }}" id="dropoff_politeness_{{ $score }}" {{ (isset($data['surveyAnswer']->dropoff_politeness)&&($data['surveyAnswer']->dropoff_politeness==$score))?'checked':'' }}>
                            <span class="mobile-text emoji-size30">{{ $scoreEmoji[$score] }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="error-message" id="dropoff_politeness_error"></div>
            </div>

            <div class="question-group" data-group="dropoff">
                <label class="font-weight-500">ความรวดเร็วในการตรวจสอบและดำเนินการคืนรถ</label>
                <div class="radio-options">
                    @foreach (range(5, 1) as $score)
                        <div class="radio-option">
                            <span class="desktop-text emoji-size40">{{ $scoreEmoji[$score] }}</span>
                            <input type="radio" name="dropoff_speed" value="{{ $score }}" id="dropoff_speed_{{ $score }}" {{ (isset($data['surveyAnswer']->dropoff_speed)&&($data['surveyAnswer']->dropoff_speed==$score))?'checked':'' }}>
                            <span class="mobile-text emoji-size30">{{ $scoreEmoji[$score] }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="error-message" id="dropoff_speed_error"></div>
            </div>
            <div class="question-group" data-group="billing">
                <label class="font-weight-500">กรณีเรียกเก็บเงิน : ความชัดเจนของข้อมูลและความถูกต้องของยอดเงินที่เรียกเก็บ</label>
                <div class="radio-options">
                    @foreach (range(5, 1) as $score)
                        <div class="radio-option">
                            <span class="desktop-text emoji-size40">{{ $scoreEmoji[$score] }}</span>
                            <input type="radio" name="billing_clarity" value="{{ $score }}" id="billing_clarity_{{ $score }}" {{ (isset($data['surveyAnswer']->billing_clarity)&&($data['surveyAnswer']->billing_clarity==$score))?'checked':'' }}>
                            <span class="mobile-text emoji-size30">{{ $scoreEmoji[$score] }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="error-message" id="billing_clarity_error"></div>
            </div>
            <div class="feedback-box">
                <label class="font-weight-500" for="dropoff_feedback">ข้อเสนอแนะเพิ่มเติม:</label>
                <textarea name="dropoff_feedback" id="dropoff_feedback">{{ (isset($data['surveyAnswer']->dropoff_feedback)&&$data['surveyAnswer']->dropoff_feedback)?json_decode($data['surveyAnswer']->dropoff_feedback):'' }}</textarea>
            </div>
            
            <div class="feedback-box">
                <h5>ข้อเสนอแนะทั่วไป</h5>
                <label for="general_feedback">ท่านมีข้อเสนอแนะหรือความคิดเห็นอื่น ๆ เพื่อการปรับปรุงบริการโดยรวมหรือไม่?</label>
                <textarea name="general_feedback" id="general_feedback">{{ (isset($data['surveyAnswer']->general_feedback)&&$data['surveyAnswer']->general_feedback)?json_decode($data['surveyAnswer']->general_feedback):'' }}</textarea>
            </div>
            @if(isset($data['request']['view'])&&$data['request']['view'])
            @else
            <div class="d-flex justify-content-center text-center my-4">
                <button type="submit" class="btn rounded-pill bg-color-gd-hover box-shadow-main text-white fontsize18 fontsize-lg-20 font-weight-500 px-5">ส่งแบบประเมิน</button>
            </div>
            @endif
        </form>

        <div id="errorModal" class="modal">
            <div class="modal-content">
                <div class="col-12 text-center">
                    <h4 class="text-orange modal-title mb-3 font-weight-500"></h4>
                    <h5 class="modal-message font-weight-500"></h5>
                    <button id="modal-button" class="modal-button my-4 btn px-4 box-shadow-gray-hover rounded-pill bg-dark-gray-hover border-0 text-white">ปิด</button>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
