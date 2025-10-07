@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | แจ้งปัญหาเกี่ยวกับการใช้งานรถยนต์')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
<section class="container aos-init aos-animate" data-aos="fade-up">
    <form id="frm-customer-service" action="{{ url('send-car-problem/'.app()->getLocale()) }}" method="post" enctype="multipart/form-data">      
        {{ csrf_field() }}
        <div class="row">
            <div class="col-12 pt-5 pb-4">
                <h3 class="break-border-bottom">แจ้งปัญหาเกี่ยวกับการใช้งานรถยนต์</h3>
                <div class="box-alert-message"></div>
            </div>
            <div class="col-12"><div class="box-loading"></div></div>
            <div class="col-md-6 col-12 form-group">
                <label class="request font-weight-500">ชื่อผู้ใช้รถ</label>
                <input type="text" id="customer_name" name="customer_name" class="form-control input-border border-top-0 border-left-0 border-right-0 rounded-0" required>
                <div class="invalid-feedback">กรุณาระบุชื่อผู้ใช้รถ</div>
            </div>
            <div class="col-md-6 col-12 form-group">
                <label class="request font-weight-500">เบอร์ติดต่อ</label>
                <input type="text" id="customer_phone" name="customer_phone" class="form-control input-border border-top-0 border-left-0 border-right-0 rounded-0" required>
                <div class="invalid-feedback">กรุณาระบุเบอร์ติดต่อ</div>
            </div>
            <div class="col-md-6 col-12 form-group">
                <label class="request font-weight-500">ยี่ห้อรถยนต์</label>
                <select id="id_brand" name="car_brand" class="form-control input-border" required>
                    <option value="">เลือกยี่ห้อรถยนต์</option>
                    @if(isset($data['car_brand'])&&$data['car_brand'])
                        @foreach($data['car_brand'] as $item)
                        <option value="{{ $item->id }}" {{ (isset($data['booking'])&&$data['booking']&&($data['booking']->id_brand==$item->id))?'selected':'' }}>{{ $item->car_title }}</option>
                        @endforeach
                    @endif
                </select>
                <div class="invalid-feedback">กรุณาระบุยี่ห้อรถยนต์</div>
            </div>
            <div class="col-md-6 col-12 form-group">
                <label class="request font-weight-500">รุ่นรถยนต์</label>
                <select id="id_car_model" name="car_model" class="form-control input-border" required>
                    <option value="">เลือกรุ่นรถยนต์</option>
                    @if(isset($data['car_model'])&&$data['car_model'])
                        @foreach($data['car_model'] as $item)
                        <option value="{{ $item['id_car_model'] }}" data-chained="{{ $item['id_brand'] }}" {{ (isset($data['booking'])&&$data['booking']&&($data['booking']->id_car_model==$item['id_car_model']))?'selected':'' }}>{{ $item['car_model_title'] }}</option>
                        @endforeach
                    @endif
                    <option value="-1">อื่นๆ</option>
                </select>
                <div class="invalid-feedback">กรุณาระบุรุ่นรถยนต์</div>
            </div>
            <div class="form-group col-md-6">
                <label class="request font-weight-500">ทะเบียนรถยนต์</label>
                <input type="text" name="car_license" class="form-control input-border border-top-0 border-left-0 border-right-0 rounded-0" required>
                <div class="invalid-feedback">กรุณาระบุทะเบียนรถยนต์</div>
            </div>
            <div class="w-100"></div>
            <div class="col-md-6 col-12 form-group">
                <label class="request font-weight-500">ปัญหาที่พบ</label>
                <select name="problem_info" class="form-control input-border" required>
                    <option value="">เลือกปัญหาที่พบ</option>
                    @if(isset($data['problem_info'])&&$data['problem_info'])
                        @foreach($data['problem_info'] as $item)
                            <option value="{{ $item->id_problem_info }}">{{ $item->problem_title }}</option>
                        @endforeach
                    @endif
                    <option value="-1">อื่นๆ</option>
                </select>
                <div class="invalid-feedback">กรุณาระบุปัญหาที่พบ</div>
            </div>
            <div class="col-md-6 col-12 form-group">
                <label class="request font-weight-500">รูปภาพปัญหา</label>
                <div class="col-12 input-border p-1 border-top-0 border-left-0 border-right-0 rounded-0">
                    <input type="file" name="upload_image[]" class="choose_file" data-upload_type="slip" accept="image/*" multiple>
                    <div class="choosen_slip"><i class="fas fa-upload" aria-hidden="true"></i> เลือกไฟล์</div>
                </div>
            </div>
            <div class="col-12 form-group">
                <label class="request font-weight-500">ระบุปัญหา</label>
                <textarea id="contact_remark" name="contact_remark" class="form-control rounded input-border" placeholder="ระบุปัญหา" rows="5" required></textarea>
                <div class="invalid-feedback">กรุณาระบุปัญหา</div>
            </div>
            <div class="col-12 py-4 text-center">
                <script src="https://www.google.com/recaptcha/api.js?render=6LcLisspAAAAAAN39M8cQ1gkWd-m6qyWIWIu61JZ"></script>
                <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response" value="">
                <button type="submit" id="btn-send-message" class="btn border-0 rounded-pill bg-color-gd-hover px-5 text-white font-weight-500"><i class="fa-solid fa-paper-plane mr-1"></i>ส่งข้อมูล</button>
            </div>
        </div>
    </form>
</section>
@endsection