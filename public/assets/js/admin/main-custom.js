$(function(){
  if($('.btn-find-booking').length)
  {
    $('.btn-find-booking').click(function(){
      $.ajax({
        type: 'post',
        url: baseUrl+'/modal-find-booking/'+lang+'/'+id_branch,
        data: {'_token': csrf},
        success: function(res){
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

  if($('.btn-move-car').length){
    $('.btn-move-car').click(function(){
      $.ajax({
        type: 'post',
        url: baseUrl+'/modal-move-car/'+lang+'/'+id_branch,
        data: {'_token': csrf},
        success: function(res){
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
  if($('.btn-sendmail-customer').length)
  {
    $('.btn-sendmail-customer').click(function(){
      $.ajax({
        type: 'post',
        url: baseUrl+'/modal-sendmail-customer/'+lang+'/'+id_branch,
        data: {'_token': csrf, id_branch:id_branch},
        success: function(res){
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

  if($('#footer').length)
  {
    var docHeight = $(window).height();
    var footerHeight = $('#footer').height();
    var footerTop = $('#footer').position().top + footerHeight;
    var marginTop = (docHeight - footerTop + 48);

    if(footerTop<docHeight)
      $('#footer').css('margin-top', marginTop + 'px'); // padding of 30 on footer
    else
      $('#footer').css('margin-top', '0px');
  };

  if($('#latitude').val())
    getLocation();

  // เซ็ตอัพ Tom Select ให้กับ dropdown
  $('select.tom-select-enabled:not(.modal select)').each(function() {
      setupGeneralTomSelect(this, {});
  });

  $(document).on('select2:open', () => {
    document.querySelector('.select2-search__field').focus();
  });

  if($('.edit-profile').length)
  {
    $('.edit-profile').click(function(){
      var id_admin = $(this).data('id_admin');
      var current_url = $(location).attr('href');
      $.ajax({
        type: 'post',
        url: baseUrl+'/modal-edit-profile/'+lang+'/'+id_branch,
        data: {'_token': csrf, id_admin: id_admin, current_url:current_url},
        success: function(res){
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

  if($('.btn-check-customer').length)
  {
    $('.btn-check-customer').click(function(){
      $.ajax({
        type: 'post',
        url: baseUrl+'/modal-check-customer/'+lang+'/'+id_branch,
        data: {'_token': csrf, company: 1},
        success: function(res){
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

  if($('.btn-calculator-booking').length)
  {
    $('.btn-calculator-booking').click(function(){
      $.ajax({
        type: 'post',
        url: baseUrl+'/modal-calculate-booking/'+lang+'/'+id_branch,
        data: {'_token': csrf, company: 1},
        success: function(res){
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

  if($('.btn-calculator-booking-morich').length)
  {
    $('.btn-calculator-booking-morich').click(function(){
      $.ajax({
        type: 'post',
        url: baseUrl+'/modal-calculate-booking/'+lang+'/'+id_branch,
        data: {'_token': csrf, company: 2},
        success: function(res){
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

  if($(".show-password").length)
    $(".show-password").click(function() {
      $(this).toggleClass("fa-eye fa-eye-slash");
      var input = $($(this).attr("toggle"));
      if ($('#password').attr("type") == "password")
        $('#password').attr("type", "text");
      else
        $('#password').attr("type", "password");
    });
  
  if($('.pickup-date').length)
  {
    showDate($('.pickup-date').val(), $('.return-date').val(), 0);
    //pickup date 
    $('#pickup_date').click(function(){
      duDatepicker('#calendar-rent','show');
    });
    
    //return date
    $('#return_date').click(function(){
      duDatepicker('#calendar-rent','show');
    });

    duDatepicker('#calendar-rent', {
      auto: true,
      format: 'yyyy/mm/dd', 
      theme: 'orange',
      //minDate: 'today',
      value: moment(new Date($('.pickup-date').val())).format('YYYY/MM/DD')+'-'+moment(new Date($('.return-date').val())).format('YYYY/MM/DD'),
      range: true, 
      clearBtn: true,      
      events: {
        dateChanged: function (data) {
          if(data.dateFrom&&data.dateTo)
          {
            var is_change = 1;
            var pickup_date = data.dateFrom.split('/');
            pickup_date = pickup_date[0]+'-'+pickup_date[1]+'-'+pickup_date[2];
            pickup_date = moment(new Date(pickup_date)).format('YYYY-MM-DD');

            var return_date = data.dateTo.split('/');
            return_date = return_date[0]+'-'+return_date[1]+'-'+return_date[2];
            return_date = moment(new Date(return_date)).format("YYYY-MM-DD");
            
            showDate(pickup_date,return_date, is_change);
          }
        }
      }
    });

    $('#pickup_time').timepicker({
      'timeFormat': 'H:i',
      'minTime': '06:00 am',
      'maxTime': '11:30 pm'
    });

    $('#return_time').timepicker({
      'timeFormat': 'H:i',
      'minTime': '06:00 am',
      'maxTime': '11:30 pm'
    });
  }

  if($('.js-content').length)
  {
    /* Creating textarea only once, but not each time */
    let area = document.createElement('textarea');
    document.body.appendChild( area );
    area.style.display = "none";

    let content = document.querySelectorAll('.js-content');
    let copy    = document.querySelectorAll('.js-copy');

    for( let i = 0; i < copy.length; i++ ){
      copy[i].addEventListener('click', function(){
        area.style.display = "block";
        /* because the classes are paired, we can use the [i] index from the clicked button,
        to get the required text block */
        area.value = content[i].innerText;
        area.select();
        document.execCommand('copy');   
        area.style.display = "none";

        /* decorative part */
        this.innerHTML = 'คัดลอกแล้ว';
        /* arrow function doesn't modify 'this', here it's still the clicked button */
        setTimeout( () => this.innerHTML = "<i class=\"fa-regular fa-copy font-size-18\"></i>", 3000 );
      });
    }
  }

  if($('.js-content-en').length)
  {
    /* Creating textarea only once, but not each time */
    let area = document.createElement('textarea');
    document.body.appendChild( area );
    area.style.display = "none";

    let content = document.querySelectorAll('.js-content-en');
    let copy    = document.querySelectorAll('.js-copy-en');

    for( let i = 0; i < copy.length; i++ ){
      copy[i].addEventListener('click', function(){
        area.style.display = "block";
        /* because the classes are paired, we can use the [i] index from the clicked button,
        to get the required text block */
        area.value = content[i].innerText;
        area.select();
        document.execCommand('copy');   
        area.style.display = "none";

        /* decorative part */
        this.innerHTML = 'คัดลอกแล้ว';
        /* arrow function doesn't modify 'this', here it's still the clicked button */
        setTimeout( () => this.innerHTML = "<i class=\"fa-regular fa-copy font-size-18\"></i>", 3000 );
      });
    }
  }

  if($('.btn-cancel-booking').length)
  {
    $('.btn-cancel-booking').click(function(){
      $.ajax({
        type: 'post',
        url: baseUrl+'/modal-cancel-booking/'+lang+'/'+id_branch,
        data: {'_token': csrf, id_branch: id_branch, id_booking: $(this).data('id_booking'), booking_code: $(this).data('booking_code'),partner: $(this).data('partner')},
        success: function(res){
          $('#modal-data').html( res );
          $('#modal-data .modal').modal();
          $('.overlay').hide();
        }
      });
    });
  }

  if($('#search_id_brand').length)
  { 
    // เรียกใช้ฟังก์ชัน initializeCarSelection เพื่อเริ่มการทำงาน
    initializeCarSelection('#search_id_brand', '#search_id_car_model', '#car_license');
  }

  if($('#id_brand').length)
  { 
    // เรียกใช้ฟังก์ชัน initializeCarSelection เพื่อเริ่มการทำงาน
    initializeCarSelection('#id_brand', '#id_car_model', '#car_license', '.pickup-date', '.return-date');
    // --- ส่วนของการเรียกใช้งาน ---
    // 1. สร้างหรือดึง Instance ของ Tom Select ทั้งหมดอย่างปลอดภัย
    const brandTomSelect = getOrCreateTomSelect('#id_brand', { theme: "bootstrap4" });
    const modelTomSelect = getOrCreateTomSelect('#id_car_model', { theme: "bootstrap4" });
    const licenseTomSelect = getOrCreateTomSelect('#car_license', { theme: "bootstrap4" });
    const selected_car_model_id = document.getElementById('id_car_model').value;
    const params = {
        id_car_model: selected_car_model_id
    };
    // 2. สร้าง URL templates
    const apiUrlForModels = ApiConfig.getCarModelsUrl(baseUrl_root, lang, id_branch);
    const apiUrlForLicenses = ApiConfig.getCarLicensesUrl(baseUrl_root, lang, id_branch, params);

    // 3. "เชื่อม" การทำงานของ ยี่ห้อ -> รุ่น
    linkTomSelects(brandTomSelect, modelTomSelect, apiUrlForModels);

    // 4. "เชื่อม" การทำงานของ รุ่น -> ทะเบียน
    linkTomSelects(modelTomSelect, licenseTomSelect, apiUrlForLicenses);

    /*$("#id_car_model").change(function(){
      calPrice($('.pickup-date').val(), $('.return-date').val());
    });*/

    $("#car_license").change(function(){
      //Carinfo($(this).val());
      calPrice($('.pickup-date').val(), $('.return-date').val());
    });
  }

  if($('#pickup_location').length)
  {
    $('#pickup_location').change(function(){
      calPrice($('.pickup-date').val(), $('.return-date').val());
    });
  }

  if($('#return_location').length)
  {
    $('#return_location').change(function(){
      calPrice($('.pickup-date').val(), $('.return-date').val());
    });
  }

  if($('#pickup_time').length)
  {
    $('#pickup_time').change(function(){
      calPrice($('.pickup-date').val(), $('.return-date').val());
    });
  }

  if($('#return_time').length)
  {
    $('#return_time').change(function(){
      calPrice($('.pickup-date').val(), $('.return-date').val());
    });
  }

  if($('.daily-price').length)
  {
    $('.daily-price').change(function(){
      calDailyPrice();

      shortCalPrice();
    });
  }

  if($('.month-price').length)
  {
    $('.month-price').change(function(){
      calMonthlyPrice();
      
      shortCalPrice();
    });
  }

  if($('.week-price').length)
  {
    $('.week-price').change(function(){
      calWeeklyPrice();
      
      shortCalPrice();
    });
  }

  if($('.overtime_price').length)
  {
    $('.overtime_price').change(function(){
      shortCalPrice();
    });
  }

  if($('.return_other_branch_price').length)
  {
    $('.return_other_branch_price').change(function(){
      shortCalPrice();
    });
  }
  
  if($('.pickup_carfee').length)
  {
    $('.pickup_carfee').change(function(){
      shortCalPrice();
    });
  }

  if($('.return_carfee').length)
  {
    $('.return_carfee').change(function(){
      shortCalPrice();
    });
  }

  if($('.pickup_ot').length)
  {
    $('.pickup_ot').change(function(){
      shortCalPrice();
    });
  }

  if($('.return_ot').length)
  {
    $('.return_ot').change(function(){
      shortCalPrice();
    });
  }

  if($('.baby_seat_price').length)
  {
    $('.baby_seat_price').change(function(){
      shortCalPrice();
    });
  }

  if($('.insurance_price').length)
  {
    $('.insurance_price').change(function(){
      shortCalPrice();
    });
  }

  if($('.discount_price').length)
  {
    $('.discount_price').change(function(){
      shortCalPrice();
    });
  }

  if($('.damage_insurance_price').length)
  {
    $('.damage_insurance_price').change(function(){
      shortCalPrice();
    });
  }

  if($('#rent_car_type').length)
  {
    $('#rent_car_type').change(function(){
      var rent_car_type = $(this).val();
      var total_all_day = $('#total_all_day').val();
      var pickup_date = $('.pickup-date').val();
      var return_date = $('.return-date').val();
      var overtime = $('#overtime').val();
      var daily_all_price = 0;
      var weekly_all_price = 0;
      var day_no = $('#day-no').val();
      var data_date = ($('#data-date').val())?$('#data-date').val().split(','):'';
      var total_day = 0;

      if(rent_car_type==1)
      {
        if($('#is_week').val())
        {
          $('#is_week').val(0);
          $('.show-week').hide();
        }

        if($('#is_month').val())
        {
          $('#is_month').val(0);
          $('.show-month').hide();
        }
        
        $('.show-daily').show();
        $('#is_daily').val(1);

        $('.tr-daily-price').remove();

        var daylist = getDates(pickup_date, return_date); 

        daylist.pop();
        
        $.each(daylist,function(index, data_date){
          var dx = data_date.split('-');
          var dt = new Date(parseInt(dx[0]), parseInt(dx[1])-1, parseInt(dx[2]), 0, 0, 0, 0);
          var date_price = dx[2]+' '+m[parseInt(dx[1])]+' '+dx[0];

          $('.tb-daily-price').append('<tr class="tr-daily-price"><td><div class="checkbox" style="padding-top:0px;"><label><input type="checkbox" name="is_holiday['+data_date+']" value="1"></label></div></td><td>'+date_price+'</td><td><input type="text" name="daily_price['+data_date+']" class="form-control text-right daily-price" value="0"></td></tr>');

          total_day = total_day + 1;
        });

        $('.text-day-no').html(total_day);
        $('.text-all-daily-price').html(ReplaceNumberWithCommas(daily_all_price.toFixed(2)));
        $('#car-price-daily').val(0);

        $('.daily-price').change(function(){
          shortCalPrice();
        });
      }  

      if(rent_car_type==2)
      {
        $('#is_week').val(1);
        $('.show-week').show(); 

        if($('#is_daily').val()==1)
        {
          $('#is_daily').val(0);
          $('.show-daily').hide();
        }
        if($('#is_month').val()==1)
        {
          $('#is_month').val(0);
          $('.show-month').hide();
        }

        if((day_no>0)&&(total_all_day>7))
        {
          $('#is_daily').val(1);
          $('.show-daily').show();

          if($('#car-price-daily').val()==0)
          {
            var total_day = 0;
            $('#is_daily').val(1);
            $('.tr-daily-price').remove();
            $.each(data_date,function(index, data_date){
              var dx = data_date.split('-');
              var dt = new Date(parseInt(dx[0]), parseInt(dx[1])-1, parseInt(dx[2]), 0, 0, 0, 0);
              var date_price = dx[2]+' '+m[parseInt(dx[1])]+' '+dx[0];

              $('.tb-daily-price').append('<tr class="tr-daily-price"><td><div class="checkbox" style="padding-top:0px;"><label><input type="checkbox" name="is_holiday['+data_date+']" value="1"></label></div></td><td>'+date_price+'</td><td><input type="text" name="daily_price['+data_date+']" class="form-control text-right daily-price" value="0"></td></tr>');

              total_day = total_day + 1;
            });

            $('.text-day-no').html(total_day);
            $('.text-all-daily-price').html(ReplaceNumberWithCommas(daily_all_price.toFixed(2)));

            $('.daily-price').change(function(){
              shortCalPrice();
            });
          }
        }
        else
          $('.show-daily').hide();

        var total_week = (total_all_day<7)?1:nWeeks(new Date(pickup_date), new Date(return_date));
        
        $('.tr-week-price').remove();      
        for(var i=1; i<=total_week; i++)
          $('.tb-week-price').append('<tr class="tr-week-price"><td>'+i+'</td><td><input type="text" name="week_price['+i+']" class="form-control text-right week-price" value="0"></td></tr>');
  
        $('.text-week-no').html(total_week);
        $('.week-rent').val(total_week);
        $('.text-all-week-price').html(ReplaceNumberWithCommas(weekly_all_price.toFixed(2)));

        $('.week-price').change(function(){
          shortCalPrice();
        });
      }

      if(rent_car_type==3)
      {
        $('.show-month').show(); 
        $('#is_month').val(1);

        if($('#is_week').val()==1)
        {
          //$('#is_week').val(0);
          $('.show-week').show();
        }
        
        if((total_all_day>0)&&(total_all_day<30))
        {
          $('#is_week').val(0);
          $('.show-week').hide();

          $('#is_daily').val(0);
          $('.show-daily').hide();
        }
        else
        {
          if($('#is_daily').val()==1)
          {
            $('.show-daily').show();

            if($('#car-price-daily').val()==0)
            {
              $('.tr-daily-price').remove();
              $.each(data_date,function(index, data_date){
                var dx = data_date.split('-');
                var dt = new Date(parseInt(dx[0]), parseInt(dx[1])-1, parseInt(dx[2]), 0, 0, 0, 0);
                var date_price = dx[2]+' '+m[parseInt(dx[1])]+' '+dx[0];

                $('.tb-daily-price').append('<tr class="tr-daily-price"><td><div class="checkbox" style="padding-top:0px;"><label><input type="checkbox" name="is_holiday['+data_date+']" value="1"></label></div></td><td>'+date_price+'</td><td><input type="text" name="daily_price['+data_date+']" class="form-control text-right daily-price" value="0"></td></tr>');

                total_day = total_day + 1;
              });

              $('.text-day-no').html(total_day);
              $('.text-all-daily-price').html(ReplaceNumberWithCommas(daily_all_price.toFixed(2)));

              $('.daily-price').change(function(){
                shortCalPrice();
              });
            }
          }
        }
        

        var total_month = (total_all_day<30)?1:nWeeks(new Date(pickup_date), new Date(return_date));
        $('.tr-month-price').remove();      
        for(var i=1; i<=total_month; i++)
          $('.tb-month-price').append('<tr class="tr-month-price"><td>'+i+'</td><td><input type="text" name="month_price['+i+']" class="form-control text-right month-price" value="0"></td></tr>');
  
        $('.text-month-no').html(total_month);
        $('.month-rent').val(total_month);
        $('.text-all-month-price').html(ReplaceNumberWithCommas(weekly_all_price.toFixed(2)));

        $('.month-price').change(function(){
          shortCalPrice();
        });
      }
    });
  }
});