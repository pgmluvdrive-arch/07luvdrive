@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | เอกสารรถเช่า')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
@if((new \Jenssegers\Agent\Agent())->isDesktop())
    <section class="container">
        <div class="row mt-5">
          	<h3 class="col-12 font-weight-bold break-border-bottom">{{ __('rental_document.text_title_rental_doc') }}</h3>
          	<div class="col-12 col-lg-6 mb-4 mb-lg-0 aos-init aos-animate" data-aos="fade-up">
            	<div class="col-12 p-3 document-bg border rounded box-shadow-gray ">
              		<h5 class=" break-border-bottom">{{ __('rental_document.text_employee') }}</h5>
              		<ul class="pl-3" style="list-style: none;">
                        <li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_thai_national_identification_card_22') }}</li>
                        <li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_driver_license_proof') }}</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_employee2') }}</li>                                        
                    </ul>
            	</div>
          	</div>

          	<div class="col-12 col-lg-6 mb-4 mb-lg-0 aos-init aos-animate" data-aos="fade-up">
            	<div class="col-12 p-3 document-bg border rounded box-shadow-gray ">
              		<h5 class=" break-border-bottom ">{{ __('rental_document.text_government_employee') }}</h5>
              		<ul class="pl-3" style="list-style: none;">
                        <li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_thai_national_identification_card') }}</li>
                        <li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_driver_license') }}</li>
                        <li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_government_employee2') }}</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_pay_check') }}</li>
                    </ul>
            	</div>
          	</div>

          	<div class="col-12 col-lg-6 mb-4 mb-lg-0 aos-init" data-aos="fade-up">
            	<div class="col-12 p-3 mt-lg-5 document-bg border rounded box-shadow-gray ">
              		<h5 class=" break-border-bottom ">{{ __('rental_document.text_customer_repairing_vehicle') }}</h5>
              		<ul class="pl-3" style="list-style: none;">
                       	<li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_thai_national_identification_card') }}</li>
                       	<li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_driver_license') }}</li>
                       	<li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_customer_repairing_vehicle2') }}</li>
                       	<li><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_customer_repairing_vehicle3') }}</li>      
                    </ul>
            	</div>
          	</div>

          	<div class="col-12 col-lg-6 mb-4 mb-lg-0 aos-init" data-aos="fade-up">
            	<div class="col-12 p-3 document-bg border rounded box-shadow-gray ">
              		<h5 class=" break-border-bottom ">{{ __('rental_document.text_traveler') }}</h5>
              		<ul class="pl-3" style="list-style: none;">
						<li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_thai_national_identification_card') }}</li>
						<li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_driver_license') }}</li>
						<li><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_traveler2') }}</li>
   					</ul>
            	</div>
          	</div>

          	<div class="col-12 col-lg-6 mb-4 mb-lg-0 aos-init" data-aos="fade-up">
            	<div class="col-12 p-3 mt-lg-5 document-bg border rounded box-shadow-gray ">
              		<h5 class=" break-border-bottom ">{{ __('rental_document.text_students') }}</h5>
              		<ul class="pl-3" style="list-style: none;">
                        <li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_thai_national_identification_card') }}</li>
                        <li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_students4') }}</li>
                        <li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_students2') }}</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_students3') }}</li>
                     </ul>
            	</div>
          	</div>

          	<div class="col-12 col-lg-6 mb-4 mb-lg-0 aos-init" data-aos="fade-up">
            	<div class="col-12 p-3 mt--5 document-bg border rounded box-shadow-gray">
              		<h5 class=" break-border-bottom ">{{ __('rental_document.text_legal_entities_companies') }}</h5>
              		<ul class="pl-3" style="list-style: none;">
						<li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_legal_entities_companies2') }}</li>
						<li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_legal_entities_companies3') }}</li>
						<li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_legal_entities_companies4') }}</li>
						<li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_legal_entities_companies5') }}</li>
						<li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_legal_entities_companies6') }} </li>
						<li class="pb-2"><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_legal_entities_companies7') }}</li>
						<li><i class="fa-solid fa-circle-check text-orange"></i> {{ __('rental_document.text_legal_entities_companies8') }}</li>
					</ul>
           		</div>
          	</div>
        </div>
    </section>
@else
    <section class="container mt-5 mb-4 pt-3">
        <div class="row mt-4">
            <h3 class="col-12 font-weight-bold break-border-bottom">เอกสารรถเช่า</h3>
            <div class="col-12 col-lg-6 mb-4 mb-lg-0 aos-init aos-animate" data-aos="fade-up">
                <div class="col-12 p-3 document-bg border rounded box-shadow-gray ">
                    <h5 class=" break-border-bottom ">สำหรับพนักงานประจำ</h5>
                    <ul class="pl-3" style="list-style: none;">
                        <li><i class="fa-solid fa-circle-check text-orange"></i> สำเนาบัตรประชาชน จะต้องมีอายุไม่น้อยกว่า 22 ปีบริบูรณ์ *บรรลุนิติภาวะ (ต้องนำบัตรจริงมาแสดงในวันทำสัญญา)</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> สำเนาใบขับขี่ (ต้องนำบัตรจริงมาแสดงในวันทำสัญญา บัตรจะต้องไม่หมดอายุและจะต้องได้รับมาไม่ต่ำกว่า 1 ปี จะต้องเป็นใบขับขี่ประเภทชั่วคราว 5 ปี หรือ ตลอดชีพเท่านั้น)</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> เอกสารเกี่ยวกับการทำงาน เช่น สลิปเงินเดือน/ใบรับเงินเดือน/หนังสือรับรอง</li>                                        
                    </ul>
                </div>
            </div>

            <div class="col-12 col-lg-6 mb-4 mb-lg-0 aos-init aos-animate" data-aos="fade-up">
                <div class="col-12 p-3 document-bg border rounded box-shadow-gray ">
                    <h5 class=" break-border-bottom ">สำหรับข้าราชการ</h5>
                    <ul class="pl-3" style="list-style: none;">
                        <li><i class="fa-solid fa-circle-check text-orange"></i> สำเนาใบขับขี่รถยนต์ (ต้องนำบัตรจริงมาแสดงในวันทำสัญญา)</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> สำเนาบัตรประชาชน (ต้องนำบัตรจริงมาแสดงในวันทำสัญญา)</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> บัตรข้าราชการ</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> สลิปเงินเดือน(ถ้ามี)</li>
                    </ul>
                </div>
            </div>

            <div class="col-12 col-lg-6 mb-4 mb-lg-0 aos-init" data-aos="fade-up">
                <div class="col-12 p-3 mt-lg-5 document-bg border rounded box-shadow-gray ">
                    <h5 class=" break-border-bottom ">สำหรับผู้ที่นำรถยนต์เข้าซ่อม</h5>
                    <ul class="pl-3" style="list-style: none;">
                        <li><i class="fa-solid fa-circle-check text-orange"></i> สำเนาบัตรประชาชน (ต้องนำบัตรจริงมาแสดงในวันทำสัญญา)</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> สำเนาใบขับขี่รถยนต์ (ต้องนำบัตรจริงมาแสดงในวันทำสัญญา)</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> ใบรายการจดทะเบียนรถยนต์</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> ใบรับรถที่อู่หรือศูนย์บริการออกให้</li>      
                    </ul>
                </div>
            </div>

            <div class="col-12 col-lg-6 mb-4 mb-lg-0 aos-init" data-aos="fade-up">
                <div class="col-12 p-3 document-bg border rounded box-shadow-gray ">
                    <h5 class=" break-border-bottom ">สำหรับนักเดินทาง</h5>
                    <ul class="pl-3" style="list-style: none;">
                        <li><i class="fa-solid fa-circle-check text-orange"></i> สำเนาบัตรประชาชน (ต้องนำบัตรจริงมาแสดงในวันทำสัญญา)</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> สำเนาใบขับขี่รถยนต์ (ต้องนำบัตรจริงมาแสดงในวันทำสัญญา)</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> ตั๋วเครื่องบิน ขาไปและกลับ</li>
                    </ul>
                </div>
            </div>

            <div class="col-12 col-lg-6 mb-4 mb-lg-0 aos-init" data-aos="fade-up">
                <div class="col-12 p-3 mt-lg-5 document-bg border rounded box-shadow-gray ">
                    <h5 class=" break-border-bottom ">สำหรับนักศึกษา</h5>
                    <ul class="pl-3" style="list-style: none;">
                        <li><i class="fa-solid fa-circle-check text-orange"></i> สำเนาบัตรประชาชน จะต้องมีอายุไม่น้อยกว่า 22 ปีบริบูรณ์ *บรรลุนิติภาวะ (ต้องนำบัตรจริงมาแสดงในวันทำสัญญา)</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> สำเนาใบขับขี่ (ต้องนำบัตรจริงมาแสดงในวันทำสัญญา บัตรจะต้องไม่หมดอายุและจะต้องได้รับมาไม่ต่ำกว่า 1 ปี)</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> บัตรนักศึกษา</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> ทะเบียนประวัตินักศึกษาล่าสุด</li>
                     </ul>
                </div>
            </div>

            <div class="col-12 col-lg-6 mb-4 mb-lg-0 aos-init" data-aos="fade-up">
                <div class="col-12 p-3 mt-lg-5 document-bg border rounded box-shadow-gray">
                    <h5 class=" break-border-bottom ">สำหรับนิติบุคคลหรือบริษัท</h5>
                    <ul class="pl-3" style="list-style: none;">
                        <li><i class="fa-solid fa-circle-check text-orange"></i> สำเนาหนังสือรับรองบริษัท ฉบับล่าสุดไม่เกิน 3 เดือน</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> สำเนาใบจดทะเบียนภาษีมูลค่าเพิ่ม (ภ.พ.20)</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> สำเนาแบบแสดงรายการภาษีมูลค่าเพิ่ม (ภ.พ.30) เดือนล่าสุด 1 เดือน</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> หนังสือมอบอำนาจจากกรรมการผู้มีอำนาจลงชื่อผูกพันบริษัทได้ (กรณีกรรมการ ไม่ได้มารับรถยนต์เอง)</li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> สำเนาบัตรประชาชนกรรมการผู้มีอำนาจลงชื่อผูกพันบริษัทได้ </li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> สำเนาบัตรประชาชนของผู้รับมอบอำนาจ พร้อมตัวจริง </li>
                        <li><i class="fa-solid fa-circle-check text-orange"></i> สำเนาใบอนุญาติขับขี่รถยนต์ของผู้รับมอบอำนาจ พร้อมตัวจริง </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endif
@endsection