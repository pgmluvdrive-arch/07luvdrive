function onlyNumberKey(e) {
    var ASCIICode = (e.which) ? e.which : e.keyCode
    
    if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57))
        return false;
    return true;
}

function add_maintenance()
{
    if($('.btn-new-maintenance').length)
    {
        $('.btn-new-maintenance').on('click', function(){
            let id_maintenance_event = $(this).data('id_maintenance_event');
            let search_start_maintenance_date = $('#select_start_maintenance_date').val();
            let search_end_maintenance_date = $('#select_end_maintenance_date').val();
            let id_brand = $(this).data('id_brand');
            let id_car_model = $(this).data('id_car_model');
            let id_car = $(this).data('id_car');
            let maintenance_date = $(this).data('maintenance_date');
            let search_car = $('#search_car').val();
            let search_partner = $('#search_partner').val();
            let search_by_brand = $('#search_id_brand').val();
            let search_by_car_model = $('#search_id_car_model').val();

            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-maintenance-car/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_maintenance_event:id_maintenance_event, search_start_maintenance_date:search_start_maintenance_date, search_end_maintenance_date:search_end_maintenance_date, id_brand:id_brand, id_car_model:id_car_model, id_car:id_car, maintenance_date:maintenance_date, search_car:search_car, search_partner:search_partner, search_by_brand:search_by_brand, search_by_car_model:search_by_car_model},
                success: function(res){
                    $('.box-loading').hide();
                    $('#modal-data').html( res );
                    $('#modal-data .modal').modal();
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
}

$(function(){
    $('[data-toggle="tooltip"]').tooltip();

    var start = ($('#select_start_maintenance_date').val())?moment($('#select_start_maintenance_date').val()):moment();
    var end = ($('#select_end_maintenance_date').val())?moment($('#select_end_maintenance_date').val()):moment().add('days', 30);
    
    if($('#reportrange').length)
    {
        $('#reportrange').daterangepicker({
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
            $('#reportrange').val(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
            
            $('#select_start_maintenance_date').val(start.format('YYYY-MM-DD 00:00:00'));
            $('#select_end_maintenance_date').val(end.format('YYYY-MM-DD 23:59:59'));
        });  
    }

    if($('#car_repair_reportrange').length)
    {
        var start = ($('#start_car_repair_date').val())?moment($('#start_car_repair_date').val()):moment();
        var end = ($('#end_car_repair_date').val())?moment($('#end_car_repair_date').val()):moment().add('days', 30);

        $('#car_repair_reportrange').daterangepicker({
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
                'เดือนที่ผ่านมา': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                'เดือนถัดไป': [moment().add(1, 'month').startOf('month'), moment().add(1, 'month').endOf('month')]
            },
            dateLimit: {
                "month": 1
            },
        }, function(start, end, label) {
            $('#car_repair_reportrange').val(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
            
            $('#start_car_repair_date').val(start.format('YYYY-MM-DD 00:00:00'));
            $('#end_car_repair_date').val(end.format('YYYY-MM-DD 23:59:59'));
        });
    }

    if($('.btn-add-mileage').length)
    {
        $('.btn-add-mileage').click(function(){
            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-add-mileage/'+lang+'/'+id_branch,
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

    if($('.btn-view-mileage').length)
    {
        $('.btn-view-mileage').click(function(){
            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-view-mileage/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_car:$(this).data('id_car')},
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

    if($('#maintenance_checklist').length)
    {
        $('#maintenance_checklist').chained('#maintenance_category');
    }

    if($('.add-car-repair').length)
    {
        $('.add-car-repair').click(function(){
            let search_start_car_repair_date = $('#start_car_repair_date').val();
            let search_end_car_repair_date = $('#end_car_repair_date').val();
            let id_car = $('#id_car').val();
            $.ajax({
                type: 'post',
                url: baseUrl+'/maintenance/modal-car-repair/'+lang+'/'+id_branch,
                data: {'_token': csrf, car_repair_start_date:$(this).data('car_repair_date'), car_repair:$(this).data('car_repair'), maintenance_event:$(this).data('maintenance_event'), search_start_car_repair_date:search_start_car_repair_date, search_end_car_repair_date:search_end_car_repair_date},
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

    if($('.btn-add-maintenance-list').length)
    {
        $('.btn-add-maintenance-list').click(function(){
            var id_maintenance_event = $('#id_maintenance_event').val();

            if(id_maintenance_event)
            {
                $.ajax({
                    type: 'post',
                    url: baseUrl+'/modal-maintenance-checklist/'+lang+'/'+id_branch,
                    data: {'_token': csrf, id_maintenance_event:id_maintenance_event},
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
              alert('กรุณาบันทึกข้อมูลรถยนต์ที่ทำก่อนค่ะ');
        });
    }

    if($('.btn-maintenance-data').length)
    {
        $('.btn-maintenance-data').click(function(){

            if($('.btn-new-maintenance').length)
                $('.btn-new-maintenance').off('click');

            let id_maintenance_event = $(this).data('id_maintenance_event');
            let search_start_maintenance_date = $('#select_start_maintenance_date').val();
            let search_end_maintenance_date = $('#select_end_maintenance_date').val();
            let id_brand = $(this).data('id_brand');
            let id_car_model = $(this).data('id_car_model');
            let id_car = $(this).data('id_car');
            let maintenance_date = $(this).data('maintenance_date');

            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-maintenance-car/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_maintenance_event:id_maintenance_event, search_start_maintenance_date:search_start_maintenance_date, search_end_maintenance_date:search_end_maintenance_date, id_brand:id_brand, id_car_model:id_car_model, id_car:id_car, maintenance_date:maintenance_date},
                success: function(res){
                    $('.box-loading').hide();
                    $('#modal-data').html( res );
                    $('#modal-data .modal').modal();
                    $('.overlay').hide();

                    if($('.btn-new-maintenance').length)
                        add_maintenance();

                    $(".modal").on("shown.bs.modal", function () {
                        if ($(".modal-backdrop").length > 1) {
                            $(".modal-backdrop").not(':first').remove();
                        }
                    });
                }
            });   
        });
    }

    if($('.btn-add-maintenance').length)
    {
        $('.btn-add-maintenance').click(function(){
            var has_data = $(this).find('.has-data').data('length');
            var maintenance_date = $(this).data('maintenance_date');
            var id_brand = $(this).data('id_brand');
            var id_car_model = $(this).data('id_car_model');
            var id_car = $(this).data('id_car');
            var search_start_booking_date = $('#select_start_maintenance_date').val();
            var search_end_booking_date = $('#select_end_maintenance_date').val();

            if(has_data>0)
                console.log(has_data);
            else
            {
                $.ajax({
                    type: 'post',
                    url: baseUrl+'/modal-maintenance-car/'+lang+'/'+id_branch,
                    data: {'_token': csrf, maintenance_date:maintenance_date, id_brand:id_brand, id_car_model:id_car_model, id_car:id_car, search_start_booking_date:search_start_booking_date, search_end_booking_date:search_end_booking_date },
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
            }
        });
    }

    /*if($('.btn-maintenance-data').length)
    {
        $('.btn-maintenance-data').click(function(){            
            var id_maintenance_event = $(this).find(".booking-time").data('id_maintenance_event');
            var search_start_booking_date = $('#select_start_maintenance_date').val();
            var search_end_booking_date = $('#select_end_maintenance_date').val();

            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-maintenance-car/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_maintenance_event:id_maintenance_event, search_start_booking_date:search_start_booking_date, search_end_booking_date:search_end_booking_date},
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
    }*/

    if($('.btn-maintenance-expense').length)
    {
        $('.btn-maintenance-expense').click(function(){
            var expense_year = $(this).data('expense_year');
            var expense_month = $(this).data('expense_month');
            var id_car = $('#id_car').val();
            var id_maintenance_expense = $(this).data('id_maintenance_expense');

            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-maintenance-expense/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_car:id_car, expense_year:expense_year, expense_month:expense_month, id_maintenance_expense:id_maintenance_expense},
                success: function(res){
                    $('#modal-data').html( res );
                    $('#modal-data .modal').modal({backdrop: 'static',keyboard: false});
                    $('.overlay').hide();

                    if ($(".modal-backdrop").length > 1) {
                        $(".modal-backdrop").not(':first').remove();
                    }
                        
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
        $('.btn-delete-expense').click(function() {
            var id_maintenance_expense = $(this).data('id_maintenance_expense');
            var id_car = $(this).data('id_car');

            if (!confirm("ต้องการลบข้อมูลนี้ใช่หรือไม่"))
              return false;
            else
            {
              $.ajax({
                type: 'post',
                url: baseUrl+'/maintenance-delete-expense/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_maintenance_expense: id_maintenance_expense, id_car:id_car},
                dataType: 'json',
                success: function(res){
                    location.reload();
                }
              });
            }
          });
    }

    if($(".btn-edit-category").length)
    {
        $(".btn-edit-category").click(function() {
            var id_maintenance_category = $(this).data('id_maintenance_category');
            $.ajax({
              type: 'post',
              url: baseUrl+'/category-modal/'+lang+'/'+id_branch,
              data: {'_token': csrf, id_maintenance_category: id_maintenance_category},
              success: function(res){
                $('#modal-data').html( res );
                $('#modal-data .modal').modal();
                $('.overlay').hide();     
              }
            });
        });
    }

    if($('.btn-delete-maintenance-category').length)
    {
        $('.btn-delete-maintenance-category').click(function() {
            var id_maintenance_category = $(this).data('id_maintenance_category');
            var name_category = $(this).data('name_category');

            if (!confirm("ต้องการลบ "+name_category+" ใช่หรือไม่"))
              return false;
            else
            {
              $.ajax({
                type: 'post',
                url: baseUrl+'/category-delete/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_maintenance_category: id_maintenance_category},
                dataType: 'json',
                success: function(res){
                    if(res.is_data==0)
                    {
                        notify_message(res.message, '', 'show_button');
                        $('.tr-'+id_maintenance_category).hide();
                    }
                    else
                        alert(res.message);
                }
              });
            }
        });
    }

    if($(".btn-edit-checklist").length)
    {
        $(".btn-edit-checklist").click(function() {   
            var id_maintenance_checklist = $(this).data('id_maintenance_checklist');         
            $.ajax({
              type: 'post',
              url: baseUrl+'/checklist-modal/'+lang+'/'+id_branch,
              data: {'_token': csrf, id_maintenance_checklist:id_maintenance_checklist},
              success: function(res){
                $('#modal-data').html( res );
                $('#modal-data .modal').modal();
                $('.overlay').hide();     
              }
            });
        });
    }

    if($('.btn-delete-maintenance-checklist').length)
    {
        $('.btn-delete-maintenance-checklist').click(function() {
            var id_maintenance_checklist = $(this).data('id_maintenance_checklist');
            var name_checklist = $(this).data('name_checklist');

            if (!confirm("ต้องการลบ "+name_checklist+" ใช่หรือไม่"))
              return false;
            else
            {
              $.ajax({
                type: 'post',
                url: baseUrl+'/checklist-delete/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_maintenance_checklist: id_maintenance_checklist},
                dataType: 'json',
                success: function(res){
                    if(res.is_data==0)
                        location.reload();
                    else
                        alert(res.message);
                }
              });
            }
          });
    }

    if($(".btn-edit-garage").length) 
    {
        $(".btn-edit-garage").click(function() {
            var id_garage = $(this).data('id_garage');
            $.ajax({
              type: 'post',
              url: baseUrl+'/garage-modal/'+lang+'/'+id_branch,
              data: {'_token': csrf, id_garage: id_garage},
              success: function(res){
                $('#modal-data').html( res );
                $('#modal-data .modal').modal();
                $('.overlay').hide();     
              }
            });         
        });
    }    

    if($('.view-maintenance').length)
    {
        $('.view-maintenance').click(function(){
            const maintenance_date = $(this).data('maintenance_date');

            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-maintenance-car/'+lang+'/'+id_branch,
                data: {'_token': csrf, maintenance_date: maintenance_date},
                success: function(res){
                    $('#modal-data').html( res );
                    $('#modal-data .modal').modal();
                    $('.overlay').hide();     
                }
            }); 
        });
    }

    if($('#myTab').length)
    {
        $('#myTab a').click(function(e) {
            e.preventDefault();
            $(this).tab('show');
        });

        // store the currently selected tab in the hash value
        $("ul.nav-tabs > li > a").on("shown.bs.tab", function(e) {
            var id = $(e.target).attr("href").substr(1);
            window.location.hash = id;

        });

        // on load of the page: switch to the currently selected tab
        var hash = window.location.hash;
        if(hash)
            $('#myTab a[href="' + hash + '"]').tab('show');
        else
            $('#myTab a[href="#maintenance_report"]').tab('show');
    }

    if ($(".btn-save-maintenance-car").length) {
        $(".btn-save-maintenance-car").click(function(e) {
            var id_maintenance_category = $(this).data('id_maintenance_category');
            var form = $('#frm_'+id_maintenance_category)[0];

            if (form.checkValidity() === false)
            {
              e.preventDefault();
              e.stopPropagation();
            }
            else
                $('#frm_'+id_maintenance_category).submit();

            form.classList.add('was-validated');

            return false;
        });
    }

    if ($(".btn-export").length) {
        $(".btn-export").click(function() {
            $.ajax({
                type: 'post',
                url: baseUrl+'/export-modal/'+lang+'/'+id_branch,
                data: {'_token': csrf},
                success: function(res){
                    $('#modal-data').html( res );
                    $('#modal-data .modal').modal();
                    $('.overlay').hide(); 
                }
            });
        });
    }  

    if($('.choose_file').length)
    {
        var applyFiles = function() {
            var type_upload = $(this).data('type_upload');
            if (this.files.length <= 0) {
                $('.choosen_image_'+type_upload).html('<i class="fas fa-upload" aria-hidden="true"></i> เลือกไฟล์');
            } 
            else
            {
                $('.choosen_image_problem').empty();

                for (var i = 0; i < this.files.length; ++i) {
                    $('.choosen_image_'+type_upload).append($('<li style="list-style: none;">').html(this.files[i].name));
                }
            }
        }

        $('.choose_file').each(function() {
            applyFiles.call(this);
        }).change(function() {
            applyFiles.call(this);
        });
    }

    if($('#name').length)
    {
        $('#name').keyup(function(){
            $('#id_customer').val('');
            autoComplete('name');
        });
    }

    if($('#daterange_date_problem').length)
    {
        $('#daterange_date_problem').daterangepicker({
            opens: 'right',
            showDropdowns: true,
            singleDatePicker : true,
            autoUpdateInput: false,
            autoApply: true,
            locale: {
                format: 'DD/MM/YYYY',
                cancelLabel: 'Clear'
            }
        }, function(start, end, label) {
            $('#daterange_date_problem').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY'));
            }); 

            $('#date_problem').val(start.format('YYYY-MM-DD'));
        });  
    }

    if($('.view-image-car-problem').length)
    {
        $('.view-image-car-problem').click(function() {
            var id_car_problem = $(this).data('id_car_problem');
            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-image-car-problem/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_car_problem:id_car_problem},
                success: function(res){
                    $('#modal-data').html( res );
                    $('#modal-data .modal').modal();
                    $('.overlay').hide(); 
                }
            });
        });
    }

    if($('#id_brand_maintenance').length)
    { 
        $('#id_brand_maintenance').change(function(){});

        $("#id_car_model_maintenance").chained("#id_brand_maintenance").change(function(){});

        $("#car_license_maintenance").chained("#id_car_model_maintenance").change(function(){});
    }

    if($('.rt-timeline').length)
    {
        $(window).scroll(function(){
            var sticky = $('.rt-is-sticky'),
                scroll = $(window).scrollTop();

            if (scroll >= 500) 
            {
                $('.rt-is-sticky').css('position', 'fixed');
                $('.rt-is-sticky').css('top', '0');
                $('.rt-is-sticky').css('z-index', '2');
            }
            else 
            {
                $('.rt-is-sticky').css('position', 'unset');
                $('.rt-is-sticky').css('top', 'unset');
                $('.rt-is-sticky').css('z-index', 'unset');
            }
        });

        var rt_timeline_height = $('.rt-timeline')[0].scrollHeight+160;
        $('.rt-timeline').css('min-height', rt_timeline_height+'px');

        if($('.rt-track__elements').length)
        {
            $('.rt-track__elements .has-data').each(function() {
                if($(this).data('has_booking')=='1')
                    $(this).css('z-index', '-1');
            });
        }   

        add_maintenance();
    }

    /*$('.check_maintenance_checklist').click(function(){
        var id_maintenance_checklist = $(this).data('id_maintenance_checklist');
        var id_maintenance_category = $(this).data('id_maintenance_category');
        var form = $('#frm_'+id_maintenance_category)[0];

        $('#frmTest input:checked').length > 0
        console.log(id_maintenance_checklist);
    });*/

    /*

    if ($(".truncate").length) {
        $(".show-description").click(function() {
            $(this).toggleClass('truncate');
        });
    }

    if ($(".show-form-checklist").length) {
        $(".show-form-checklist").click(function() {

            $(".show-form-checklist").removeClass("active bg-light");
            
            if ($(this).data("id_category")) {
                var head = '#head_' + $(this).data("id_category");

                $.ajax({
                    type: 'post',
                    url: baseUrl+'/maintenance-form-checklist/'+lang,
                    data: {
                        '_token': csrf,
                        'id_category': $(this).data("id_category"),
                        'id_car': $(this).data("id_car"),
                        'car_model': $('#car_model').val(),
                        'car_license': $('#car_license').val(),
                        'id_distance_time': $("#id_distance_time").val(),
                    },
                    success: function(res){
                        $(head).addClass("active bg-light");
                        $('#formChecklist').html( res );   
                    }
                });
            }
        });
    }

    if ($(".show-table-maintenance").length) {
        $(".show-table-maintenance").click(function() {

            if ($(this).data("id_category")) {
                $.ajax({
                    type: 'post',
                    url: baseUrl+'/maintenance-table-maintenance/'+lang,
                    data: {
                        '_token': csrf,
                        'id_category': $(this).data("id_category"),
                        'id_car': $(this).data("id_car"),
                        'id_distance_time': $("#id_distance_time").val(),
                    },
                    success: function(res){
                        $('#tableMaintenance').html( res );   
                    }
                });
            }
        });
    }

    if ($("#idCarExport").length) {
        $("#idCarExport").on('change', function() {
            $("#carLicenseExport").val($(this).find(':selected').data('car_license'));
        });
    }

    if($("#autoClick").length) {
        $("#autoClick").click();
    }

    // ทำแบ่งหน้า dashboard
//     $(document).on('click','.pagination a', function(e) {
//       $('#box-history-car').empty();
//       e.preventDefault();

//       //to get what page, when you click paging
//       page = $(this).attr('href').split('page=')[1];
//       booking_status = $('button.active').map(function() { return $(this).attr("data-booking_status") }).get().toString();
//       //console.log(booking_status);

//       get_car(csrf, page, booking_status);
//       location.hash = page;
//   });

*/

});