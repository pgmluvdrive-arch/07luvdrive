$(function(){
    if($('.choose_file').length)
    {
        //upload file
        var applyFiles = function() {
            var upload_type = $(this).data('upload_type');
            if (this.files.length <= 0) {
                  $('.choosen_slip').html('<i class="fas fa-upload" aria-hidden="true"></i> เลือกไฟล์');
            } else {
                $('.choosen_'+upload_type).empty();
                
                for (var i = 0; i < this.files.length; ++i) {
                    $('.choosen_'+upload_type).append($('<li style="list-style: none;">').html(this.files[i].name));
                }
            }
        }

        $('.choose_file').each(function() {
            applyFiles.call(this);
        }).change(function() {
            applyFiles.call(this);
        });
    }

    /*if($('.btn-export-appointment').length)
    {
        $('.btn-export-appointment').click(function()
        {
            $(this).val(1);

            $('#frm-search-appointment').submit(); 
        });
    }*/

    if($('#daterange_expense_date').length)
    {
        $('#daterange_expense_date').daterangepicker({
            opens: 'left',
            showDropdowns: true,
            singleDatePicker : true,
            autoUpdateInput: false,
            locale: {
                format: 'DD/MM/YYYY',
                cancelLabel: 'Clear'
            }
        }, function(start, end, label) {
            $('#daterange_expense_date').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY'));
            }); 

            $('#expense_date').val(start.format('YYYY-MM-DD'));
        });
    }

    if($('#expense_list').length)
    {
        $('#expense_list').change(function(){
            var id_expense_list = $(this).val();

            if((id_expense_list==-1)||(id_expense_list==4))
            {
                $('.show_expense_list_other').show();
                $('.expense_list_other').prop('required', true);
                $('.show_travel_cost').hide();
                $('.travel_start').prop('required', false);
                $('.travel_end').prop('required', false);
                $('.vehicle_used').prop('required', false);
                $('.driver_delivery_type').prop('required', false);
                $('.show_money').show();
            }
            else
            {
                if(id_expense_list==2)
                {
                    $('.show_money').hide();
                    $('.show_travel_cost').show();
                    $('.travel_start').prop('required', true);
                    $('.travel_end').prop('required', true);
                    $('.vehicle_used').prop('required', true);
                    $('.driver_delivery_type').prop('required', true);
                }
                else
                {
                    $('.show_money').show();
                    $('.show_travel_cost').hide();
                    $('.travel_start').prop('required', false);
                    $('.travel_end').prop('required', false);
                    $('.vehicle_used').prop('required', false);
                    $('.driver_delivery_type').prop('required', false);
                }

                $('.show_expense_list_other').hide();
                $('.expense_list_other').prop('required', false);
            }
        });
    }

    if($('#reportrange span').length)
    {
        var start = ($('#select_start_booking_date').val())?moment($('#select_start_booking_date').val()):moment();
        var end = ($('#select_end_booking_date').val())?moment($('#select_end_booking_date').val()):moment().add('days', 30);
        $('#reportrange span').html(start.format('D MMM YYYY'));
        
        $('#reportrange').daterangepicker({
            singleDatePicker: true,
            startDate: start,
            autoApply: true,
        }, function(start) {
            $('#reportrange span').html(start.format('D MMM YYYY'));
            $('#select_start_booking_date').val(start.format('YYYY-MM-DD'));
            $('#select_end_booking_date').val(start.format('YYYY-MM-DD'));
        });
    }

    if($('#daterange_search_driver').length)
    {
        var start = ($('#search_start_date').val())?moment($('#search_start_date').val()):moment();
        var end = ($('#search_end_date').val())?moment($('#search_end_date').val()):moment().add('days', 30);

        $('#daterange_search_driver').daterangepicker({
            opens: 'left',
            showDropdowns: true,
            startDate: start,
            //endDate: start,
            singleDatePicker: true,
            autoApply: true,
            locale: {
                format: 'DD/MM/YYYY',
                cancelLabel: 'Clear'
            }
        }, function(start, end, label) {
            $('#daterange_search_driver').val(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
            
            $('#search_start_date').val(start.format('YYYY-MM-DD 00:00:00'));
            $('#search_end_date').val(end.format('YYYY-MM-DD 23:59:59'));
        });
    }

    if($('#daterange_search').length)
    {
        var start = ($('#search_start_date').val())?moment($('#search_start_date').val()):moment();
        var end = ($('#search_end_date').val())?moment($('#search_end_date').val()):moment().add('days', 30);

        $('#daterange_search').daterangepicker({
            opens: 'right',
            showDropdowns: true,
            startDate: start,
            endDate: end,
            locale: {
                format: 'DD/MM/YYYY',
                cancelLabel: 'Clear'
            },
            ranges: {
                '30 วันที่ผ่านมา': [moment().subtract(30, 'days'), moment()],
                'เดือนปัจจุบัน': [moment().startOf('month'), moment().endOf('month')],
                'เดือนที่ผ่านมา': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            },
        }, function(start, end, label) {
            $('#daterange_search').val(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
            
            $('#search_start_date').val(start.format('YYYY-MM-DD 00:00:00'));
            $('#search_end_date').val(end.format('YYYY-MM-DD 23:59:59'));
        });
    }
    
    if($('.btn-upload-slip').length)
    {
        $('.btn-upload-slip').click(function(){
            var id_booking = $(this).data('id_booking');
            var booking_code = $(this).data('booking_code');

            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-upload-slip/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_booking:id_booking, booking_code:booking_code},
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
    if($('.btn-upload-image-driver').length)
    {
        $('.btn-upload-image-driver').click(function(){
            var id_booking = $(this).data('id_booking');
            var booking_code = $(this).data('booking_code');
            var car_delivery = $(this).data('car_delivery');
            var id_car_delivery = $(this).data('id_car_delivery');
            var id_driver_send_car = $(this).data('id_driver_send_car');
            var id_driver_return_car = $(this).data('id_driver_return_car');
            var search_start_date = $('#search_start_date').val();
            var search_end_date = $('#search_end_date').val();

            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-upload-image-driver/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_booking:id_booking, booking_code:booking_code, car_delivery:car_delivery, id_car_delivery:id_car_delivery, id_driver_send_car:id_driver_send_car, id_driver_return_car:id_driver_return_car, search_start_date:search_start_date, search_end_date:search_end_date},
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

    $('.btn-modal-continue-car').click(function(){
        modalContinueCar($(this).data('id_booking'), $(this).data('booking_code'));
    });

    $('.btn-select-driver').click(function(){
        var id_booking = $(this).data('id_booking');
        var booking_code = $(this).data('booking_code');
        var car_delivery = $(this).data('car_delivery');
        var search_start_date = $('#search_start_date').val();
        var search_end_date = $('#search_end_date').val();
        var id_driver_send_car = $(this).data('id_driver_send_car');
        var id_driver_return_car = $(this).data('id_driver_return_car');

        $.ajax({
            type: 'post',
            url: baseUrl+'/modal-driver/'+lang+'/'+id_branch,
            data: {'_token': csrf, id_booking:id_booking, booking_code:booking_code, car_delivery:car_delivery, search_start_date:search_start_date, search_end_date:search_end_date, id_driver_send_car:id_driver_send_car, id_driver_return_car:id_driver_return_car},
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

    $('.btn-select-branch').click(function(){
        var id_booking = $(this).data('id_booking');
        var booking_code = $(this).data('booking_code');
        var car_delivery = $(this).data('car_delivery');
        var search_start_date = $('#search_start_date').val();
        var search_end_date = $('#search_end_date').val();
        var id_car_branch = $(this).data('id_car_branch');
        var id_driver_send_car = $(this).data('id_driver_send_car');
        var id_driver_return_car = $(this).data('id_driver_return_car');

        $.ajax({
            type: 'post',
            url: baseUrl+'/modal-driver-branch/'+lang+'/'+id_branch,
            data: {'_token': csrf, id_booking:id_booking, booking_code:booking_code, car_delivery:car_delivery, search_start_date:search_start_date, search_end_date:search_end_date, id_car_branch:id_car_branch, id_driver_send_car:id_driver_send_car, id_driver_return_car:id_driver_return_car},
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

    if($('.btn-view-image').length)
    {
        $('.btn-view-image').click(function(){
            var id_booking = $(this).data('id_booking');
            var booking_code = $(this).data('booking_code');
            var id_file = $(this).data('id_file');
            var image_type = $(this).data('image_type');
            var search_start_date = $('#search_start_date').val();
            var search_end_date = $('#search_end_date').val();

            $.ajax({
                type: 'post',
                url: baseUrl+'/view-image/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_booking:id_booking, booking_code:booking_code, id_file:id_file, image_type:image_type},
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

    if($('.btn-edit-expense').length)
    {
        $('.btn-edit-expense').click(function(){
            var id_expense = $(this).data('id_expense');

            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-edit-expense/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_expense:id_expense},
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

    if($('.btn-edit-expenses').length)
    {
        $('.btn-edit-expenses').click(function(){
            var id_expense = $(this).data('id_expense');
            
            if(id_expense)
            {
                $.ajax({
                    type: 'post',
                    url: baseUrl+'/modal-edit-expense/'+lang+'/'+id_branch,
                    data: {'_token': csrf, id_expense:id_expense},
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

    if($('.view_list_transfer_money').length)
    {
        $('.view_list_transfer_money').click(function(){
            var access_branch = $(this).data('access_branch');
            var start_date = $(this).data('start_date');
            var end_date = $(this).data('end_date');

            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-edit-tranfer-money/'+lang+'/'+id_branch,
                data: {'_token': csrf, access_branch:access_branch, search_start_date:start_date, search_end_date:end_date, 'transfer_money_type':'view'},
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

    if($('.btn-edit-tranfer-money').length)
    {
        $('.btn-edit-tranfer-money').click(function(){
            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-edit-tranfer-money/'+lang+'/'+id_branch,
                data: {'_token': csrf, 'transfer_money_type':'add'},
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

    if($('.view-expense-image-slip').length)
    {
        $('.view-expense-image-slip').click(function(){
            var id_expense = $(this).data('id_expense');

            $.ajax({
                type: 'post',
                url: baseUrl+'/view-expense-image/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_expense:id_expense},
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

    if($('.btn-delete-expense').length)
    { 
        $('.btn-delete-expense').click(function(){
            var expense_list = $(this).data('expense_list');
            var expense_date = $(this).data('expense_date');
            var car_license = $(this).data('car_license');

            if (!confirm("ต้องการลบ "+expense_list+" วันที่ "+expense_date+" ทะเบียน "+car_license+" ใช่หรือไม่"))
              return false;
            else
            {
                var id_expense = $(this).data('id_expense');
                
                $.ajax({
                    type: 'post',
                    url: baseUrl+'/delete-expense/'+lang+'/'+id_branch,
                    data: {'_token': csrf, id_expense:id_expense},
                    success: function(res){
                        location.reload();
                    }
                });
            }
        });
    }

    if($('.btn-export-expense').length)
    {
        $('.btn-export-expense').click(function(){
            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-export-expense/'+lang+'/'+id_branch,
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