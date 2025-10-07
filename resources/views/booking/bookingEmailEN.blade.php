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
                <h2 style="text-align:left;">Thank you for car rental with LuvDrive.com</h2>
                <h5 style="text-align:left;">Please send documents and payment within 48 hours or your reservation will be automatically cancelled.</h5>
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
                    <b>Pick-up Car :</b> {{ $booking->pickup_location_en }} , {{ date('d M Y', strtotime($booking->pickup_date)) }}, {{ date('H:i A', strtotime($booking->pickup_time)) }}<br>
                </p>
                <p style="width:100%;max-width: 500px;color:#000;font-size:16px;font-weight:normal;text-align:left;">
                    <b>Drop-off Car :</b> {{ $booking->return_location_en }} , {{ date('d M Y', strtotime($booking->return_date)) }}, {{ date('H:i A', strtotime($booking->return_time)) }}<br>
                </p>
            </td>
        </tr>
        <tr style="width:100%;display:inline-block;text-align:center;">
            <td style="width:100%;max-width: 500px;display:inline-block;text-align:left;">
                <p style="margin-bottom:5px;font-size:20px;font-weight:bold;">Driver Detail</p>
                <div style="width: 150px;height: 5px;border-radius: 20px;background: linear-gradient(to right bottom, #f15a21, #f75433, #fb4e42, #fe4951, #ff465f);display: inline-block;margin: 5px 0;"></div>
                <p style="color:#000;font-size:16px;font-weight:normal;margin-top:0px;line-height:30px;">
                    <b>Name-Lastname :</b> {{ $booking->name }} {{ $booking->lastname }}<br>
                    <b>Driver License Number :</b> {{ $booking->driver_license?$booking->driver_license:'-' }}<br>
                    <b>Email :</b> {{ $booking->email?$booking->email:'-' }}<br>
                    <b>Phone number :</b> {{ $booking->phone?$booking->phone:'-' }}<br>
                    <b>Note :</b> {{ $booking->remark?$booking->remark:'-' }}
                </p>
                @if($booking->get_tax)
                    @php $tax_info = json_decode($booking->tax_info) @endphp
                    <p style="margin-bottom:5px;font-size:20px;font-weight:bold;">Tax Invoice Information</p>
                    <div style="width: 150px;height: 5px;border-radius: 20px;background: linear-gradient(to right bottom, #f15a21, #f75433, #fb4e42, #fe4951, #ff465f);display: inline-block;margin: 5px 0;"></div>
                    <p style="color:#000;font-size:16px;font-weight:normal;margin-top:0px;line-height:30px;">
                        <b>Tax Identification Number :</b> {{ $tax_info->tax_id_card?$tax_info->tax_id_card:'-'}}<br>
                        <b>Company Name :</b> {{ $tax_info->tax_company_name?$tax_info->tax_company_name:'-' }}<br>
                        <b>Head office/Branch code :</b> {{ $tax_info->tax_company_branch?$tax_info->tax_company_branch:'-' }}<br>
                        <b>Address :</b> No. {{ $tax_info->address_no?$tax_info->address_no:'-' }} Moo. {{ $tax_info->address_moo?$tax_info->address_moo:'-' }} Village/Building {{ $tax_info->address_place?$tax_info->address_place:'-' }} Soi. {{ $tax_info->address_soi?$tax_info->address_soi:'-' }} Road. {{ $tax_info->address_road?$tax_info->address_road:'-' }} Tumbon {{ $booking->tax_district_name_th?$booking->tax_district_name_th:'-' }} Amphur {{ $booking->tax_amphur_name_th?$booking->tax_amphur_name_th:'-' }} Province {{ $booking->tax_province_name_th?$booking->tax_province_name_th:'-' }} ZIP code {{ $tax_info->zip_code?$tax_info->zip_code:'-' }}
                    </p>
                @endif
            </td>
        </tr>
        <tr style="width:100%;display:inline-block;text-align:left;">
            <td colspan="2" style="border:0;width: 100%;max-width: 500px;display:inline-block;vertical-align:middle;">
                <p style="font-size:18px;color:#f63;margin-top:10px"><b>Detail Rental Rate</b></p>
            </td>
        </tr>

        @if(isset($monthly_price_date)&&$monthly_price_date)
            <tr style="width:500px;display:inline-block;vertical-align:middle;line-height: 46px;font-size:16px;">
                <td width="300px" style="text-align:left;">Rental Rate {{ $booking->month_rent }} Month{{ ($booking->month_rent>1)?'s':'' }}</td>
                <td width="200px" style="text-align:right;">฿ {{ number_format($monthly_price_date->monthly_price,2) }}</td>
            </tr>
            @if($booking->month_rent>1)
                @php $monthly_price_data = json_decode($monthly_price_date->monthly_price_data); @endphp
                @if(isset($monthly_price_data)&&$monthly_price_data)
                    <tr style="width:500px;background:#efefef;font-size:14px;display:inline-block;border:1px solid #e7e7e7;padding: 2px 5px;">
                        <td colspan="2" style="padding: 2px 5px;">Detail Rental Rate</td>
                    </tr>
                    @foreach($monthly_price_data as $num_month => $item)
                    <tr style="width:510px;display:inline-block;text-align:left;vertical-align:middle;line-height: 40px;font-size:14px;border:1px solid #e7e7e7;border-top:0;">
                        <td width="300px" style="display: inline-block;"><div style="padding-left: 10px;">Month No. {{ $num_month }}</div></td>
                        <td width="189px" style="display: inline-block;text-align:right;">฿ {{ (session()->has('customer')&&$item->member_price)?number_format($item->member_price,2):number_format($item->price,2) }}</td>
                    </tr>
                    @endforeach
                @endif
            @endif
        @endif

        @if(isset($weekly_price_date)&&$weekly_price_date)
            @php $border_top = (isset($monthly_price_date)&&$monthly_price_date)?'border-top:1px dashed #dfdfdf;':'';@endphp
            <tr style="width:500px;display:inline-block;vertical-align:middle;line-height: 46px;font-size:16px;">
                <td width="300px" style="text-align:left;">Rental Rate {{ $booking->week_rent }} Week{{ ($booking->week_rent>1)?'s':'' }}</td>
                <td width="200px" style="text-align:right;">฿ {{ number_format($weekly_price_date->week_price,2) }}</td>
            </tr>
            @if($booking->week_rent>1)
                @php $week_price_data = json_decode($weekly_price_date->week_price_data); @endphp
                @if(isset($week_price_data)&&$week_price_data)
                    <tr style="width:500px;background:#efefef;font-size:14px;display:inline-block;border:1px solid #e7e7e7;padding: 2px 5px;">
                        <td colspan="2" style="padding: 2px 5px;">Detail Rental Rate</td>
                    </tr>
                    @foreach($week_price_data as $num_week => $item)
                    <tr style="width:510px;display:inline-block;text-align:left;vertical-align:middle;line-height: 40px;font-size:14px;border:1px solid #e7e7e7;border-top:0;">
                        <td width="300px" style="display: inline-block;"><div style="padding-left: 10px;">Week No. {{ $num_week }}</div></td>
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
                <td width="300px" style="text-align:left;{{{ $border_top }}}">Rental Rate {{ $booking->day_rent }} Day{{ ($booking->day_rent>1)?'s':'' }} <?php /*<span style="font-size:12px;color: #f63;">{{ $booking->is_price_member?'(Member Price)':''}}</span>*/?></td>
                <td width="200px" style="text-align:right; {{{ $border_top }}}">฿ {{ number_format($total_daily_price,2) }}</td>
            </tr>
            @if($booking->day_rent>1)
                @if(isset($daily_price_date)&&$daily_price_date)
                    <tr style="width:500px;background:#efefef;font-size:14px;display:inline-block;border:1px solid #e7e7e7;padding: 2px 5px;">
                        <td colspan="2" style="padding: 2px 5px;">Detail Rental Rate</td>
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
            <td width="380px" style="border-top:1px dashed #dfdfdf">Drop-off Time Overdue Rate {{ ($booking->overtime_price>0)?$booking->overtime:0 }} Hour{{ ($booking->overtime>1)?'s':'' }} <span style="font-size:12px;color:#f63">(More than 4 hours, count as 1 day fine)</span></td>
            <td width="129px" style="text-align:right;border-top:1px dashed #dfdfdf">฿ {{ number_format($booking->overtime_price,2) }}</td>
        </tr>
        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height: 46px;font-size:16px">
            <td width="380px" style="border-top:1px dashed #dfdfdf">Out of business hours Rate <span style="font-size:12px;color:#f63">(08.00 - 20.00 น.)</span></td>
            <td width="129px" style="text-align:right;border-top:1px dashed #dfdfdf">฿ {{ number_format($total_ot_price,2) }}</td>
        </tr>
        @if($total_ot_price)
            <tr style="width:500px;background:#efefef;font-size:14px;display:inline-block;border:1px solid #e7e7e7;padding: 2px 5px;">
                <td colspan="2" style="padding: 2px 5px;">Detail Out of business hours Rate</td>
            </tr>
            @if($booking->pickup_ot)
                @php
                    $pickup_ot_text = '';
                    if((strtotime($booking->pickup_time)>=strtotime('06:00'))&&(strtotime($booking->pickup_time)<=strtotime('07:30')))
                    {
                        $pickup_ot_text = 'Pick-up : Out of business hours rate between 06.00 a.m. - 08.00 a.m.';
                    }
                    else
                    if((strtotime($booking->pickup_time)>=strtotime('20:30'))&&(strtotime($booking->pickup_time)<=strtotime('23:30')))
                    {
                        $pickup_ot_text = 'Pick-up : Out of business hours rate between 20.00 p.m. - 23.59 p.m.';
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
                if((strtotime($booking->return_time)>=strtotime('06:00'))&&(strtotime($booking->return_time)<=strtotime('07:30')))
                {
                    $return_ot_text = 'Drop-off : Out of business hours rate between 06.00 a.m. - 08.00 a.m.';
                }
                else
                if((strtotime($booking->return_time)>=strtotime('20:30'))&&(strtotime($booking->return_time)<=strtotime('23:30')))
                {
                    $return_ot_text = 'Drop-off : Out of business hours rate between 20.00 p.m. - 23.59 p.m.';
                }
                @endphp
            <tr style="width:510px;display:inline-block;text-align:left;vertical-align:middle;line-height: 40px;font-size:14px;border:1px solid #e7e7e7;border-top:0;">
                <td width="300px" style="display: inline-block;"><div style="padding-left: 10px;">{{ $return_ot_text }}</div></td>
                <td width="189px" style="display: inline-block;text-align:right;">฿ {{ number_format($booking->return_ot,2) }}</td>
            </tr>
            @endif
        @endif
        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height: 46px;font-size:16px">
            <td width="380px" style="border-top:1px dashed #dfdfdf">Return car fee at different branches</td>
            <td width="129px" style="text-align:right;border-top:1px dashed #dfdfdf">฿ {{ number_format($booking->return_other_branch_price,2) }}</td>
        </tr>
        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height: 46px;font-size:16px">
            <td width="380px" style="border-top:1px dashed #dfdfdf">Delivery Fee Rate</td>
            <td width="129px" style="text-align:right;border-top:1px dashed #dfdfdf">฿ {{ number_format($total_location_carfee,2) }}</td>
        </tr>
        @if($total_location_carfee)
            <tr style="width:500px;background:#efefef;font-size:14px;display:inline-block;border:1px solid #e7e7e7;padding: 2px 5px;">
                <td colspan="2" style="padding: 2px 5px;">Detail Delivery Fee Rate</td>
            </tr>
            <tr style="width:510px;display:inline-block;text-align:left;vertical-align:middle;line-height: 40px;font-size:14px;border:1px solid #e7e7e7;border-top:0;">
                <td width="300px" style="display: inline-block;"><div style="padding-left: 10px;">Pick-up Delivery Fee Rate</div></td>
                <td width="189px" style="display: inline-block;text-align:right;">฿ {{ number_format($booking->pickup_carfee,2) }}</td>
            </tr>
            <tr style="width:510px;display:inline-block;text-align:left;vertical-align:middle;line-height: 40px;font-size:14px;border:1px solid #e7e7e7;border-top:0;">
                <td width="300px" style="display: inline-block;"><div style="padding-left: 10px;">Drop-off Delivery Fee Rate</div></td>
                <td width="189px" style="display: inline-block;text-align:right;">฿ {{ number_format($booking->return_carfee,2) }}</td>
            </tr>
        @endif

        <tr style="width:100%;display:inline-block;margin-top:10px;text-align:left;">
            <td colspan="3" style="border:0;width: 100%;max-width: 500px;display:inline-block;">
                <p style="font-size:18px;color:#f63;margin-top:10px"><b>Accessories</b></p>
            </td>
        </tr>
        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height: 46px;font-size:16px">
            <td width="300px">BABY SEAT <span style="color:#f63;font-size:14px">{{ $baby_seat->baby_seat_no?'('.$baby_seat->baby_seat_no.' each)':'' }}</span></td>
            <td width="200px" style="text-align:right">฿ {{ number_format((int)$baby_seat->baby_seat_price,2) }}</td>
        </tr>
        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height: 46px;font-size:16px">
            <td width="300px" style="border-top:1px dashed #dfdfdf">SLDW Insurance</td>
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
            <td width="300px" style="border-top:1px dashed #dfdfdf">TAX 7%</td>
            <td width="200px" style="text-align:right;border-top:1px dashed #dfdfdf">฿ {{ number_format($booking->vat,2) }}</td>
        </tr>
        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height: 46px;font-size:16px">
            <td width="300px" style="border-top:1px dashed #dfdfdf">Insurance Deposit</td>
            <td width="200px" style="text-align:right;border-top:1px dashed #dfdfdf">฿ {{ number_format($booking->damage_insurance_price,2) }}</td>
        </tr>
        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height: 46px;">
            <td colspan="2" style="font-size:12px;color:#f63;margin-top:5px;">Pay on the day of rental car and will be refunded at the end of the rental.</td>
        </tr>
        <tr style="width:500px;display:inline-block;text-align:left;vertical-align:middle;line-height:60px;font-size:20px">
            <td width="300px" style="border-top:5px double #b0b0b0"><b style="color:#f63">Total Price <span style="font-size:12px;color:#000;font-weight:normal;">(Net price without additional)</span></b></td>
            <td width="200px" style="text-align:right;border-top:5px double #b0b0b0;color:#f63"><b>฿ {{ number_format($booking->total_price,2) }}</b></td>
        </tr>

        <tr style="width:100%;display:inline-block;text-align:center;padding:0px 0 20px 0;">
            <td style="display:inline-block;text-align:center;width:100%;max-width:500px;">
                <p style="width:96%;font-size:22px;display:inline-block;background: linear-gradient(to right bottom, #f15a21, #f75433, #fb4e42, #fe4951, #ff465f);border-radius: 4px;padding:10px;text-align:center; color:white;">The staff will contact you back within 15 minutes during business hours (8:00 a.m. - 20:00 p.m.)</p>
                <hr style="width:100%;border:1px solid white;">
                <div style="width: 150px;height: 5px;border-radius: 20px;background: linear-gradient(to right bottom, #f15a21, #f75433, #fb4e42, #fe4951, #ff465f);display: inline-block;margin: 10px 0;"></div>
                <h4 style="margin-top:10px;font-size:20px;">Contact us</h4>
                <p style="font-size:16px;">Customer Service call us : 084-515-3939 <br> (Operating Hours (Everyday) 8:00 a.m. - 20:00 p.m.)</p>
                <p style="font-size:16px;width:100%;display:block;">Bliss Asset Corporation Company Limited <br>  703 Ratchada Suite Building, Wong Sawang Road, Wong Sawang Subdistrict, Bang Sue District, Bangkok 10800</p>
                <p style="margin:30px 0px 0px 0px;">
                  <a href="https://www.facebook.com/luvdrive/" target="_blank"><img src="https://www.luvdrive.com/public/assets/images/icon/facebook-footer.png" alt="" width="30px;"></a>
                  <a href="https://www.instagram.com/luvdrivecarrent/" target="_blank"><img src="https://www.luvdrive.com/public/assets/images/icon/ig-footer.png" alt="" width="30px;"></a>
                  <a href="https://line.me/R/ti/p/@Luvdrive?from=page" target="_blank"><img src="https://www.luvdrive.com/public/assets/images/icon/line-footer.png" alt="" width="30px;"></a>
                </p>
                <p style="font-size:14px;margin:0px; padding-bottom:15px">This email was sent from an automated system. please do not reply</p>
            </td>
        </tr>
    </tbody>
</table>


