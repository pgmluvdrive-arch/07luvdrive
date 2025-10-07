@php
$daily_price_date = (isset($booking->date_price))?json_decode($booking->date_price):'';
$weekly_price_date = (isset($booking->week_price))?json_decode($booking->week_price):'';
$monthly_price_date = (isset($booking->monthly_price))?json_decode($booking->monthly_price):'';
$monthly_all_price = (isset($monthly_price_date)&&$monthly_price_date)?$monthly_price_date->monthly_price:0;
$weekly_all_price = (isset($weekly_price_date)&&$weekly_price_date)?$weekly_price_date->week_price:0;
$total_daily_price = 0;

if(isset($daily_price_date)&&$daily_price_date)
{
    foreach($daily_price_date as $item)
        $total_daily_price += $item->price;
}
$total_all_price = $monthly_all_price+$weekly_all_price+$total_daily_price;
$total_ot_price = $booking->pickup_ot + $booking->return_ot;
$total_location_carfee = $booking->pickup_carfee + $booking->return_carfee;

$baby_seat = json_decode($booking->baby_seat);
$insurance = json_decode($booking->insurance);
@endphp
<table cellpadding="0" cellspecing="0" style="width:100%;font-family:'Sans-Serif','Prompt';text-align: center;border-spacing: 0px;">
    <tbody style="display:inline-block;text-align:center;">
        <tr>
            <td><img src="{{ url('public/assets/images/logo-luvdrive-new.png') }}" width="230px" style="margin-top:20px;"></td>
        </tr>
        <tr>
            <td><img src="{{ url('public/'.$booking->car_image) }}" style="display:inline-block;max-width:500px;margin-top:10px;" width="75%" alt=""></td>
        </tr>
        <tr>
          <td></td>
        </tr>
    </tbody>
    <tbody style="width:100%;display:inline-block;text-align:center;">
        <tr style="text-align:center;display:inline-block;">
            <td></td>
        </tr>
    </tbody>
    <tbody style="text-align:center;max-width:500px;display:inline-block;border: 1px solid #ff6633;padding: 30px 20px 0 20px;border-radius: 30px 30px 10px 10px;">
        <tr>
            <td>
                <h2 style="text-align:left;">บริษัทขอขอบพระคุณท่านที่ได้เช่ารถกับ luvdrive.com</h2>
                <h5 style="text-align:left;">กรุณาส่งเอกสารและชำระเงินภายใน 48 ชั่วโมง มิฉะนั้นระบบจะยกเลิกการจองอัตโนมัติ</h5>
            </td>
        </tr>
        <tr style="width:100%;display:inline-block;text-align:center;margin-bottom:10px;">
            <td style="width:100%;max-width: 500px;display:inline-block;text-align:left;">
                <h2 style="display:inline-block;margin-top:0px;margin-bottom:0;">Booking : #{{ $booking->booking_code }}</h2>
            </td>
        </tr>
        <tr style="width:100%;display:inline-block;text-align:center;margin-bottom:10px;">
            <td style="width:100%;max-width: 500px;display:inline-block;text-align:left;">
                <div style="width: 150px;height: 5px;border-radius: 20px;background: linear-gradient(to right bottom, #f15a21, #f75433, #fb4e42, #fe4951, #ff465f);display: inline-block;margin: 0px 0px 5px 0;"></div>
                <b style="font-size:20px;margin-top:0;display:block;">{{ $booking->car_title }} {{ $booking->car_model_title }} <span  style="font-size:18px;color:#ff6633;">({{ $booking->car_generation }})</span> </b>
                <p style="width:100%;max-width: 500px;color:#000;font-size:16px;font-weight:normal;text-align:left;">
                    <b>รับรถ :</b> {{ $booking->pickup_location }} , {{ \App\Helpers\GlobalHelper::displayDateFormatTh($booking->pickup_date) }} เวลา {{ date('H:i', strtotime($booking->pickup_time)) }} น.<br>
                </p>
                <p style="width:100%;max-width: 500px;color:#000;font-size:16px;font-weight:normal;text-align:left;">
                    <b>คืนรถ :</b> {{ $booking->return_location }} , {{ \App\Helpers\GlobalHelper::displayDateFormatTh($booking->return_date) }} เวลา {{ date('H:i', strtotime($booking->return_time)) }} น.<br>
                </p>
            </td>
        </tr>
        <tr style="width:100%;display:inline-block;text-align:center;">
            <td style="width:100%;max-width: 500px;display:inline-block;text-align:left;">
                <p style="margin-bottom:5px;font-size:20px;font-weight:bold;">รายละเอียดผู้ใช้รถ</p>
                <div style="width: 150px;height: 5px;border-radius: 20px;background: linear-gradient(to right bottom, #f15a21, #f75433, #fb4e42, #fe4951, #ff465f);display: inline-block;margin: 5px 0;"></div>
                <p style="color:#000;font-size:16px;font-weight:normal;margin-top:0px;line-height:30px;">
                    <b>ชื่อ-สกุล :</b> {{ $booking->name }} {{ $booking->lastname }}<br>
                    <b>เลขที่ใบขับขี่ :</b> {{ $booking->driver_license?$booking->driver_license:'-' }}<br>
                    <b>อีเมล :</b> {{ $booking->email?$booking->email:'-' }}<br>
                    <b>เบอร์โทรศัพท์ :</b> {{ $booking->phone?$booking->phone:'-' }}<br>
                    <b>หมายเหตุ :</b> {{ $booking->remark?$booking->remark:'-' }}
                </p>
                @if($booking->get_tax)
                    @php $tax_info = json_decode($booking->tax_info) @endphp
                    <p style="margin-bottom:5px;font-size:20px;font-weight:bold;">รายละเอียดข้อมูลใบกำกับภาษี</p>
                    <div style="width: 150px;height: 5px;border-radius: 20px;background: linear-gradient(to right bottom, #f15a21, #f75433, #fb4e42, #fe4951, #ff465f);display: inline-block;margin: 5px 0;"></div>
                    <p style="color:#000;font-size:16px;font-weight:normal;margin-top:0px;line-height:30px;">
                        <b>เลขประจำตัวผู้เสียภาษี :</b> {{ $tax_info->tax_id_card?$tax_info->tax_id_card:'-'}}<br>
                        <b>ชื่อบริษัท :</b> {{ $tax_info->tax_company_name?$tax_info->tax_company_name:'-' }}<br>
                        <b>สำนักงานใหญ่/รหัสสาขา :</b> {{ $tax_info->tax_company_branch?$tax_info->tax_company_branch:'-' }}<br>
                        <b>ที่อยู่ :</b> เลขที่ {{ $tax_info->address_no?$tax_info->address_no:'-' }} หมู่ที่ {{ $tax_info->address_moo?$tax_info->address_moo:'-' }} หมู่บ้าน/อาคาร {{ $tax_info->address_place?$tax_info->address_place:'-' }} ซอย {{ $tax_info->address_soi?$tax_info->address_soi:'-' }} ถนน {{ $tax_info->address_road?$tax_info->address_road:'-' }} ตำบล/แขวง {{ $booking->tax_district_name_th?$booking->tax_district_name_th:'-' }} อำเภอ/เขต {{ $booking->tax_amphur_name_th?$booking->tax_amphur_name_th:'-' }} จังหวัด {{ $booking->tax_province_name_th?$booking->tax_province_name_th:'-' }} รหัสไปรษณีย์ {{ $tax_info->zip_code?$tax_info->zip_code:'-' }}
                    </p>
                @endif
            </td>
        </tr>
        <tr style="width:100%;display:inline-block;text-align:left;">
            <td colspan="2" style="border:0;width: 100%;max-width: 500px;display:inline-block;vertical-align:middle;">
                <p style="font-size:18px;color:#f63;margin-top:10px"><b>รายละเอียดค่าใช้จ่าย</b></p>
            </td>
        </tr>

        @if(isset($monthly_price_date)&&$monthly_price_date)
            <tr style="width:500px;display:inline-block;vertical-align:middle;line-height: 46px;font-size:16px;">
                <td width="300px" style="text-align:left;">ค่าเช่าสำหรับ {{ $booking->month_rent }} เดือน</td>
                <td width="200px" style="text-align:right;">฿ {{ number_format($monthly_price_date->monthly_price,2) }}</td>
            </tr>
            @if($booking->month_rent>1)
                @php $monthly_price_data = json_decode($monthly_price_date->monthly_price_data); @endphp
                @if(isset($monthly_price_data)&&$monthly_price_data)
                    <tr style="width:500px;background:#efefef;font-size:14px;display:inline-block;border:1px solid #e7e7e7;padding: 2px 5px;">
                        <td colspan="2" style="padding: 2px 5px;">รายละเอียดราคาแต่ละเดือน</td>
                    </tr>
                    @foreach($monthly_price_data as $num_month => $item)
                    <tr style="width:510px;display:inline-block;text-align:left;vertical-align:middle;line-height: 40px;font-size:14px;border:1px solid #e7e7e7;border-top:0;">
                        <td width="300px" style="display: inline-block;"><div style="padding-left: 10px;">เดือนที่ {{ $num_month }}</div></td>
                        <td width="189px" style="display: inline-block;text-align:right;">฿ {{ (session()->has('customer')&&$item->member_price)?number_format($item->member_price,2):number_format($item->price,2) }}</td>
                    </tr>
                    @endforeach
                @endif
            @endif
        @endif

        @if(isset($weekly_price_date)&&$weekly_price_date)
            @php $border_top = (isset($monthly_price_date)&&$monthly_price_date)?'border-top:1px dashed #dfdfdf;':'';@endphp
            <tr style="width:500px;display:inline-block;vertical-align:middle;line-height: 46px;font-size:16px;">
                <td width="300px" style="text-align:left;">ค่าเช่าสำหรับ {{ $booking->week_rent }} สัปดาห์</td>
                <td width="200px" style="text-align:right;">฿ {{ number_format($weekly_price_date->week_price,2) }}</td>
            </tr>
            @if($booking->week_rent>1)
                @php $week_price_data = json_decode($weekly_price_date->week_price_data); @endphp
                @if(isset($week_price_data)&&$week_price_data)
                    <tr style="width:500px;background:#efefef;font-size:14px;display:inline-block;border:1px solid #e7e7e7;padding: 2px 5px;">
                        <td colspan="2" style="padding: 2px 5px;">รายละเอียดราคาแต่ละสัปดาห์</td>
                    </tr>
                    @foreach($week_price_data as $num_week => $item)
                    <tr style="width:510px;display:inline-block;text-align:left;vertical-align:middle;line-height: 40px;font-size:14px;border:1px solid #e7e7e7;border-top:0;">
                        <td width="300px" style="display: inline-block;"><div style="padding-left: 10px;">สัปดาห์ที่ {{ $num_week }}</div></td>
                        <td width="189px" style="display: inline-block;text-align:right;">฿ {{ (session()->has('customer')&&$item->member_price)?number_format($item->member_price,2):number_format($item->price,2) }}</td>
                    </tr>
                    @endforeach
                @endif
            @endif
        @endif

        @if(isset($daily_price_date)&&$daily_price_date)
            @php 
            $total_daily_price = 0;
            $border_top = ( (isset($monthly_price_date)&&$monthly_price_date)||(isset($weekly_price_date)&&$weekly_price_date) )?'border-top:1px dashed #dfdfdf;':'';
            @endphp
            @foreach($daily_price_date as $item)
                @php 
                    $total_daily_price += $item->price;
                @endphp
            @endforeach
            <tr style="width:500px;display:inline-block;vertical-align:middle;line-height: 46px;font-size:16px;">
                <td width="300px" style="text-align:left;{{{ $border_top }}}">ค่าเช่าสำหรับ {{ $booking->day_rent }} วัน <?php /*<span style="font-size:12px;color: #f63;">{{ $booking->is_price_member?'(ราคาสมาชิก)':''}}</span>*/?></td>
                <td width="200px" style="text-align:right; {{{ $border_top }}}">฿ {{ number_format($total_daily_price,2) }}</td>
            </tr>
            @if($booking->day_rent>1)
                @if(isset($daily_price_date)&&$daily_price_date)
                    <tr style="width:500px;background:#efefef;font-size:14px;display:inline-block;border:1px solid #e7e7e7;padding: 2px 5px;">
                        <td colspan="2" style="padding: 2px 5px;">รายละเอียดราคาแต่ละวัน</td>
                    </tr>
                    @foreach($daily_price_date as $date => $item)
                    <tr style="width:510px;display:inline-block;text-align:left;vertical-align:middle;line-height: 40px;font-size:14px;border:1px solid #e7e7e7;border-top:0;">
                        <td width="300px" style="display: inline-block;"><div style="padding-left: 10px;">{{ \App\Helpers\GlobalHelper::displayDateFormatTh($date) }} {{ $item->title }}</div></td>
                        <td width="189px" style="display: inline-block;text-align:right;">฿ {{ number_format($item->price,2) }}</td>
                    </tr>
                    @endforeach
                @endif
            @endif
        @endif

        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height: 46px;font-size:16px">
            <td width="380px" style="border-top:1px dashed #dfdfdf">ค่าเกินเวลาคืนรถ {{ ($booking->overtime_price>0)?$booking->overtime:0 }} ชั่วโมง <span style="font-size:12px;color:#f63">(1-4 ชั่วโมง ชั่วโมงละ 100 บาท เกิน 4 ชั่วโมงคิดเป็น 1 วัน)</span></td>
            <td width="129px" style="text-align:right;border-top:1px dashed #dfdfdf">฿ {{ number_format($booking->overtime_price,2) }}</td>
        </tr>
        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height: 46px;font-size:16px">
            <td width="380px" style="border-top:1px dashed #dfdfdf">นอกเวลาทำการ <span style="font-size:12px;color:#f63">(08.00 - 20.00 น.)</span></td>
            <td width="129px" style="text-align:right;border-top:1px dashed #dfdfdf">฿ {{ number_format($total_ot_price,2) }}</td>
        </tr>
        @if($total_ot_price)
            <tr style="width:500px;background:#efefef;font-size:14px;display:inline-block;border:1px solid #e7e7e7;padding: 2px 5px;">
                <td colspan="2" style="padding: 2px 5px;">รายละเอียดราคานอกเวลาทำการ</td>
            </tr>
            @if($booking->pickup_ot)
                @php
                    $pickup_ot_text = '';
                    if((strtotime($booking->pickup_time)>=strtotime('06:00'))&&(strtotime($booking->pickup_time)<=strtotime('07:30')))
                    {
                        $pickup_ot_text = 'รับรถ : ค่าบริการนอกเวลา 06.00 - 08.00 น.';
                    }
                    else
                    if((strtotime($booking->pickup_time)>=strtotime('20:30'))&&(strtotime($booking->pickup_time)<=strtotime('23:30')))
                    {
                        $pickup_ot_text = 'รับรถ : ค่าบริการนอกเวลา 20.00 - 23.59 น.';
                    }
                @endphp
            <tr style="width:510px;display:inline-block;text-align:left;vertical-align:middle;line-height: 40px;font-size:14px;border:1px solid #e7e7e7;border-top:0;">
                <td width="300px" style="display: inline-block;"><div style="padding-left: 10px;">{{ $pickup_ot_text }}</div></td>
                <td width="189px" style="display: inline-block;text-align:right;">฿ {{ number_format($booking->pickup_ot,2) }}</td>
            </tr>
            @endif

            @if($booking->return_ot)
                @php
                $return_ot_text = '';
                if((strtotime($booking->return_time)>=strtotime('06:30'))&&(strtotime($booking->return_time)<=strtotime('07:30')))
                {
                    $return_ot_text = 'คืนรถ : ค่าบริการนอกเวลา 06.00 - 08.00 น.';
                }
                else
                if((strtotime($booking->return_time)>=strtotime('20:30'))&&(strtotime($booking->return_time)<=strtotime('23:30')))
                {
                    $return_ot_text = 'คืนรถ : ค่าบริการนอกเวลา 20.00 - 23.59 น.';
                }
                @endphp
            <tr style="width:510px;display:inline-block;text-align:left;vertical-align:middle;line-height: 40px;font-size:14px;border:1px solid #e7e7e7;border-top:0;">
                <td width="300px" style="display: inline-block;"><div style="padding-left: 10px;">{{ $return_ot_text }}</div></td>
                <td width="189px" style="display: inline-block;text-align:right;">฿ {{ number_format($booking->return_ot,2) }}</td>
            </tr>
            @endif
        @endif
        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height: 46px;font-size:16px">
            <td width="380px" style="border-top:1px dashed #dfdfdf">ค่าบริการคืนต่างสาขา</td>
            <td width="129px" style="text-align:right;border-top:1px dashed #dfdfdf">฿ {{ number_format($booking->return_other_branch_price,2) }}</td>
        </tr>
        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height: 46px;font-size:16px">
            <td width="380px" style="border-top:1px dashed #dfdfdf">ค่ารับ-คืนรถ</td>
            <td width="129px" style="text-align:right;border-top:1px dashed #dfdfdf">฿ {{ number_format($total_location_carfee,2) }}</td>
        </tr>
        @if($total_location_carfee)
            <tr style="width:500px;background:#efefef;font-size:14px;display:inline-block;border:1px solid #e7e7e7;padding: 2px 5px;">
                <td colspan="2" style="padding: 2px 5px;">รายละเอียดราคาค่ารับ-คืนรถ</td>
            </tr>
            <tr style="width:510px;display:inline-block;text-align:left;vertical-align:middle;line-height: 40px;font-size:14px;border:1px solid #e7e7e7;border-top:0;">
                <td width="300px" style="display: inline-block;"><div style="padding-left: 10px;">ค่ารับรถ</div></td>
                <td width="189px" style="display: inline-block;text-align:right;">฿ {{ number_format($booking->pickup_carfee,2) }}</td>
            </tr>
            <tr style="width:510px;display:inline-block;text-align:left;vertical-align:middle;line-height: 40px;font-size:14px;border:1px solid #e7e7e7;border-top:0;">
                <td width="300px" style="display: inline-block;"><div style="padding-left: 10px;">ค่าคืนรถ</div></td>
                <td width="189px" style="display: inline-block;text-align:right;">฿ {{ number_format($booking->return_carfee,2) }}</td>
            </tr>
        @endif

        <tr style="width:100%;display:inline-block;margin-top:10px;text-align:left;">
            <td colspan="3" style="border:0;width: 100%;max-width: 500px;display:inline-block;">
                <p style="font-size:18px;color:#f63;margin-top:10px"><b>อุปกรณ์เสริม</b></p>
            </td>
        </tr>
        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height: 46px;font-size:16px">
            <td width="300px">BABY SEAT <span style="color:#f63;font-size:14px">{{ $baby_seat->baby_seat_no?'('.$baby_seat->baby_seat_no.' ตัว)':'' }}</span></td>
            <td width="200px" style="text-align:right">฿ {{ number_format((int)$baby_seat->baby_seat_price,2) }}</td>
        </tr>
        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height: 46px;font-size:16px">
            <td width="300px" style="border-top:1px dashed #dfdfdf">ประกัน SLDW</td>
            <td width="200px" style="text-align:right;border-top:1px dashed #dfdfdf">฿ {{ number_format((int)$insurance->insurance_price,2) }}</td>
        </tr>

        @if(isset($booking->promotion)&&$booking->promotion)
        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height: 46px;font-size:16px">
            <td width="380px" style="border-top:1px dashed #dfdfdf">{{ $booking->promotion_title }}</td>
            <td width="129px" style="text-align:right;border-top:1px dashed #dfdfdf">฿ -{{ number_format($booking->discount_price,2) }}</td>
        </tr>
        @elseif(isset($booking->booking_reward)&&$booking->booking_reward)
        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height: 46px;font-size:16px">
            <td width="380px" style="border-top:1px dashed #dfdfdf">{{ $booking->booking_reward->reward_title }}</td>
            <td width="129px" style="text-align:right;border-top:1px dashed #dfdfdf">฿ -{{ number_format($booking->discount_price,2) }}</td>
        </tr>
        @endif

        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height: 46px;font-size:16px">
            <td width="300px" style="border-top:1px dashed #dfdfdf">Vat 7%</td>
            <td width="200px" style="text-align:right;border-top:1px dashed #dfdfdf">฿ {{ number_format($booking->vat,2) }}</td>
        </tr>
        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height: 46px;font-size:16px">
            <td width="300px" style="border-top:1px dashed #dfdfdf">ค่าประกันความเสียหาย</td>
            <td width="200px" style="text-align:right;border-top:1px dashed #dfdfdf">฿ {{ number_format($booking->damage_insurance_price,2) }}</td>
        </tr>
        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height: 46px;">
            <td colspan="2" style="font-size:12px;color:#f63;margin-top:5px;">ชำระ ณ วันที่รับรถเช่า และได้รับคืนเมื่อสิ้นสุดการเช่า</td>
        </tr>
        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height:60px;font-size:20px">
            <td width="300px" style="border-top:5px double #b0b0b0"><b style="color:#f63">รวมทั้งหมด <span style="font-size:12px;color:#000;font-weight:normal;">(ราคาสุทธิไม่มีบวกเพิ่ม)</span></b></td>
            <td width="200px" style="text-align:right;border-top:5px double #b0b0b0;color:#f63"><b>฿ {{ number_format($booking->total_price,2) }}</b></td>
        </tr>

        <tr style="width:100%;display:inline-block;text-align:center;padding:0px 0 20px 0;">
            <td style="display:inline-block;text-align:center;width:100%;max-width:500px;">
                <p style="width:96%;font-size:22px;display:inline-block;background: linear-gradient(to right bottom, #f15a21, #f75433, #fb4e42, #fe4951, #ff465f);border-radius: 4px;padding:10px;text-align:center; color:white;">เจ้าหน้าที่จะติดต่อกลับ ภายในเวลา 15 นาที</p>
                <hr style="width:100%;border:1px solid white;">
                <div style="width: 150px;height: 5px;border-radius: 20px;background: linear-gradient(to right bottom, #f15a21, #f75433, #fb4e42, #fe4951, #ff465f);display: inline-block;margin: 10px 0;"></div>
                <h4 style="margin-top:10px;font-size:20px;">ศูนย์ช่วยเหลือ/ติดต่อเรา</h4>
                <p style="font-size:16px;">ฝ่ายลูกค้าสัมพันธ์ โทร.084-515-3939 <br> (เปิดทำการทุกวัน 08.00 น. - 20.00 น.)</p>
                <p style="font-size:16px;width:100%;display:block;">บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด <br>  703 อาคารรัชฎา สวีท  ถ.วงศ์สว่าง  แขวงวงศ์สว่าง  เขตบางซื่อ  กรุงเทพฯ  10800   </p>
                <p style="margin:30px 0px 0px 0px;">
                  <a href="https://www.facebook.com/luvdrive/" target="_blank"><img src="https://www.luvdrive.com/public/assets/images/icon/facebook-footer.png" alt="" width="30px;"></a>
                  <a href="https://www.instagram.com/luvdrivecarrent/" target="_blank"><img src="https://www.luvdrive.com/public/assets/images/icon/ig-footer.png" alt="" width="30px;"></a>
                  <a href="https://line.me/R/ti/p/@Luvdrive?from=page" target="_blank"><img src="https://www.luvdrive.com/public/assets/images/icon/line-footer.png" alt="" width="30px;"></a>
                </p>
                <p style="font-size:14px;margin:0px; padding-bottom:15px">อีเมลฉบับนี้ส่งจากระบบอัตโนมัติ กรุณาอย่าตอบกลับ</p>
            </td>
        </tr>
    </tbody>
</table>


