@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | กรอกรายละเอียดการจัดส่งสินค้า')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
@if((new \Jenssegers\Agent\Agent())->isDesktop())
<section class="container">
    <div class="col-12 p-4 p-lg-5 px-3 mt-5 rounded box-shadow-gray">
      	<h3>กรอกรายละเอียดการจัดส่งสินค้า</h3>
      	<div class="break-border-bottom"></div>
        <form id="frm-update-delivery" novalidate action="{{ url('customer/thankyou-exchange/'.app()->getLocale()) }}" method="post">
            {{ csrf_field() }} 
            <input type="hidden" name="id_reward" value="{{ (isset($data['request']['id_reward'])&&$data['request']['id_reward'])?$data['request']['id_reward']:'' }}">
            <input type="hidden" name="reward_category" value="{{ (isset($data['request']['reward_category'])&&$data['request']['reward_category'])?$data['request']['reward_category']:'' }}">
            <div class="row">
                <div class="col-md-6 col-12 form-group">
                    <label class="font-weight-500 request">{{ __('customer.text_name') }}</label>
                    <input type="text" name="name" class="form-control rounded-0 input-border-buttom" value="{{ $data['customer']->name }}" placeholder="{{ __('customer.text_name') }}" required>
                </div>
                <div class="col-md-6 col-12 form-group">
                    <label class="font-weight-500 request">{{ __('customer.text_lastname') }}</label>
                    <input type="text" name="lastname" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_lastname') }}" value="{{ $data['customer']->lastname }}" required>
                </div>
                <div class="col-md-6 col-12 form-group">
                    <label class="font-weight-500 request">{{ __('customer.text_email') }}</label>
                    <input type="email" name="email" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_email') }}" value="{{ $data['customer']->email }}" required>
                </div>
                <div class="col-md-6 col-12 form-group">
                    <label class="font-weight-500 request">{{ __('customer.text_phone') }}<span class="font-weight-normal fontsize14"> {{ __('customer.text_only_numbers') }}</span></label>
                    <input type="text" name="phone" class="form-control rounded-0  input-border-buttom" placeholder="{{ __('customer.text_phone') }}" pattern="[0-9]*" value="{{ $data['customer']->phone }}" required>
                </div>
                @php $address = json_decode($data['customer']->address) @endphp
                <div class="col-md-3 col-12 form-group">
                    <label>{{ __('customer.text_address_no') }}</label>
                    <input type="text" name="address_no" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_no') }}" value="{{ ($address&&$address->address_no)?$address->address_no:'' }}">
                </div>
                <div class="col-md-3 col-12 form-group">
                    <label>{{ __('customer.text_address_moo') }}</label>
                    <input type="text" name="address_moo" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_moo') }}" value="{{ ($address&&$address->address_moo)?$address->address_moo:'' }}">
                </div>
                <div class="col-md-6 col-12 form-group">
                    <label>{{ __('customer.text_address_village_building') }}</label>
                    <input type="text" name="address_place" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_village_building') }}" value="{{ ($address&&$address->address_place)?$address->address_place:'' }}">
                </div>
                <div class="col-md-6 col-12 form-group">
                    <label>{{ __('customer.text_address_soi') }}</label>
                    <input type="text" name="address_soi" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_soi') }}" value="{{ ($address&&$address->address_soi)?$address->address_soi:'' }}">
                </div>
                <div class="col-md-6 col-12 form-group">
                    <label>{{ __('customer.text_address_road') }}</label>
                    <input type="text" name="address_road" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_road') }}" value="{{ ($address&&$address->address_road)?$address->address_road:'' }}">
                </div>
                <div class="col-md-6 col-12 form-group">
                    <label>{{ __('customer.text_address_province') }}</label>
                    <select id="province" name="province" class="form-control rounded-0 input-border-buttom" data-id_province="{{ ($address&&$address->province)?$address->province:'' }}">
                      <option value="">-{{ __('customer.text_address_province') }}-</option>
                    </select>
                </div>
                <div class="col-md-6 col-12 form-group">
                    <label>{{ __('customer.text_address_amphur') }}</label>
                    <select id="amphur" name="amphur" class="form-control rounded-0 input-border-buttom" data-id_amphur="{{ ($address&&$address->amphur)?$address->amphur:'' }}">
                      <option value="">-{{ __('customer.text_address_amphur') }}-</option>
                    </select>
                </div>
                <div class="col-md-6 col-12 form-group">
                    <label>{{ __('customer.text_address_tumbon') }}</label>
                    <select id="district" name="district" class="form-control rounded-0 input-border-buttom" data-id_district="{{ ($address&&$address->district)?$address->district:'' }}">
                      <option value="">-{{ __('customer.text_address_tumbon') }}-</option>
                    </select>
                </div>
                <div class="col-md-6 col-12 form-group">
                    <label>{{ __('customer.text_address_zipcode') }}</label>
                    <input type="text" id="postcode" name="postcode" class="form-control rounded-0 input-border-buttom" placeholder="{{ __('customer.text_address_zipcode') }}" value="{{ ($address&&$address->postcode)?$address->postcode:'' }}">
                </div>
                <div class="col-12 text-center">
                    <a href="{{ url('reward/'.app()->getLocale()) }}" class="btn box-shadow-gray-hover rounded-pill fontsize20 px-5 bg-dark-gray-hover border-0 text-white mr-3">ยกเลิก</a>
                    <button type="submit" class="btn bg-color-gd-hover rounded-pill fontsize20 px-5 bg-dark-gray-hover border-0 text-white">ยืนยันการสั่งซื้อ</button>
                </div>
            </div>
        </form>
    </div>
</section>
@else
<section class="container mt-5 mb-4 pt-3">
    <div class="col-12 text-center pt-4">
        <h3>{{ __('customer.text_register_success') }}</h3>
        <div class="break-border-bottom-center"></div>
        <h5 class="mt-5">{{ __('customer.text_register_send_email') }}</h5>
        <h5>{{ __('customer.text_check_inbox') }}</h5>
        <div class="col-12 mt-5 text-center">
            <a href="{{ url('sign-in/'.app()->getLocale()) }}" class="btn rounded-pill bg-color-gd-hover border-0 px-5 text-white fontsize20 font-weight-500" name="button">{{ __('main.text_login') }}</a>
        </div>
        <div class="col-12 mt-4">
            <img src="{{ url('public/assets/images/car-bg/bg-car2.jpg') }}" class="w-50">
        </div>
    </div>
</section>
@endif
@endsection