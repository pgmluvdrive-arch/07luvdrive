@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | จองรถยนต์')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')
@section('content')
@if((new \Jenssegers\Agent\Agent())->isDesktop())
<section class="container">
  <div class="row mt-5">
    <div class="col-12 p-0">
      <h2 class="font-weight-500 break-border-bottom">{{ $data['car']->car_model_type_th }}<span class="fontsize18 text-red ml-2">(ผู้โดยสาร {{ $data['car']->car_model_year_user-1 }} คน)</span></h2>
    </div>
  <div class="col-12  col-lg-6 car-bg-cart text-center">
    <img src="{{ url('public/'.$data['car']->car_model_year_image) }}" class="w-75" title="Toyota Corolla Altis 1.6G">
  </div>
  <div class="col-12  col-lg-6">
    <h4 class="mb-3">รายละเอียดรถยนต์</h4>
    @php
      $car_other_info = (isset($data['car']->car_other_info)&&$data['car']->car_other_info)?$data['car']->car_other_info:'';
      $car_feature = (isset($data['car']->car_model_year_feature)&&$data['car']->car_model_year_feature)?$data['car']->car_model_year_feature:'';
    @endphp
    <div class="row fontsize14">
      <div class="col-4 mb-3">
        <img src="{{ url('public/assets/images/icon/year.png') }}" class="img-size-30"><span class="ml-2">{{ $data['car']->car_generation }}</span>
      </div>
      <div class="col-4 mb-3">
        <img src="{{ url('public/assets/images/icon/car.png') }}" class="img-size-30"><span class="ml-2">{{ $data['car']->car_model_type_th }}</span>
      </div>
      <div class="col-4 mb-3">
        <img src="{{ url('public/assets/images/icon/gear.png') }}" class="img-size-30"><span class="ml-2">Automatic</span>
      </div>
      @if(isset($car_other_info)&&$car_other_info)
      <div class="col-4 mb-3">
        <img src="{{ url('public/assets/images/icon/bag.png') }}" class="img-size-30"><span class="ml-2">{{ $car_other_info->car_bag }} ใบ</span>
      </div>
      @endif
      @if(isset($car_other_info)&&$car_other_info)
      <div class="col-4 mb-3">
        <img src="{{url('public/assets/images/icon/user.png')}}" class="img-size-30"><span class="ml-2">{{$car_other_info->car_user}} คน</span>
      </div>
      @endif
    </div>
  </div>
  <div class="col-12 box-shadow-gray rounded py-3 text-center">
    <div class="row">
      <div class="col-3">
        <img src="https://luvdrive.com/public/assets/images/icon/icon-2.png" class="img-size-30 img-size-lg-45 mb-2">
        <h5 class="text-orange">ไม่มีบัตรเครดิตก็เช่าได้</h5>
      </div>
      <div class="col-3">
        <img src="https://luvdrive.com/public/assets/images/icon/icon-3.png" class="img-size-30 img-size-lg-45 mb-2">
        <h5 class="text-orange">พร้อมดูแลคุณทุกปัญหา</h5>
      </div>
      <div class="col-3">
        <img src="https://luvdrive.com/public/assets/images/icon/icon-5.png" class="img-size-30 img-size-lg-45 mb-2">
        <h5 class="text-orange">สะสมแต้มแลกส่วนลด</h5>
      </div>
      <div class="col-3">
        <img src="https://luvdrive.com/public/assets/images/icon/icon-6.png" class="img-size-30 img-size-lg-45 mb-2">
        <h5 class="text-orange">คืนรถปุ๊บ คืนเงินปั๊บ</h5>
      </div>
    </div>
  </div>

  <div class="col-12 mt-5 pt-4 px-0 border-top-orange">
    <div class="box-loading" style="top:25%"></div>
    <div class="show-box-popup"></div>
        <form id="frm-booking" novalidate="" action="https://luvdrive.com/thankyou/th/toyota/corolla-altis-1-6g/2022" method="post">
      <div class="row">
        <div class="col-lg-6 pr-2 d-none d-lg-block">
          <div class="col-12 bg-white rounded box-shadow-gray d-inline-block p-3">
  <div class="row">
    <h4 class="col-5 break-border-bottom">ข้อมูลผู้รับรถ</h4>
    <div class="col-7 text-right">
            <div class="pt-2 mr-2">เป็นสมาชิกอยู่แล้ว? <span><button type="button" class="btn-login btn text-white bg-color-gd-hover border-0 rounded-pill px-3" data-url="https://luvdrive.com/booking/th/toyota/corolla-altis-1-6g/2022" data-id_branch="1" data-id_car_model="27" data-id_car_model_year="32" data-car_generation="2022" data-id_model_type="6" data-id_brand="1" data-id_pickup_location="1" data-id_return_location="1" data-pickup_date="2025-03-04" data-return_date="2025-03-05" data-pickup_time="18:30" data-return_time="18:30" data-pickup_location_title="บิ๊กซีวงศ์สว่าง ฟรี" data-return_location_title="บิ๊กซีวงศ์สว่าง ฟรี">เข้าสู่ระบบ</button></span></div>
          </div>
    <div class="col-6 form-group">
      <label class="request m-0 font-weight-500">ชื่อ</label>
      <input type="text" id="customer_name" name="customer_name" class="form-control rounded-0 input-border-buttom" required="" placeholder="ชื่อ" value="">
      <div class="invalid-feedback">กรุณากรอกชื่อ</div>
    </div>
    <div class="col-6 form-group">
      <label class="request m-0 font-weight-500">นามสกุล</label>
      <input type="text" id="customer_lastname" name="customer_lastname" class="form-control rounded-0 input-border-buttom" required="" placeholder="นามสกุล" value="">
      <div class="invalid-feedback">กรุณากรอกนามสกุล</div>
    </div>
    <div class="col-6 form-group">
      <label class="request m-0 font-weight-500">อีเมล</label>
      <input type="email" id="customer_email" name="customer_email" class="form-control rounded-0 input-border-buttom" required="" placeholder="อีเมล" value="">
      <div class="invalid-feedback">กรุณากรอกอีเมล</div>
      <div class="fontsize12 text-danger found-email"></div>
    </div>
    <div class="col-6 form-group">
      <label class="request m-0 font-weight-500">เบอร์โทรศัพท์ <span class="font-weight-normal fontsize14">(08xxxxxxxx)</span></label>
      <input type="text" id="customer_mobile" name="customer_mobile" class="form-control rounded-0 input-border-buttom" required="" placeholder="เบอร์โทรศัพท์ 08xxxxxxxx" pattern="[0-9]*" value="">
      <div class="invalid-feedback">กรุณากรอกเบอร์โทรศัพท์</div>
    </div>
    <div class="col-12 form-group">
      <label>หมายเหตุเพิ่มเติม</label>
      <textarea name="customer_remark" rows="3" class=" form-control rounded border-dark" cols="40"></textarea>
    </div>
    <div class="col-12 form-group">
      <input type="checkbox" data-toggle="collapse" data-target="#collaptaxinvoice" aria-expanded="false" aria-controls="collaptaxinvoice" name="get_tax" value="1"><span class="ml-2">ต้องการใบกำกับภาษี</span>
    </div>

    <div class="col-12 collapse row" id="collaptaxinvoice">
            <div class="col-12 form-group row m-0 px-0 legalentity">
        <div class="col-12 form-group">
          <label class="request">เลขประจำตัวผู้เสียภาษี</label>
          <input type="text" name="tax_id_card" class="form-control rounded-0 input-border-buttom" placeholder="เลขประจำตัวผู้เสียภาษี" value="">
        </div>
        <div class="col-6 ">
          <label class="request">ชื่อบริษัท</label>
          <input type="text" name="tax_company_name" class="form-control rounded-0 input-border-buttom" placeholder="ชื่อบริษัท" value="">
        </div>
        <div class="col-6 ">
          <label class="request">สำนักงานใหญ่/รหัสสาขา</label>
          <input type="text" name="tax_company_branch" class="form-control rounded-0 input-border-buttom" placeholder="สำนักงานใหญ่/รหัสสาขา" value="">
        </div>
      </div>
      <div class="col-3 form-group">
        <label class="request">เลขที่</label>
        <input type="text" name="address_no" class="form-control rounded-0 input-border-buttom" placeholder="เลขที่" value="">
      </div>
      <div class="col-3 form-group">
        <label>หมู่ที่</label>
        <input type="text" name="address_moo" class="form-control rounded-0 input-border-buttom" placeholder="หมู่ที่" value="">
      </div>
      <div class="col-6 form-group">
        <label>หมู่บ้าน/อาคาร</label>
        <input type="text" name="address_place" class="form-control rounded-0 input-border-buttom" placeholder="หมู่บ้าน/อาคาร" value="">
      </div>
      <div class="col-6 form-group">
        <label>ซอย</label>
        <input type="text" name="address_soi" class="form-control rounded-0  input-border-buttom" placeholder="ซอย" value="">
      </div>
      <div class="col-6 form-group">
        <label>ถนน</label>
        <input type="text" name="address_road" class="form-control rounded-0  input-border-buttom" placeholder="ถนน" value="">
      </div>
      <div class="col-6 form-group">
        <label class="request">จังหวัด</label>
        <select id="tax_province" name="province" class="form-control rounded-0 input-border-buttom" data-id_province="">
          <option value="">-จังหวัด-</option>
        <option value="64" geo="6">กระบี่   </option><option value="1" geo="2">กรุงเทพมหานคร   </option><option value="56" geo="4">กาญจนบุรี   </option><option value="34" geo="3">กาฬสินธุ์   </option><option value="49" geo="2">กำแพงเพชร   </option><option value="28" geo="3">ขอนแก่น   </option><option value="13" geo="5">จันทบุรี   </option><option value="15" geo="5">ฉะเชิงเทรา   </option><option value="11" geo="5">ชลบุรี   </option><option value="9" geo="2">ชัยนาท   </option><option value="25" geo="3">ชัยภูมิ   </option><option value="69" geo="6">ชุมพร   </option><option value="72" geo="6">ตรัง   </option><option value="14" geo="5">ตราด   </option><option value="50" geo="4">ตาก   </option><option value="17" geo="2">นครนายก   </option><option value="58" geo="2">นครปฐม   </option><option value="36" geo="3">นครพนม   </option><option value="19" geo="3">นครราชสีมา   </option><option value="63" geo="6">นครศรีธรรมราช   </option><option value="47" geo="2">นครสวรรค์   </option><option value="3" geo="2">นนทบุรี   </option><option value="76" geo="6">นราธิวาส   </option><option value="43" geo="1">น่าน   </option><option value="77" geo="3">บึงกาฬ</option><option value="20" geo="3">บุรีรัมย์   </option><option value="4" geo="2">ปทุมธานี   </option><option value="62" geo="4">ประจวบคีรีขันธ์   </option><option value="16" geo="5">ปราจีนบุรี   </option><option value="74" geo="6">ปัตตานี   </option><option value="5" geo="2">พระนครศรีอยุธยา   </option><option value="44" geo="1">พะเยา   </option><option value="65" geo="6">พังงา   </option><option value="73" geo="6">พัทลุง   </option><option value="53" geo="2">พิจิตร   </option><option value="52" geo="2">พิษณุโลก   </option><option value="66" geo="6">ภูเก็ต   </option><option value="32" geo="3">มหาสารคาม   </option><option value="37" geo="3">มุกดาหาร   </option><option value="75" geo="6">ยะลา   </option><option value="24" geo="3">ยโสธร   </option><option value="68" geo="6">ระนอง   </option><option value="12" geo="5">ระยอง   </option><option value="55" geo="4">ราชบุรี   </option><option value="33" geo="3">ร้อยเอ็ด   </option><option value="7" geo="2">ลพบุรี   </option><option value="40" geo="1">ลำปาง   </option><option value="39" geo="1">ลำพูน   </option><option value="22" geo="3">ศรีสะเกษ   </option><option value="35" geo="3">สกลนคร   </option><option value="70" geo="6">สงขลา   </option><option value="71" geo="6">สตูล   </option><option value="2" geo="2">สมุทรปราการ   </option><option value="60" geo="2">สมุทรสงคราม   </option><option value="59" geo="2">สมุทรสาคร   </option><option value="10" geo="2">สระบุรี</option><option value="18" geo="5">สระแก้ว   </option><option value="8" geo="2">สิงห์บุรี   </option><option value="57" geo="2">สุพรรณบุรี   </option><option value="67" geo="6">สุราษฎร์ธานี   </option><option value="21" geo="3">สุรินทร์   </option><option value="51" geo="2">สุโขทัย   </option><option value="31" geo="3">หนองคาย   </option><option value="27" geo="3">หนองบัวลำภู   </option><option value="26" geo="3">อำนาจเจริญ   </option><option value="29" geo="3">อุดรธานี   </option><option value="41" geo="1">อุตรดิตถ์   </option><option value="48" geo="2">อุทัยธานี   </option><option value="23" geo="3">อุบลราชธานี   </option><option value="6" geo="2">อ่างทอง   </option><option value="45" geo="1">เชียงราย   </option><option value="38" geo="1">เชียงใหม่   </option><option value="61" geo="4">เพชรบุรี   </option><option value="54" geo="2">เพชรบูรณ์   </option><option value="30" geo="3">เลย   </option><option value="42" geo="1">แพร่   </option><option value="46" geo="1">แม่ฮ่องสอน   </option></select>
      </div>
      <div class="col-6 form-group">
        <label class="request">อำเภอ/เขต</label>
        <select id="tax_amphur" name="amphur" class="form-control rounded-0 input-border-buttom" data-id_amphur=""></select>
      </div>
      <div class="col-6 form-group">
        <label class="request">ตำบล/แขวง</label>
        <select id="tax_district" name="district" class="form-control rounded-0 input-border-buttom" data-id_district=""></select>
      </div>
      <div class="col-6 form-group">
        <label class="request">รหัสไปรษณีย์</label>
        <input type="text" id="tax_postcode" name="postcode" class="form-control rounded-0 input-border-buttom" placeholder="รหัสไปรษณีย์" value="">
      </div>
    </div>
  </div>
</div>
  <div class="col-12 mt-4 px-0">
    <h4 class="col-12 break-border-bottom m-0 px-0">รายละเอียดและเงื่อนไข</h4>
    <div class="col-12">สิ่งที่รวมอยู่ในแพ็กเกจ</div>
    <ol class="px-4">
      <li class="pb-2">ค่าน้ำมัน/เชื้อเพลิง</li>
      <li class="pb-2">ค่าทางด่วน</li>
      <li class="pb-2">อาหารของพนักงานขับรถ</a> </li>
      <li class="pb-2">ที่นั่งนิรภัยสำหรับเด็ก</li>
      <li>บริการรับและส่งกลับที่โรงแรม</li>
    </ol>
    <div class="col-12">สิ่งที่ไม่รวมอยู่ในแพ็กเกจ</div>
    <ol class="px-4">
      <li class="pb-2">ไกด์ทัวร์</li>
      <li class="pb-2">ค่าเข้าแหล่งท่องเที่ยว</li>
      <li class="pb-2">ค่าจอดรถ</a> </li>
      <li class="pb-2">ค่าใช้จ่ายส่วนตัวอื่น ๆ</li>
      <li class="pb-2">ทิปและสินน้ำใจ</li>
      <li class="pb-2">ที่นั่งสำหรับผู้พิการ</li>
      <li class="pb-2">ที่นั่งเด็กเพิ่มเติม</li>
    </ol>
  </div>
  <div class="col-12 mt-4 px-0">
    <h4 class="col-12 break-border-bottom m-0 px-0">กำหนดการเดินทาง</h4>
    <ol class="px-4">
      <li>ปรับแต่งแผนการเดินทางของคุณได้ภายใน 8 ชั่วโมง และภายใน จังหวัดกรุงเทพมหานคร</li>
      <li>โปรดทราบว่าจะมีการคิดค่าบริการเพิ่มเติมหากแผนการเดินทางที่คุณต้องการตั้งอยู่นอกพื้นที่ให้บริการ</li>
      <li>เวลาให้บริการ: 06:00 - 22:00 น</a> </li>
      <li>นอกเวลาให้บริการ (ระหว่าง 22:01-05:59 น.) คิดค่าบริการเพิ่ม</li>
    </ol>
  </div>
  <div class="col-12 mt-4 px-0">
    <h4>ตารางค่าบริการเพิ่มเติม</h4>
    <ul>
      <li>โปรดชำระค่าบริการเพิ่มเติมทั้งหมดให้แก่พนักงานขับรถโดยตรง</li>
      <li>เวลาใช้บริการเพิ่มเติม: 400 บาทต่อชั่วโมง</li>
      <li>นอกพื้นที่ให้บริการ:</li>
      <li>700 บาทสำหรับสมุทรสาคร</li>
      <li>800 บาทสำหรับตลาดรถไฟแม่กลอง/ตลาดน้ำอัมพวา/ตลาดน้ำดำเนินสะดวก/เมืองโบราณสมุทรปราการ</li>
      <li>1,000 บาทสำหรับนนทบุรี/ปทุมธานี/อยุธยา/นครปฐม/พัทยา/ชลบุรี/ฉะเชิงเทรา</li>
      <li>1500 บาทสำหรับกาญจนบุรี</li>
      <li>นอกเวลาให้บริการ: 400 บาทต่อชั่วโมง</li>
      <li>ที่นั่งเด็กเสริม: 200 บาท</li>
      <li><strong>โปรดทราบว่าที่นั่งเด็กมีให้บริการสำหรับเด็กอายุ 1-4 ปี หรือมีน้ำหนักระหว่าง 9-18 กก. กรุณาตรวจสอบให้แน่ใจว่าบุตรหลานของคุณมีคุณสมบัติตรงตามข้อกำหนดเหล่านี้เมื่อขอที่นั่ง</strong></li>
    </ul>
  </div>
</div>
<div class="col-12 col-lg-6 pl-lg-2">
          <input type="hidden" name="_token" value="vsftYWTiG9M5Rwm0xAaj59DYXexdy6l3rbZDHjUn">
<input type="hidden" id="is_booking" value="1">
<input type="hidden" name="is_member" value="0">
<input type="hidden" id="message" value="">
<input type="hidden" id="id_brand" name="id_brand" value="1">
<input type="hidden" id="id_branch" name="id_branch" value="1">
<input type="hidden" id="id_car_model" name="id_car_model" value="27">
<input type="hidden" id="id_car_model_year" name="id_car_model_year" value="32">
<input type="hidden" name="id_car_sub_model" value="">
<input type="hidden" id="car_generation" name="car_generation" value="2022">
<input type="hidden" id="id_car_model_type" name="id_car_model_type" value="6">
<input type="hidden" name="car_image" value="https://luvdrive.com/public/assets/images/toyota/altis-1.6g/img_toyota_altis-1.6g_2022_0.png">
<input type="hidden" name="id_car" value="167">
<input type="hidden" name="pickup_date" class="pickup_date" value="2025-03-04">
<input type="hidden" name="pickup_time" class="pickup_time" value="18:30">
<input type="hidden" name="return_date" class="return_date" value="2025-03-05">
<input type="hidden" name="return_time" class="return_time" value="18:30">
<input type="hidden" name="pickup_location" class="pickup_location_booking" value="1">
<input type="hidden" name="return_location" class="return_location_booking" value="1">
<input type="hidden" id="total_all_day" name="total_all_day" value="1">
<input type="hidden" id="total_week" name="total_week" value="0">
<input type="hidden" id="total_month" name="total_month" value="0">
<input type="hidden" name="total_day" class="total_day" value="1">
<input type="hidden" id="pickup_carfee" name="pickup_carfee" value="0">
<input type="hidden" id="return_carfee" name="return_carfee" value="0">
<input type="hidden" id="pickup_ot_price" name="pickup_ot_price" value="0">
<input type="hidden" id="return_ot_price" name="return_ot_price" value="0">
<input type="hidden" id="price" name="total_car_price" value="1690">  
<input type="hidden" name="total_weekly_price" value="0">
<input type="hidden" name="total_monthly_price" value="0">
<input type="hidden" id="grace_period_hours" name="grace_period_hours" value="0">
<input type="hidden" id="grace_period_minutes" name="grace_period_minutes" value="0">
<input type="hidden" id="grace_period_price" name="grace_period_price" value="0">
<input type="hidden" id="baby_seat_no" name="baby_seat_no">
<input type="hidden" id="baby_seat_price" name="baby_seat_price">
<input type="hidden" id="baby_seat_day" name="baby_seat_day">
<input type="hidden" id="insurance_tpye" name="insurance_tpye">
<input type="hidden" id="insurance_price" name="insurance_price">
<input type="hidden" id="insurance_day" name="insurance_day">
<input type="hidden" id="is_use_code" name="is_use_code" value="0">
<input type="hidden" id="id_promotion" name="id_promotion">
<input type="hidden" id="id_customer_exchange" name="id_customer_exchange">
<input type="hidden" id="promotion_price" name="promotion_price">
<input type="hidden" id="promotion_type" name="promotion_type">
<input type="hidden" id="vat" name="vat" value="118.3">
<input type="hidden" id="damage_insurance_price" name="damage_insurance_price" value="5000">
<input type="hidden" id="total_price" name="total_price" value="6808.3">
<input type="hidden" name="page" value="step1">
<div class="rounded box-shadow-gray d-inline-block p-3">
  <div class="row">
    <h4 class="col-12 break-border-bottom">ระบุข้อมูลที่คุณต้องการ</h4>
    <div class="col-12">*กรณี 1 เที่ยว</div>
    <div class="col-6 font-weight-500">วันที่นัดรับ</div>
    <div class="col-6 font-weight-500">เวลานัดรับ</div>
    <div class="col-6">3 มี.ค. 2568</div>
    <div class="col-6">08:00 น.</div>
    <div class="col-12 font-weight-500">สถานที่นัดรับ</div>
    <div class="col-6">กรุงเทพฯ</div>
    <div class="col-6">สนามบิน</div>
    <div class="w-100 my-2 mx-3 border-top-dot"></div>
    <div class="col-12">*กรณีทั้งวันหรือมากกว่า 1 วัน</div>
    <div class="col-6 font-weight-500">วันที่ส่งกลับ</div>
    <div class="col-6 font-weight-500">เวลาที่ส่งกลับ</div>
    <div class="col-6">3 มี.ค. 2568</div>
    <div class="col-6">20:00 น.</div>
    <div class="col-12 font-weight-500">สถานที่ส่งกลับ</div>
    <div class="col-6">กรุงเทพฯ</div>
    <div class="col-6">สนามบิน</div>
    <div class="w-100 my-2 mx-3 border-top-dot"></div>
    <div class="col-12 font-weight-500">จำนวนรถยนต์(คัน)</div>
    <div class="col-8">
      <div id="text-promotion"><input type="text" id="promotion_code" class="form-control" value="1"></div>
    </div>
    <div class="col-4 text-right">฿ 0.00</div>
    <div class="w-100 my-2 mx-3 border-top-dot"></div>
    <div class="col-8">Vat 7%</div>
    <div class="col-4 text-right text-vat">฿ 118.30</div>
    <div class="w-100 my-2 mx-3 border-top-dot"></div>
    <div class="col-8"><h4 class="text-orange">รวมทั้งหมด <span class="text-dark fontsize12">(ราคาสุทธิไม่มีบวกเพิ่ม)</span></h4></div>
    <div class="col-4 text-right"><h4 class="text-orange text-total-price">฿ 6,808.30</h4></div>
    <div class="col-md-12 fontsize14">
      <div class="form-group form-check">
        <a href="javascript:void(0)" id="accept_privacy_policy">
          <input type="checkbox" class="accept form-check-input" value="1" required="">ข้าพเจ้าอ่านและได้ยอมรับ <span class="text-orange">ข้อกำหนดและนโยบาย <i class="fa fa-external-link" aria-hidden="true"></i></span> ในการจองนี้
          <div class="invalid-feedback">กรุณายอมรับข้อกำหนดและนโยบาย</div>
        </a>
      </div>
    </div>
      <button type="submit" id="btn-booking" class="btn box-shadow-gray-hover rounded-pill fontsize20 px-5 bg-dark-gray-hover border-0 text-white btn-block">ยืนยันการจอง</button>
    </div>
      </div>
</div>
        </div>
      </div>
    </form>
  </div>
  </div>
    </section>
    @endif
@endsection