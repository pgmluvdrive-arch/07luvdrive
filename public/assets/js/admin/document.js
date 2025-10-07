$(function(){
    if($('#id_company').length)
    {
        $('#id_company').change(function(){
            let id_company = $(this).val();
            $.ajax({
                type:'post',
                dataType:'json',
                url: baseUrl+'/company/company-info/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_company:id_company},
                success: function( res ) {
                    if(res.success==1)
                    {
                        $('#company_no_address').val(res.company.company_no_address);
                        $('#company_moo').val(res.company.company_moo);
                        $('#company_place').val(res.company.company_place);
                        $('#company_soi').val(res.company.company_soi);
                        $('#company_road').val(res.company.company_road);
                        $('#company_province').val(res.company.company_province).trigger('change');
                        $('#company_amphur').val(res.company.company_amphur).trigger('change');
                        $('#company_district').val(res.company.company_district).trigger('change');
                        $('#company_postcode').val(res.company.company_postcode);
                    }
                }
            });
        });
    }

    if($('#id_employee').length)
    {
        $('#id_employee').change(function(){
            let id_employee = $(this).val();
            $.ajax({
                type:'post',
                dataType:'json',
                url: baseUrl+'/employee/employee-info/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_employee:id_employee},
                success: function( res ) {
                    if(res.success==1)
                    {
                        var isValidJSON = true;
                        try { JSON.parse(res.employee.parent_address_info) } catch { isValidJSON = false }
                        var parent_address_info = (isValidJSON)?JSON.parse(res.employee.parent_address_info):''; 
                        
                        dob = new Date(res.employee.birthday);
                        var today = new Date();
                        var age = Math.floor((today-dob) / (365.25 * 24 * 60 * 60 * 1000));

                        $('#name_th').val(res.employee.name_th);
                        $('#lastname_th').val(res.employee.lastname_th);
                        $('#age').val(age);
                        $('#ethnicity').val(res.employee.ethnicity);
                        $('#nationality').val(res.employee.nationality);
                        $('#address_no').val(parent_address_info.address_no);
                        $('#address_moo').val(parent_address_info.address_moo);
                        $('#address_place').val(parent_address_info.buliding);
                        $('#address_soi').val(parent_address_info.soi);
                        $('#address_road').val(parent_address_info.road);
                        $('#province').val(parent_address_info.province).trigger('change');
                        $('#amphur').val(parent_address_info.amphur).trigger('change');
                        $('#district').val(parent_address_info.tumbon).trigger('change');
                        $('#postcode').val(parent_address_info.postcode);
                    }
                }
            });
        });
    }

    if($('#company_province').length)
    {
        $('body').AutoProvince({
            PROVINCE: '#company_province', //  select สำหรับรายชื่อจังหวัด
            AMPHUR: '#company_amphur', //  select สำหรับรายชื่ออำเภอ
            DISTRICT: '#company_district', //  select สำหรับรายชื่อตำบล
            POSTCODE: '#company_postcode', //  input field สำหรับรายชื่อรหัสไปรษณีย์
            //GEOGRAPHY: '#geography', // input field แสดงภาค
            CURRENT_PROVINCE: $('#company_province').data('id_province'), //  แสดงค่าเริ่มต้น ใส่ไอดีจังหวัดที่เคยเลือกไว้
            CURRENT_AMPHUR: $('#company_amphur').data('id_amphur'), // แสดงค่าเริ่มต้น  ใส่ไอดีอำเภอที่เคยเลือกไว้
            CURRENT_DISTRICT: $('#company_district').data('id_district'), // แสดงค่าเริ่มต้น  ใส่ไอดีตำบลที่เคยเลือกไว้
            arrangeByName: true // กำหนดให้เรียงตามตัวอักษร ลำดับจังหวัด
        });
    }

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
});