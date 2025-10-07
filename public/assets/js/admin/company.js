$(function(){
    $('select').select2({ 
        theme: 'bootstrap4',
        width: '100%',
        allowClear: true,
      });
    
    if($('.btn-delete-image').length)
    {
        $('.btn-delete-image').click(function(){
            if (!confirm("ต้องการลบภาพใช่หรือไม่"))
              return false;
        });
    }

    if($('.choose_file').length)
    {
        var applyFiles = function() {
            if (this.files.length <= 0) {
                $('.choosen_image').html('<i class="fas fa-upload" aria-hidden="true"></i> เลือกไฟล์');
            } 
            else
            {
                $('.choosen_image').empty();

                for (var i = 0; i < this.files.length; ++i) {
                    $('.choosen_image').append($('<li style="list-style: none;">').html(this.files[i].name));
                }
            }
        }

        $('.choose_file').each(function() {
            applyFiles.call(this);
        }).change(function() {
            applyFiles.call(this);
        });
    }
  
    if($("#id_company").length)
    {
        $("#id_company").change(function(){
            var id_company = $(this).val();
            
            $('#id_department').prop("disabled", false);

            $('#id_sub_department').prop("disabled", true);
            $('#id_sub_department').empty();
            $('#id_sub_department').append($('<option>', { 
                value: '',
                text : 'เลือกแผนก'
            }));

            $('#id_position').prop("disabled", true);
            $('#id_position').empty();
            $('#id_position').append($('<option>', { 
                value: '',
                text : 'เลือกตำแหน่ง'
            }));

            $.ajax({
                type: 'post',
                url: baseUrl+'/get_department/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_company:id_company},
                success: function(res){
                    $('#id_department').empty();
                    $('#id_department').append($('<option>', { 
                            value: '',
                            text : 'เลือกฝ่าย'
                    }));
                    $.each(res.department , function(i, v) { 
                        $('#id_department').append($('<option>', { 
                            value: v.id_department,
                            text : v.department_name
                        }));
                    });
                }
            }); 
        });
    }

    if($("#id_department").length)
    {
        $("#id_department").change(function(){
            var id_department = $(this).val();
            var id_company = $('#id_company').val();
            
            $('#id_sub_department').prop("disabled", false);

            $('#id_position').prop("disabled", true);
            $('#id_position').empty();
            $('#id_position').append($('<option>', { 
                value: '',
                text : 'เลือกตำแหน่ง'
            }));

            $.ajax({
                type: 'post',
                url: baseUrl+'/get_sub_department/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_company:id_company, id_department:id_department, },
                success: function(res){
                    $('#id_sub_department').empty();
                    $('#id_sub_department').append($('<option>', { 
                            value: '',
                            text : 'เลือกแผนก'
                    }));
                    $.each(res.sub_department , function(i, v) { 
                        $('#id_sub_department').append($('<option>', { 
                            value: v.id_sub_department,
                            text : v.sub_department_name
                        }));
                    });
                }
            }); 
        });
    }

    if($("#id_sub_department").length)
    {
        $("#id_sub_department").change(function(){
            var id_sub_department = $(this).val();
            var id_company = $('#id_company').val();
            var id_department = $('#id_department').val();
            
            $('#id_position').prop("disabled", false);

            $.ajax({
                type: 'post',
                url: baseUrl+'/get_position/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_company:id_company, id_department:id_department, id_sub_department:id_sub_department},
                success: function(res){
                    $('#id_position').empty();
                    $('#id_position').append($('<option>', { 
                            value: '',
                            text : 'เลือกตำแหน่ง'
                    }));
                    $.each(res.position , function(i, v) { 
                        $('#id_position').append($('<option>', { 
                            value: v.id_position,
                            text : v.position_name
                        }));
                    });
                }
            }); 
        });
    }

    if($('#parent_province').length)
    {
        $('body').AutoProvince({
            PROVINCE: '#parent_province', //  select สำหรับรายชื่อจังหวัด
            AMPHUR: '#parent_amphur', //  select สำหรับรายชื่ออำเภอ
            DISTRICT: '#parent_tumbon', //  select สำหรับรายชื่อตำบล
            POSTCODE: '#parent_postcode', //  input field สำหรับรายชื่อรหัสไปรษณีย์
            //GEOGRAPHY: '#geography', // input field แสดงภาค
            CURRENT_PROVINCE: $('#parent_province').data('id_province'), //  แสดงค่าเริ่มต้น ใส่ไอดีจังหวัดที่เคยเลือกไว้
            CURRENT_AMPHUR: $('#parent_amphur').data('id_amphur'), // แสดงค่าเริ่มต้น  ใส่ไอดีอำเภอที่เคยเลือกไว้
            CURRENT_DISTRICT: $('#parent_tumbon').data('id_district'), // แสดงค่าเริ่มต้น  ใส่ไอดีตำบลที่เคยเลือกไว้
            arrangeByName: true // กำหนดให้เรียงตามตัวอักษร ลำดับจังหวัด
        });
    }

    if($('#registration_province').length)
    {
        $('body').AutoProvince({
            PROVINCE: '#registration_province', //  select สำหรับรายชื่อจังหวัด
            AMPHUR: '#registration_amphur', //  select สำหรับรายชื่ออำเภอ
            DISTRICT: '#registration_tumbon', //  select สำหรับรายชื่อตำบล
            POSTCODE: '#registration_postcode', //  input field สำหรับรายชื่อรหัสไปรษณีย์
            //GEOGRAPHY: '#geography', // input field แสดงภาค
            CURRENT_PROVINCE: $('#registration_province').data('id_province'), //  แสดงค่าเริ่มต้น ใส่ไอดีจังหวัดที่เคยเลือกไว้
            CURRENT_AMPHUR: $('#registration_amphur').data('id_amphur'), // แสดงค่าเริ่มต้น  ใส่ไอดีอำเภอที่เคยเลือกไว้
            CURRENT_DISTRICT: $('#registration_tumbon').data('id_district'), // แสดงค่าเริ่มต้น  ใส่ไอดีตำบลที่เคยเลือกไว้
            arrangeByName: true // กำหนดให้เรียงตามตัวอักษร ลำดับจังหวัด
        });
    }

    if($('.btn-edit-company').length)
    {
        $('.btn-edit-company').click(function(){
            var id_company = $(this).data('id_company');
            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-company/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_company:id_company},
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

    if($('.btn-edit-department').length)
    {
        $('.btn-edit-department').click(function(){
            var id_company = $(this).data('id_company');
            var id_department = $(this).data('id_department');

            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-department/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_company:id_company, id_department:id_department},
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

    if($('.btn-edit-sub-department').length)
    {
        $('.btn-edit-sub-department').click(function(){
            var id_company = $(this).data('id_company');
            var id_department = $(this).data('id_department');
            var id_sub_department = $(this).data('id_sub_department');

            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-sub-department/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_company:id_company, id_department:id_department, id_sub_department:id_sub_department},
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

    if($('.btn-edit-position').length)
    {
        $('.btn-edit-position').click(function(){
            var id_company = $(this).data('id_company');
            var id_department = $(this).data('id_department');
            var id_sub_department = $(this).data('id_sub_department');
            var id_position = $(this).data('id_position');

            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-position/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_company:id_company, id_department:id_department, id_sub_department:id_sub_department, id_position:id_position},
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

    if($('#daterange_start_date_trial_work').length)
    {
        $('#daterange_start_date_trial_work').daterangepicker({
            opens: 'left',
            showDropdowns: true,
            singleDatePicker : true,
            autoUpdateInput: false,
            locale: {
                format: 'DD/MM/YYYY',
                cancelLabel: 'Clear'
            }
        }, function(start, end, label) {
            $('#daterange_start_date_trial_work').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY'));
            }); 

            $('#start_date_trial_work').val(start.format('YYYY-MM-DD'));
        });  
    }

    if($('#daterange_end_date_trial_work').length)
    {
        $('#daterange_end_date_trial_work').daterangepicker({
            opens: 'left',
            showDropdowns: true,
            singleDatePicker : true,
            autoUpdateInput: false,
            locale: {
                format: 'DD/MM/YYYY',
                cancelLabel: 'Clear'
            }
        }, function(start, end, label) {
            $('#daterange_end_date_trial_work').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY'));
            }); 

            $('#end_date_trial_work').val(start.format('YYYY-MM-DD'));
        });  
    }

    if($('#daterange_date_recruitment').length)
    {
        $('#daterange_date_recruitment').daterangepicker({
            opens: 'left',
            showDropdowns: true,
            singleDatePicker : true,
            autoUpdateInput: false,
            locale: {
                format: 'DD/MM/YYYY',
                cancelLabel: 'Clear'
            }
        }, function(start, end, label) {
            $('#daterange_date_recruitment').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY'));
            }); 

            $('#date_recruitment').val(start.format('YYYY-MM-DD'));
        });  
    }

    if($('#daterange_date_resign').length)
    {
        $('#daterange_date_resign').daterangepicker({
            opens: 'left',
            showDropdowns: true,
            singleDatePicker : true,
            autoUpdateInput: false,
            locale: {
                format: 'DD/MM/YYYY',
                cancelLabel: 'Clear'
            }
        }, function(start, end, label) {
            $('#daterange_date_resign').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY'));
            }); 

            $('#start_date_resign').val(start.format('YYYY-MM-DD'));
        });
    }

    if($('#daterange_employee_birthday').length)
    {
        $('#daterange_employee_birthday').daterangepicker({
            opens: 'left',
            showDropdowns: true,
            singleDatePicker : true,
            autoUpdateInput: false,
            locale: {
                format: 'DD/MM/YYYY',
                cancelLabel: 'Clear'
            }
        }, function(start, end, label) {
            $('#daterange_employee_birthday').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY'));
            }); 

            $('#birthday').val(start.format('YYYY-MM-DD'));
        });
    }

    if($('#daterange_date_issue').length)
    {
        $('#daterange_date_issue').daterangepicker({
            opens: 'left',
            showDropdowns: true,
            singleDatePicker : true,
            autoUpdateInput: false,
            locale: {
                format: 'DD/MM/YYYY',
                cancelLabel: 'Clear'
            }
        }, function(start, end, label) {
            $('#daterange_date_issue').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY'));
            });

            $('#date_issue').val(start.format('YYYY-MM-DD'));
        });
    }

    if($('#daterange_expiry_date').length)
    {
        $('#daterange_expiry_date').daterangepicker({
            opens: 'left',
            showDropdowns: true,
            singleDatePicker : true,
            autoUpdateInput: false,
            locale: {
                format: 'DD/MM/YYYY',
                cancelLabel: 'Clear'
            }
        }, function(start, end, label) {
            $('#daterange_expiry_date').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY'));
            });

            $('#expiry_date').val(start.format('YYYY-MM-DD'));
        });
    }

    if($('.btn-edit-online-vacation').length)
    {
        $('.btn-edit-online-vacation').click(function(){
            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-edit-online-vacation/'+lang+'/'+id_branch,
                data: {'_token': csrf},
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

    if($('.btn-approve').length)
    {
        $('.btn-approve').click(function(){
            var id_online_vacation = $(this).data('id_online_vacation');
            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-approve-online-vacation/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_online_vacation:id_online_vacation},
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

    if($('#daterange_search').length)
    {
        var start = ($('#search_start_date').val())?moment($('#search_start_date').val()):moment();
        var end = ($('#search_end_date').val())?moment($('#search_end_date').val()):moment().add('days', 30);

        $('#daterange_search').daterangepicker({
            opens: 'left',
            showDropdowns: true,
            startDate: start,
            endDate: end,
            locale: {
                format: 'DD/MM/YYYY',
                cancelLabel: 'Clear'
            }
        }, function(start, end, label) {
            $('#daterange_search').val(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
            
            $('#search_start_date').val(start.format('YYYY-MM-DD'));
            $('#search_end_date').val(end.format('YYYY-MM-DD'));
        });
    }

    if($('.btn_contact_person').length)
    {
        $('.btn_contact_person').click(function(){
            var id_employee_info = $(this).data('id_employee_info');
            var id_contact_person = $(this).data('id_contact_person');

            if(id_employee_info)
            {
                $.ajax({
                    type: 'post',
                    url: baseUrl+'/modal-contact-person/'+lang+'/'+id_branch,
                    data: {'_token': csrf, id_employee_info:id_employee_info, id_contact_person:id_contact_person},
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
            }
            else
                notify_message('กรุณาบันทึกข้อมูลก่อนค่ะ', '0');
        });
    }

    if($('.btn-employee-document').length)
    {
        $('.btn-employee-document').click(function(){
            var id_employee_info = $(this).data('id_employee_info');
            var id_contact_person = $(this).data('id_contact_person');

            if(id_employee_info)
            {
                $.ajax({
                    type: 'post',
                    url: baseUrl+'/modal-upload-document/'+lang+'/'+id_branch,
                    data: {'_token': csrf, id_employee_info:id_employee_info, id_contact_person:id_contact_person},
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
            }
            else
                notify_message('กรุณาบันทึกข้อมูลก่อนค่ะ', '0');
        });
    }

    if($('.btn-export-employee').length)
    {
        $('.btn-export-employee').click(function(){
            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-export-employee/'+lang+'/'+id_branch,
                data: {'_token': csrf},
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

    if($('.btn-edit-user').length)
    {
        $('.btn-edit-user').click(function(){
            var id_employee_info = $(this).data('id_employee_info');
            var id_admin = $(this).data('id_admin');
            var current_url = $(location).attr('href');

            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-edit-profile/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_employee_info:id_employee_info, id_admin:id_admin, current_url:current_url},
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

    if($('.btn-setting-vacation').length)
    {
        $('.btn-setting-vacation').click(function(){
            var vacation_year = $(this).data('vacation_year');
            var id_employee_info = $(this).data('id_employee_info');
            var current_url = $(location).attr('href');

            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-setting-vacation/'+lang+'/'+id_branch,
                data: {'_token': csrf, vacation_year:vacation_year, id_employee_info:id_employee_info, current_url:current_url},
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

    if($('.btn-setting-vacation-type').length)
    {
        $('.btn-setting-vacation-type').click(function(){
            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-setting-vacation-type/'+lang+'/'+id_branch,
                data: {'_token': csrf},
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