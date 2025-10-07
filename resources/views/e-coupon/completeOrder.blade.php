@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | E-Voucher/E-Coupon-คำสั่งซื้อสำเร็จ')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า,บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, คูปองรถเช่า, โปรโมชั่นรถเช่า, E-Voucher, E-Coupon, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent')

@section('content')
<section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-5 mb-4 pt-3' }}">
    <div class="row mt-4">
      <div class="col-12 mb-3">
        @if(isset($data['data_omise']['omise_status'])&&($data['data_omise']['omise_status']=='failed'))
        <div class="col-12 py-5 mt-3 border text-center">
            <h3 class="text-orange">ขออภัยค่ะ</h3>
            @switch($data['data_omise']['failure_code'])
                @case('insufficient_fund')
                <h3>บัตรเครดิต/บัตรเดบิตของท่านมีเงินในบัญชีไม่เพียงพอหรือบัตรถึงวงเงินเครดิต</h3>
                @break
                @case('stolen_or_lost_card')
                <h3>บัตรเครดิต/บัตรเดบิตของท่านถูกขโมยหรือสูญหาย กรุณาติดต่อที่ธนาคารของท่าน</h3>
                @break
                @case('failed_processing')
                <h3>การประมวลผลล้มเหลว</h3>
                @break
                @case('payment_rejected')
                <h3>การชำระเงินถูกปฏิเสธ</h3>
                @break  
                @case('failed_fraud_check')
                <h3>ตรวจสอบการฉ้อโกงล้มเหลว กรุณาติดต่อที่ธนาคารของท่าน</h3>
                @break
                @case('invalid_account_number')
                <h3>หมายเลขบัญชีไม่ถูกต้อง</h3>
                @break 
                @case('invalid_security_code')
                <h3>รหัสความปลอดภัยไม่ถูกต้อง</h3>
                @break           
            @endswitch            
            <img src="{{ url('public/assets/images/mascot-sad.png') }}" class="w-15">
        </div>
        @else        
            @php
            $text_payment_status = '';
            $class_payment_status = '';
            if(isset($data['order_complete']->omise_status)&&($data['order_complete']->omise_status=='successful'))
            {
                $class_payment_status = 'text-success';
                $text_payment_status = 'ชำระเงินสำเร็จแล้ว';
            }
            @endphp
            <h3 class="break-border-bottom">หมายเลขคำสั่งซื้อ #{{ (isset($data['order_complete']->order_code)&&$data['order_complete']->order_code)?$data['order_complete']->order_code:'' }} <span class="{{ $class_payment_status }}">{{ $text_payment_status }}</span></h3>
            </div>
            <div class="col-12">บริษัทได้จัดส่งรายละเอียดการสั่งซื้อไปยัง Email ของท่านเรียบร้อยแล้ว</div>
            <div class="col-12">หากท่านไม่พบอีเมลในกล่องจดหมาย กรุณาตรวจสอบที่เมนู SPAM (อีเมลขยะ)</div>
            <div class="col-12 my-3">
            <table class="table">
                <thead>
                    <tr class="bg-orange text-white">
                        <th class="font-weight-500 border-bottom-0">ลำดับ</th>
                        <th class="font-weight-500 border-bottom-0">รายการ</th>
                        <th class="font-weight-500 border-bottom-0 text-right">ราคา/ใบ <span class="fontsize12">(บาท)</span></th>
                        <th class="font-weight-500 border-bottom-0 text-right">จำนวน <span class="fontsize12">(ใบ)</span></th>
                        <th class="font-weight-500 border-bottom-0 text-right">รวม <span class="fontsize12">(บาท)</span></th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($data['e_voucher_order'])&&$data['e_voucher_order'])
                        @php
                            $no = 1;
                        @endphp
                        @if(isset($data['e_voucher_order'])&&$data['e_voucher_order'])
                            @foreach($data['e_voucher_order'] as $item)
                        <tr class="bg-white">
                            <td>{{ $no++ }}</td>
                            <td class="w-50">
                                <div class="card border-0">
                                    <div class="row no-gutters">
                                        <div class="col d-flex align-items-center">
                                            <img src="{{ url($item->e_voucher_image) }}" class="img-fluid">
                                        </div>
                                        <div class="col-11 px-2">
                                            <h6 class="font-weight-500 mb-0">{{ $item->e_voucher_title }}</h6>
                                            <div class="fontsize10"><a href="javascript:void(0)" data-toggle="modal" data-target="#voucher_back_{{ $item->id_e_voucher }}"><i class="fa-solid fa-circle-info"></i> รายละเอียด</a> | <span class="text-orange">บัตรหมดอายุ {{  \App\Helpers\GlobalHelper::displayDateFormatTh(date('Y-m-d', strtotime('+1 years'))) }}</span></div>

                                            <!-- Modal -->
                                            <div class="modal fade" id="voucher_back_{{ $item->id_e_voucher }}" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                <div class="modal-dialog" style="max-width: 1000px;margin-top:5%;">
                                                    <div class="modal-content bg-transparent border-0">
                                                        <img src="{{ url($item->e_voucher_image_back) }}" class="img-fluid">
                                                        <div class="col-12 text-center my-3">
                                                            <button type="button" class="btn rounded-pill bg-color-gd-hover border-0 text-white px-5" data-dismiss="modal">ปิดหน้าต่าง</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>                                 
                            </td>
                            <td class="text-right">{{ number_format($item->order_per_price,2) }}</td>
                            <td class="text-right">{{ number_format($item->order_items,2) }}</td>
                            <td class="text-right">{{ number_format($item->total_order_items_price,2) }}</td>
                        </tr>
                        @endforeach
                        @endif
                        <tr class="bg-light border-bottom">
                            <td colspan="4" class="text-right"><h5 class="mb-0">รวมทั้งหมด</h5></td>
                            <td class="text-right"><h5 class="mb-0">{{ (isset($data['order_complete']->total_all_price)&&$data['order_complete']->total_all_price)?number_format($data['order_complete']->total_all_price,2):0 }}</h5></td>
                        </tr>
                    @else
                        <tr class="bg-white">
                            <td class="border text-center" colspan="5"><h4 class="mb-0">ไม่พบคำสั่งซื้อ</h4></td>
                        </tr>
                    @endif
                </tbody>
            </table>
            </div>
            <div class="col-12 mb-3">
                <h5>วิธีชำระเงิน : <span class="font-weight-normal">{{ ((isset($data['order_complete']->payment_method)&&$data['order_complete']->payment_method==2))?'โอนเงิน':'ชำระผ่านบัตรเครดิต/บัตรเดบิต' }}</span></h5>
                @if(isset($data['order_complete']->omise_card_data)&&$data['order_complete']->omise_card_data)
                <h5>ข้อมูลการชำระเงิน</h5>
                <div class="mb-3">
                    @php 
                    $omise_card_data = json_decode($data['order_complete']->omise_card_data);
                    @endphp
                    <p>บัตร :
                        @if($omise_card_data->brand=='Visa')
                        <i class="fab fa-cc-visa text-primary fontsize20"></i>
                        @endif
                        {{ $omise_card_data->bank }}
                    </p>
                    <p>หมายเลขบัตร : xxxx-xxxx-xxxx-{{ $omise_card_data->last_digits }}</p>
                    <p>เจ้าของบัตร : {{ $omise_card_data->name }}</p>
                    <p>ชำระเมื่อวันที่ : {{ \App\Helpers\GlobalHelper::displayDateFormatTh($omise_card_data->paid_at) }} เวลา {{ date('H:i', strtotime($omise_card_data->paid_at)) }} น.</p>
                </div>
                @endif
            </div>
        @endif
    </div>
</section>
@endsection