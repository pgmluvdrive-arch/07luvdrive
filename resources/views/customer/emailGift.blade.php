<table cellpadding="0" cellspecing="0" style="width:100%;font-family:'Sans-Serif','Prompt';text-align: center;border-spacing: 0px;font-size: 15px;">
    <tbody style="text-align:center;max-width:800px;display:inline-block;border: 1px solid #ff6633;padding: 30px 20px 0 20px;border-radius: 30px 30px 10px 10px;">
        <tr>
            <td colspan="2"><img src="{{ url('public/assets/images/logo-luvdrive-new.png') }}" style="margin-bottom:15px; text-align: center;width: 300px;"></td>
        </tr>
        <tr>
            <td colspan="2" style="text-align:left;">เรียนคุณ {{ $data_email['customer']['name'] }} {{ $data_email['customer']['lastname'] }}</td>
        </tr>
        <tr>
            <td colspan="2" style="text-align:left;padding-top: 15px;">ขอบคุณสำหรับการแลก {{ $data_email['reward']->reward_title }} บริษัทจะจัดส่งสินค้าให้ท่านภายใน 3-7 วันทำการ</td>
        </tr>
        <tr>
            <td colspan="2" style="text-align:left;font-weight: 500;color: #ff3400;padding-top: 15px;">รายละเอียดการแลกสินค้า</td>
        </tr>
        <tr>
            <td width="200px" style="text-align:left;"><img src="{{ url('public/'.$data_email['reward']->reward_file) }}" style="width:100%"></td>
            <td style="text-align:left;">หมายเลขคำสั่งแลก : {{ $data_email['booking_code'] }}<br>
                วันที่แลก : {{ $data_email['add_datetime'] }}<br>
                จำนวน : 1 อัน<br>
                คะแนนที่ใช้แลก : {{ $data_email['reward']->reward_minimum_point }} คะแนน
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align:center;border-top:1px dashed #dfdfdf;padding:15px 0;">
                <h4 style="color: #ff3400;">ศูนย์ช่วยเหลือ/Customer Services</h4>
                <p>ฝ่ายลูกค้าสัมพันธ์ โทร.084-515-3939<br> เปิดทำการทุกวัน 08.00 น. - 20.00 น.</p>
                <p>Customer Services Call : +6691-545-3939<br>Open 08.00 AM - 08.00 PM</p>
                <p style="margin:30px 0px 0px 0px;">
                  <a href="https://www.facebook.com/luvdrive/" target="_blank"><img src="https://www.luvdrive.com/public/assets/images/icon/facebook-footer.png" alt="" width="30px;"></a>
                  <a href="https://www.instagram.com/luvdrivecarrent/" target="_blank"><img src="https://www.luvdrive.com/public/assets/images/icon/ig-footer.png" alt="" width="30px;"></a>
                  <a href="https://line.me/R/ti/p/@Luvdrive?from=page" target="_blank"><img src="https://www.luvdrive.com/public/assets/images/icon/line-footer.png" alt="" width="30px;"></a>
                </p>
                <p style="padding:15px 0;">อีเมลฉบับนี้ส่งจากระบบอัตโนมัติ กรุณาอย่าตอบกลับ<br>This email is sent by an automated system. Please do not reply.</p>
            </td>
        </tr>
    </tbody>
</table>
