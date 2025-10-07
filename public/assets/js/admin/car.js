$(function(){
  if($('.same_price_branch').length)
  {
    $('.same_price_branch').click(function() {      
        $('.same_price_branch').not(this).prop('checked', false);    
        $('.remove_same_price').val($(this).val());  
    });
  }

  if($('#car_model_year').length)
    $('#car_model_year').chained('#id_car_model');

  if($('#chart_maintenance_car_transfer_money').length)
  {
    var arr_expense = [];
    var arr_expense_color = [];
    var arr_expense_label = [];

    $.ajax({
      type: 'post',
      url: baseUrl+'/chart-report/'+lang+'/'+id_branch,
      data: {'_token': csrf, id_car: $('#id_car').val(), chart_type:'maintenance_transfer_money'},
      dataType:'json',
      async: false,
      success: function(res){
        $.each(res.data.data_expense, function(i, v) {
          arr_expense_label.push(v.label);
          arr_expense.push(v.total);
          arr_expense_color.push(v.color);
        });
      }
    });
    
    const data = {
      labels: arr_expense_label,
      datasets: [
        {
            label: 'จำนวนเงิน',
            data: arr_expense,
            backgroundColor: arr_expense_color
        }
      ]
    };

    $(document).ready(function() {  
      var ctx = document.getElementById("chart_maintenance_car_transfer_money");  
      window.myBar = new Chart(ctx, {  
        type: 'doughnut',  
        data: data,
        options: {
          responsive: true,
          legend: false,
          plugins: {
            title: {
              display: false,
            }
          }
        }
      }); 
    }); 
  }

  if($('#chart_maintenance_car_expense').length)
  {
    var arr_month = ["ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค."];
    var arr_sum_amount = [];
    var arr_color = [];
    $.ajax({
      type: 'post',
      url: baseUrl+'/chart-report/'+lang+'/'+id_branch,
      data: {'_token': csrf, id_car: $('#id_car').val(), chart_type:'maintenance_expense'},
      dataType:'json',
      async: false,
      success: function(res){
        $.each(res.data.sum_maintenance, function(i, v) {
          //arr_date.push(i);
          arr_sum_amount.push(v.sum);
          arr_color.push(v.color);
        });
      }
    });

    Chart.defaults.color = '#000';
    const labels_bar = arr_month;
    const data_bar = {
      labels: labels_bar,
      datasets: [{
        label: 'ค่าใช้จ่าย',
        data: arr_sum_amount,
        fill: false,
        backgroundColor: arr_color,
      }]
    };

    $(document).ready(function() {  
      var ctx1 = document.getElementById("chart_maintenance_car_expense");  
      window.myBar1 = new Chart(ctx1, {  
        type: 'bar',
        data: data_bar,        
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: false,
            title: {
              display: false,
            }
          }
        },
      }); 
    }); 
  }

  if($('.btn-view-expense').length)
  {
    $('.btn-view-expense').click(function(){
      var expense_year = $(this).data('expense_year');
      var expense_month = $(this).data('expense_month');
      var id_car = $('#id_car').val();
      
      $.ajax({
        type: 'post',
        url: baseUrl+'/modal-view-maintenance-expense/'+lang+'/'+id_branch,
        data: {'_token': csrf, id_car:id_car, expense_year:expense_year, expense_month:expense_month},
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

  if($('.btn-swap-car').length)
  {
    $('.btn-swap-car').click(function(){
      let swap_car = $(this).data('swap_car');
      let id_car = $('#id_car').val();

      $.ajax({
        type: 'post',
        url: baseUrl+'/modal-replacement-car/'+lang+'/'+id_branch,
        data: {'_token': csrf, id_car:id_car, swap_car:swap_car},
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

  if($('#id_brand_info').length)
  { 
    $("#id_car_model_info").chained("#id_brand_info");
    $("#car_model_year_info").chained("#id_car_model_info");
  }

  if($('#h_partner_rent_start_date').length)
  {
    var start = ($('#h_partner_rent_start_date').val())?moment($('#h_partner_rent_start_date').val()):moment();

    $('#partner_rent_start_date span').html(start.format('D MMM YYYY'));
  
    $('#partner_rent_start_date').daterangepicker({
          singleDatePicker: true,
          startDate: start,
          autoApply: true,
          showDropdowns: true,
    }, function(start) {
          $('#partner_rent_start_date span').html(start.format('D MMM YYYY'));
          $('#h_partner_rent_start_date').val(start.format('YYYY-MM-DD'));
    });
  }

  if($('#h_partner_rent_end_date').length)
  {
    var start = ($('#h_partner_rent_end_date').val())?moment($('#h_partner_rent_end_date').val()):moment();

    $('#partner_rent_end_date span').html(start.format('D MMM YYYY'));
  
    $('#partner_rent_end_date').daterangepicker({
          singleDatePicker: true,
          startDate: start,
          autoApply: true,
          showDropdowns: true,
    }, function(start) {
          $('#partner_rent_end_date span').html(start.format('D MMM YYYY'));
          $('#h_partner_rent_end_date').val(start.format('YYYY-MM-DD'));
    });
  }

  if($('#h_insurance_expired_date').length)
  {
    var start = ($('#h_insurance_expired_date').val())?moment($('#h_insurance_expired_date').val()):moment();

    $('#insurance_expired_date span').html(start.format('D MMM YYYY'));
  
    $('#insurance_expired_date').daterangepicker({
          singleDatePicker: true,
          startDate: start,
          autoApply: true,
          showDropdowns: true,
    }, function(start) {
          $('#insurance_expired_date span').html(start.format('D MMM YYYY'));
          $('#h_insurance_expired_date').val(start.format('YYYY-MM-DD'));
    });
  }

  if($('#h_tax_expired_date').length)
  {
    var start = ($('#h_tax_expired_date').val())?moment($('#h_tax_expired_date').val()):moment();

    $('#tax_expired_date span').html(start.format('D MMM YYYY'));
  
    $('#tax_expired_date').daterangepicker({
          singleDatePicker: true,
          startDate: start,
          autoApply: true,
          showDropdowns: true,
    }, function(start) {
          $('#tax_expired_date span').html(start.format('D MMM YYYY'));
          $('#h_tax_expired_date').val(start.format('YYYY-MM-DD'));
    });
  }

  if($('#h_act_car_start_date').length)
  {
    var start = ($('#h_act_car_start_date').val())?moment($('#h_act_car_start_date').val()):moment();

    $('#act_car_start_date span').html(start.format('D MMM YYYY'));
  
    $('#act_car_start_date').daterangepicker({
          singleDatePicker: true,
          startDate: start,
          autoApply: true,
          showDropdowns: true,
    }, function(start) {
          $('#act_car_start_date span').html(start.format('D MMM YYYY'));
          $('#h_act_car_start_date').val(start.format('YYYY-MM-DD'));
    });
  }

  if($('#h_act_car_expired_date').length)
  {
    var start = ($('#h_act_car_expired_date').val())?moment($('#h_act_car_expired_date').val()):moment();

    $('#act_car_expired_date span').html(start.format('D MMM YYYY'));
  
    $('#act_car_expired_date').daterangepicker({
          singleDatePicker: true,
          startDate: start,
          autoApply: true,
          showDropdowns: true,
    }, function(start) {
          $('#act_car_expired_date span').html(start.format('D MMM YYYY'));
          $('#h_act_car_expired_date').val(start.format('YYYY-MM-DD'));
    });
  }

  if($('.btn-setting-maintenance-transfer').length)
  {
    $('.btn-setting-maintenance-transfer').click(function(){
      $.ajax({
        type: 'post',
        url: baseUrl+'/modal-setting-maintenance-transfer/'+lang+'/'+id_branch,
        data: {'_token': csrf},
        success: function(res){
          $('#modal-data').html( res );
          $('#modal-data .modal').modal();
          $('.overlay').hide();     
        }
      });
    });
  }

  if($('.btn-add-brand').length)
  {
    $('.btn-add-brand').click(function(){
      $.ajax({
        type: 'post',
        url: baseUrl+'/car-add-brand/'+lang+'/'+id_branch,
        data: {'_token': csrf},
        success: function(res){
          $('#modal-data').html( res );
          $('#modal-data .modal').modal();
          $('.overlay').hide();     
        }
      });
    });
  }

  if($('.btn-edit-brand').length)
  {
    $('.btn-edit-brand').click(function(){
      $.ajax({
        type: 'post',
        url: baseUrl+'/car-add-brand/'+lang+'/'+id_branch,
        data: {'_token': csrf, id_brand: $(this).data('id_brand')},
        success: function(res){
          $('#modal-data').html( res );
          $('#modal-data .modal').modal();
          $('.overlay').hide();     
        }
      });
    });
  }

  if($('.btn-edit-car-model-type').length)
  {
    $('.btn-edit-car-model-type').click(function(){
      $.ajax({
        type: 'post',
        url: baseUrl+'/modal-edit-car-model-type/'+lang+'/'+id_branch,
        data: {'_token': csrf, id_car_model_type: $(this).data('id_car_model_type')},
        success: function(res){
          $('#modal-data').html( res );
          $('#modal-data .modal').modal();
          $('.overlay').hide();     
        }
      });
    });
  }

  if($('.btn-add-model-year').length)
  {
    $('.btn-add-model-year').click(function(){
      $.ajax({
        type: 'post',
        url: baseUrl+'/car-add-model-year/'+lang+'/'+id_branch,
        data: {'_token': csrf, id_brand: $(this).data('id_brand'), id_car_model: $(this).data('id_car_model')},
        success: function(res){
          $('#modal-data').html( res );
          $('#modal-data .modal').modal();
          $('.overlay').hide();     
        }
      });
    });
  }

  if($('.btn-edit-model-year').length)
  {
    $('.btn-edit-model-year').click(function(){
      $.ajax({
        type: 'post',
        url: baseUrl+'/car-add-model-year/'+lang+'/'+id_branch,
        data: {'_token': csrf, id_brand: $(this).data('id_brand'), id_car_model: $(this).data('id_car_model'), id_car_model_year: $(this).data('id_car_model_year')},
        success: function(res){
          $('#modal-data').html( res );
          $('#modal-data .modal').modal();
          $('.overlay').hide();     
        }
      });
    });
  }

  if($('#finance_company').length)
  {
    $('#finance_company').keyup(function(){     
      if($('#finance_company').val())
        autoComplete('finance_company');
      else
        $('#id_finance_company').val('');
    });
  }

  if($('#insurance_company').length)
  {
    $('#insurance_company').change(function(){     
      $.ajax({
        type: 'post',
        url: baseUrl+'/insurance-company/'+lang+'/'+id_branch,
        data: {'_token': csrf, id_insurance_company: $(this).val()},
        dataType: 'json',
        success: function(res){
          if(res.data.insurance_company_phone)
            $('#insurance_company_phone').val(res.data.insurance_company_phone);
          else
            $('#insurance_company_phone').val('');
        }
      });
    });
  }

  if($('.choose_file').length)
  {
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
  
  if($('.btn-car-bill').length)
  {
    $('.btn-car-bill').click(function(){
      $.ajax({
        type: 'post',
        url: baseUrl+'/motorcycle-modal-bill/'+lang+'/'+id_branch,
        data: {'_token': csrf, id_motorcycle: $(this).data('id_motorcycle'), car_bill_total_price: $(this).data('car_bill_total_price')},
        success: function(res){
          $('#modal-data').html( res );
          $('#modal-data .modal').modal();
          $('.overlay').hide();     
        }
      });
    });
  }

  if($('.btn-bill-image').length)
  {
    $('.btn-bill-image').click(function(){
      $.ajax({
          type: 'post',
          url: baseUrl+'/motorcycle-view-image-bill/'+lang+'/'+id_branch,
          data: {'_token': csrf, id_motorcycle:$(this).data('id_motorcycle'), id_bill:$(this).data('id_bill')},
          beforeSend: function(){
            $('.box-loading').show().html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5></div>');
          },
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

  
});