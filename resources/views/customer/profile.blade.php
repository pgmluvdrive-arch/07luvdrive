@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | สมาชิกสำเร็จแล้ว')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
@if((new \Jenssegers\Agent\Agent())->isDesktop())
<section class="container">
    <input type="hidden" id="id_customer" value="{{ $data['customer']->id_customer }}">
    <div class="row mt-4 mt-lg-5">
        <div class="col-12 col-lg-4">
            @include('customer.boxMenu')
        </div>
        <div class="col-12 col-lg-8">
            @if(request()->segment(1) == 'profile')
                @include('customer.boxProfileInfo')
            @elseif(request()->segment(1) == 'view-score')
                @include('customer.boxViewScore')
            @elseif(request()->segment(1) == 'change-password')
                @include('customer.boxChangePassword')
            @elseif(request()->segment(1) == 'edit-tax-invoice')
                @include('customer.boxEditTaxInvoice')
            @elseif(request()->segment(1) == 'upload-file')
                @include('customer.boxUpload')
            @elseif(request()->segment(1) == 'history-carrent')
                @include('customer.boxHistoryCar')
            @elseif(request()->segment(1) == 'reward')
                @include('customer.boxExchangeReward')
            @elseif(request()->segment(1) == 'my-coupon')
                @include('customer.boxHistoryReward')
            @endif
        </div>
    </div>
</section>
@else
<section class="container mt-5 mb-4 pt-3">
    @if(request()->segment(1) == 'profile')
        @include('customer.boxMenu')
    @elseif(request()->segment(1) == 'view-score')
        @include('customer.boxViewScore')
    @elseif(request()->segment(1) == 'change-password')
        @include('customer.boxChangePassword')
    @elseif(request()->segment(1) == 'edit-tax-invoice')
        @include('customer.boxEditTaxInvoice')
    @elseif(request()->segment(1) == 'upload-file')
        @include('customer.boxUpload')
    @elseif(request()->segment(1) == 'history-carrent')
        @include('customer.boxHistoryCar')
    @elseif(request()->segment(1) == 'reward')
        @include('customer.boxExchangeReward')
    @elseif(request()->segment(1) == 'my-coupon')
        @include('customer.boxHistoryReward')
    @endif
</section>
@endif
@endsection