@extends('layouts.master')
 
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | E-Voucher/E-Coupon ทั้งหมด')
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที')
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า,บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน')

@section('content')
<section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-5 mb-4 pt-3' }}">
    <div class="row mt-4">
    	<div class="col-12 mb-3"><h3 class="break-border-bottom">รายการสั่งซื้อทั้งหมด</h3></div>
        <div class="col-12 mb-3">
            <table class="table">
                <thead>
                    <tr class="bg-orange text-white">
                        <th class="font-weight-500 border-bottom-0">ลำดับ</th>
                        <th class="font-weight-500 border-bottom-0">รายการ</th>
                        <th class="font-weight-500 border-bottom-0 text-right">ราคา/ใบ <span class="fontsize12">(บาท)</span></th>
                        <th class="font-weight-500 border-bottom-0 text-right">จำนวน <span class="fontsize12">(ใบ)</span></th>
                        <th class="font-weight-500 border-bottom-0 text-right">รวม <span class="fontsize12">(บาท)</span></th>
                        <th class="font-weight-500 border-bottom-0 text-center">ลบ</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($data['order_list'])&&$data['order_list'])
                        @php
                            $no = 1;
                        @endphp
                        @foreach($data['order_list'] as $item)
                        <tr class="bg-white">
                            <td class="align-middle">{{ $no++ }}</td>
                            <td class="align-middle w-50">
                                <div class="card border-0">
                                    <div class="row no-gutters">
                                        <div class="col d-flex align-items-center">
                                            <img src="{{ url($item['e_voucher_image']) }}" class="img-fluid">
                                        </div>
                                        <div class="col-11 px-2">
                                            <h6 class="font-weight-500 mb-0">{{ $item['e_voucher_title'] }}</h6>
                                            <div class="fontsize10"><a href="javascript:void(0)" data-toggle="modal" data-target="#voucher_back_{{ $item['id_e_voucher'] }}"><i class="fa-solid fa-circle-info"></i> รายละเอียด</a> | <span class="text-orange">บัตรหมดอายุ {{  \App\Helpers\GlobalHelper::displayDateFormatTh(date('Y-m-d', strtotime('+1 years'))) }}</span></div>

                                            <!-- Modal -->
                                            <div class="modal fade" id="voucher_back_{{ $item['id_e_voucher'] }}" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                <div class="modal-dialog" style="max-width: 1000px;margin-top:5%;">
                                                    <div class="modal-content bg-transparent border-0">
                                                        <img src="{{ url($item['e_voucher_image_back']) }}" class="img-fluid">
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
                            <td class="align-middle text-right">{{ number_format($item['e_voucher_price'],2) }}</td>
                            <td class="align-middle text-right">
                                <div class="d-flex flex-row-reverse">
                                    <div class="border p-2"><a href="javascript:void(0)" class="btn-plus" data-items="5" data-id_e_voucher="{{ $item['id_e_voucher'] }}" data-id_order="{{ $item['id_order'] }}" data-e_voucher_price="{{ $item['e_voucher_price'] }}" data-action="edit"><i class="fa-regular fa-square-plus"></i></a></div>
                                    <div class="border-left border-top border-bottom px-4 pt-1 text-orange text-items-{{ $item['id_e_voucher'] }}" style="width:60px;">{{ $item['total_e_voucher_items'] }}</div>
                                    <div class="border-left border-top border-bottom p-2"><a href="javascript:void(0)" class="btn-minus" data-items="5" data-id_e_voucher="{{ $item['id_e_voucher'] }}" data-id_order="{{ $item['id_order'] }}" data-e_voucher_price="{{ $item['e_voucher_price'] }}" data-action="edit"><i class="fa-regular fa-square-minus"></i></a></div>
                                </div>
                            </td>
                            <td class="align-middle text-right text-total-price-{{ $item['id_order'] }}">{{ number_format($item['total_e_voucher_price'],2) }}</td>
                            <td class="align-middle text-center"><a href="{{ url('/') }}" class="btn bg-light" onclick="return confirm('คุณต้องการลบ {{ $item['e_voucher_title'] }} ใช่หรือไม่?')"><i class="fa-solid fa-trash"></i></a></td>
                        </tr>
                        @endforeach
                        <tr class="bg-light border-bottom">
                            <td colspan="4" class="align-middle text-right"><h5 class="mb-0">รวมทั้งหมด</h5></td>
                            <td class="align-middle text-right"><h5 class="mb-0 text-total-all-price">{{ (isset($data['total_all_e_voucher_price'])&&$data['total_all_e_voucher_price'])?number_format($data['total_all_e_voucher_price'],2):0 }}</h5></td>
                            <td></td>
                        </tr>
                    @else
                        <tr class="bg-white">
                            <td class="border text-center" colspan="5"><h4 class="mb-0">ไม่พบคำสั่งซื้อ</h4></td>
                        </tr>
                    @endif
                </tbody>
            </table>
    	</div>
        <div class="col-12 mb-3"><h4 class="break-border-bottom">วิธีชำระเงิน</h4></div>
        <div class="col-12">
            <form id="frm-checkout" name="checkoutForm" method="POST" action="{{ url('check-out/'.app()->getLocale()) }}">
                {{ csrf_field() }}
                <input type="hidden" id="total_all_e_voucher_price" name="total_all_e_voucher_price" value="{{ (isset($data['total_all_e_voucher_price'])&&$data['total_all_e_voucher_price'])?$data['total_all_e_voucher_price']:0 }}">
                <div class="form-check form-check-inline mb-2">
                    <input type="radio" name="payment_method" class="form-check-input" value="1" required>
                    <label class="form-check-label">บัตรเครดิต/บัตรเดบิต</label>
                </div>
                <div class="clearfix"></div>
                <div class="form-check mb-2">
                    <input type="radio" name="payment_method" class="form-check-input" value="2" required>
                    <label class="form-check-label">โอนเงินผ่านธนาคาร</label>
                    <div class="clearfix"></div>
                    <div class="invalid-feedback">กรุณาเลือกวิธีการชำระเงิน</div>
                </div>
                <div class="clearfix"></div>
                <div class="form-check form-check-inline fontsize14">
                    <a href="javascript:void(0)" id="accept_privacy_policy">
                        <input type="checkbox" class="accept form-check-input" value="1" required>ข้าพเจ้าอ่านและได้ยอมรับ <span class="text-orange">ข้อกำหนดและนโยบาย <i class="fa fa-external-link"></i></span> ในการจองนี้
                        <div class="invalid-feedback">กรุณายอมรับข้อกำหนดและนโยบาย</div>
                    </a>
                </div>
                <div class="col-12 text-right">                
                    <button type="submit" class="btn rounded-pill bg-color-gd-hover border-0 text-white px-5 btn-confirm-order">ยืนยันการสั่งซื้อ</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

<?php /*
<form name="checkoutForm" method="POST" action="{{ url('complete-order/'.app()->getLocale()) }}">
  <script type="text/javascript" src="https://cdn.omise.co/omise.js"
          data-key="pkey_test_5s7qb0q3vm3xiaggorh"
          data-image="https://cdn.omise.co/assets/dashboard/images/omise-logo.png"
          data-amount="99500"
          data-currency="thb"
          data-button-label="Pay now"
          data-frame-label="Example 1"
          data-submit-label="Checkout"
    data-other-payment-methods="promptpay">
  </script>
</form>  
*/
?>