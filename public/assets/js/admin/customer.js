$(function(){
    if($('#province').length)
    {
        $('body').AutoProvince({
            PROVINCE: '#province', //  select สำหรับรายชื่อจังหวัด
            AMPHUR: '#amphur', //  select สำหรับรายชื่ออำเภอ
            DISTRICT: '#district', //  select สำหรับรายชื่อตำบล
            POSTCODE: '#postcode', //  input field สำหรับรายชื่อรหัสไปรษณีย์
            //GEOGRAPHY: '#geography', // input field แสดงภาค
            CURRENT_PROVINCE: $('#province').data('id_province'), //  แสดงค่าเริ่มต้น ใส่ไอดีจังหวัดที่เคยเลือกไว้
            CURRENT_AMPHUR: $('#amphur').data('id_amphur'), // แสดงค่าเริ่มต้น  ใส่ไอดีอำเภอที่เคยเลือกไว้
            CURRENT_DISTRICT: $('#district').data('id_district'), // แสดงค่าเริ่มต้น  ใส่ไอดีตำบลที่เคยเลือกไว้
            arrangeByName: true // กำหนดให้เรียงตามตัวอักษร ลำดับจังหวัด
        });
    }

    if($('#tax_province').length)
    {
        $('body').AutoProvince({
            PROVINCE: '#tax_province', //  select สำหรับรายชื่อจังหวัด
            AMPHUR: '#tax_amphur', //  select สำหรับรายชื่ออำเภอ
            DISTRICT: '#tax_district', //  select สำหรับรายชื่อตำบล
            POSTCODE: '#tax_postcode', //  input field สำหรับรายชื่อรหัสไปรษณีย์
            //GEOGRAPHY: '#geography', // input field แสดงภาค
            CURRENT_PROVINCE: $('#tax_province').data('id_province'), //  แสดงค่าเริ่มต้น ใส่ไอดีจังหวัดที่เคยเลือกไว้
            CURRENT_AMPHUR: $('#tax_amphur').data('id_amphur'), // แสดงค่าเริ่มต้น  ใส่ไอดีอำเภอที่เคยเลือกไว้
            CURRENT_DISTRICT: $('#tax_district').data('id_district'), // แสดงค่าเริ่มต้น  ใส่ไอดีตำบลที่เคยเลือกไว้
            arrangeByName: true // กำหนดให้เรียงตามตัวอักษร ลำดับจังหวัด
        });
    }
    
    if($('.address_outbound').length)
    {
        $('.address_outbound').click(function(){
            if($(this).is(':checked'))
            {
                $('.birthday').prop('required', false);
                $('.show-inbound').hide();
                $('#address_no').prop('required', false);
                $('#province').prop('required', false);
                $('#amphur').prop('required', false);
                $('#district').prop('required', false);
                $('#postcode').prop('required', false);
            }
            else
            {
                $('.birthday').prop('required', true);
                $('.show-inbound').show();
                $('#address_no').prop('required', true);
                $('#province').prop('required', true);
                $('#amphur').prop('required', true);
                $('#district').prop('required', true);
                $('#postcode').prop('required', true);
            }
        });
    }
    
    if($('.btn-block-user').length)
    {
        $('.btn-block-user').click(function(){
            var id_customer = $(this).data('id_customer');
            var search_customer = $(this).data('search_customer');
            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-block-customer/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_customer:id_customer, search_customer:search_customer},
                beforeSend: function(){
                    $('.box-loading').show().html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5></div>');
                },
                success: function(res){
                    $('.box-loading').hide();
                    $('#modal-data').html( res );
                    $('#modal-data .modal').modal({backdrop: 'static',keyboard: false});
                    $('.overlay').hide();

                    $(".modal").on("shown.bs.modal", function () {
                        if ($(".modal-backdrop").length > 1) {
                            $(".modal-backdrop").not(':first').remove();
                        }
                    });
                }
            });
        });
    }

    if($('.btn-confirm-delivery').length)
    {
        $('.btn-confirm-delivery').click(function(){
            var id_booking = $(this).data('id_booking');
            var booking_code = $(this).data('booking_code');

            $.ajax({
                type: 'post',
                url: baseUrl+'/exchange-gift/modal-confirm-delivery/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_branch:id_branch, id_booking:id_booking, booking_code:booking_code},
                success: function(res){
                    $('#modal-data').html( res );
                    $('#modal-data .modal').modal({backdrop: 'static',keyboard: false});
                    $('.overlay').hide();

                    $(".modal").on("shown.bs.modal", function () {
                        if ($(".modal-backdrop").length > 1) {
                            $(".modal-backdrop").not(':first').remove();
                        }
                    });
                }
            });
        });
    }
});