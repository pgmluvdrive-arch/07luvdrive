function cal_baby_seat(baby_seat_price,baby_seat_num)
{
  var grace_period_hours = parseInt($("#grace_period_hours").val());
  var total_day = (grace_period_hours>4)?parseInt($('#total_all_day').val())+1:$('#total_all_day').val();
  var car_price = parseFloat($("#price").val());
  var total_ot = parseFloat($("#pickup_ot_price").val())+parseFloat($("#return_ot_price").val());
  var grace_period_price = parseFloat($("#grace_period_price").val());
  var total_carfee = parseFloat($("#pickup_carfee").val())+parseFloat($("#return_carfee").val());
  var insurance_price = $("#insurance_price").val()?parseFloat($("#insurance_price").val()):0;
  var damage_insurance_price = parseFloat($("#damage_insurance_price").val());
  var promotion_price = $('#promotion_price').val()?parseFloat($('#promotion_price').val()):0;
  var vat = parseFloat($("#vat").val());
  var total_price = parseFloat($("#total_price").val()); 
  var baby_seat_price = baby_seat_price*total_day;
  var car_price_discount = parseFloat(car_price-promotion_price);
  var total = parseFloat(car_price_discount+grace_period_price+total_carfee+insurance_price+baby_seat_price+total_ot);

  var car_vat = (total * 7) / 100;
  total_price = total + car_vat + damage_insurance_price;

  $('#baby_seat_price').val(baby_seat_price);
  $('#baby_seat_no').val(baby_seat_num);
  $('#baby_seat_day').val(total_day);
  $("#vat").val(car_vat);
  $("#total_price").val(total_price);

  $('.text-baby-seat-price').html('฿ ' + ReplaceNumberWithCommas(baby_seat_price.toFixed(2)));
  $(".text-vat").html(ReplaceNumberWithCommas(car_vat.toFixed(2)));
  $(".text-total-price").html('฿ ' + ReplaceNumberWithCommas(total_price.toFixed(2)));
}

function cal_insurance_price(insurance_price)
{
  var car_price = parseFloat($("#price").val());
  var total_ot = parseFloat($("#pickup_ot_price").val())+parseFloat($("#return_ot_price").val());
  var grace_period_hours = parseInt($("#grace_period_hours").val());
  var grace_period_price = parseFloat($("#grace_period_price").val());
  var total_carfee = parseFloat($("#pickup_carfee").val())+parseFloat($("#return_carfee").val());
  var damage_insurance_price = parseFloat($("#damage_insurance_price").val());
  var promotion_price = $('#promotion_price').val()?parseFloat($('#promotion_price').val()):0;
  var vat = parseFloat($("#vat").val());
  var total_price = parseFloat($("#total_price").val()); 
  var baby_seat_price = $('#baby_seat_price').val()?parseFloat($('#baby_seat_price').val()):0;
  var total_day = (grace_period_hours>4)?parseInt($('#total_all_day').val())+1:$('#total_all_day').val();
  var insurance_price = insurance_price*total_day;
  var car_price_discount = parseFloat(car_price-promotion_price);
  var total = parseFloat(car_price_discount+grace_period_price+total_carfee+insurance_price+baby_seat_price+total_ot);

  var car_vat = (total * 7) / 100;
  total_price = total + car_vat + damage_insurance_price;

  $('#insurance_tpye').val('SLDW');
  $('#insurance_price').val(insurance_price);
  $('#insurance_day').val(total_day);
  $("#vat").val(car_vat);
  $("#total_price").val(total_price);

  $('.text-sldw-price').html('฿ ' + ReplaceNumberWithCommas(insurance_price.toFixed(2)));
  $(".text-vat").html(ReplaceNumberWithCommas(car_vat.toFixed(2)));
  $(".text-total-price").html('฿ ' + ReplaceNumberWithCommas(total_price.toFixed(2)));
}

$(function(){
  var csrf = $('meta[name="csrf-token"]').attr('content');

  if($('#is_booking').val()==0)
    notify_message($('#message').val(), 'not-found')

  $('.btn-show-code').click(function(){
    $('#content').empty();

    $.ajax({
      type: 'post',
      url: baseUrl+'/show-code/'+lang,
      data: {'_token': csrf},
      beforeSend: function(){
        $('.box-loading').show().html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5></div>');
      },
      success: function(res){
        //console.log(res);
        $('.box-loading').hide().empty();
       
        $('.show-box-popup').html(res).fadeIn('100');

        $('.btn-use-code').click(function(){
          $('#id_promotion').val($(this).data('id_promotion'));
          $('#id_customer_exchange').val($(this).data('id_customer_exchange'));
          $('#promotion_code').val($(this).data('promotion_code'));
          $('#promotion_type').val($(this).data('promotion_type'));
          $('#promotion_price').val($(this).data('promotion_price'));

          close_popup($(this).data('box_class'));
        });

        $('.close-popup').click(function(){
          close_popup($(this).data('box_class'));
        });
      }
    });
  });

  if($('#tax_province').length)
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

  $('.btn-discount').click(function(){
    var id_branch = $('#id_branch').val();
    var promotion_code = $('#promotion_code').val();
    var promotion_type = $('#promotion_type').val()?$('#promotion_type').val():'';
    var pickup_date = $('.pickup_date').val();
    var pickup_time = $('.pickup_time').val();
    var return_date = $('.return_date').val();
    var return_time = $('.return_time').val();
    var pickup_location = $('.pickup_location_booking').val();
    var return_location = $('.return_location_booking').val();
    var pickup_carfee = $('#pickup_carfee').val();
    var return_carfee = $('#return_carfee').val();
    var id_car_model = $('#id_car_model').val();
    var id_car_model_type = $('#id_car_model_type').val();
    var car_generation = $('#car_generation').val();
    var total_holiday = $('#total_holiday').val();
    var car_price = parseFloat($("#price").val());
    var total_ot = parseFloat($("#pickup_ot_price").val())+parseFloat($("#return_ot_price").val());
    var grace_period_price = parseFloat($("#grace_period_price").val());
    var total_carfee = parseFloat($("#pickup_carfee").val())+parseFloat($("#return_carfee").val());
    var baby_seat_price = $('#baby_seat_price').val()?parseFloat($('#baby_seat_price').val()):0;
    var insurance_price = $("#insurance_price").val()?parseFloat($("#insurance_price").val()):0;
    var damage_insurance_price = parseFloat($("#damage_insurance_price").val());
    var vat = parseFloat($("#vat").val());
    var total_price = parseFloat($("#total_price").val()); 
    var total_day = $('.total_day').val();
    
    if(promotion_code)
    {
      if(id_branch==1)
      {
        if( ($('#total_week').val()>=1)||($('#total_month').val()>=1) )
          notify_message('ขออภัยค่ะ โค้ดส่วนลดนี้สำหรับราคารายวันเท่านั้นค่ะ');
        else
        {
          $.ajax({
            type: 'post',
            url: baseUrl+'/check-promotion/'+lang,
            data: {'_token': csrf, id_branch:id_branch, promotion_code:promotion_code, promotion_type:promotion_type, pickup_date:pickup_date, pickup_time:pickup_time, return_date:return_date, return_time:return_time, pickup_location:pickup_location, return_location:return_location, id_car_model:id_car_model, id_car_model_type:id_car_model_type, car_generation:car_generation, pickup_carfee:pickup_carfee, return_carfee:return_carfee, total_day:total_day, total_holiday:total_holiday},
            dataType: 'json',
            beforeSend: function(){
              //$('.content-loading').html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5></div>');
            },
            success: function(res){        
              //$('.content-loading').empty();
              if(res.is_use==1)
              {
                var car_price_discount = parseFloat(car_price-res.promotion_amount);
                var total = parseFloat(car_price_discount+grace_period_price+total_carfee+insurance_price+baby_seat_price+total_ot);
                var car_vat = (total * 7) / 100;
                total_price = total + car_vat + damage_insurance_price;

                $('#text-promotion').html(res.promotion_title);
                $('#text-discount-promotion').html('<div class="text-danger">฿ -'+(ReplaceNumberWithCommas(parseInt(res.promotion_amount).toFixed(2)))+'</div>');
                $(".text-vat").html(ReplaceNumberWithCommas(car_vat.toFixed(2)));
                $(".text-total-price").html('฿ ' + ReplaceNumberWithCommas(total_price.toFixed(2)));

                if(promotion_type=='reward_code')
                  $('#id_customer_exchange').val(res.id_promotion);

                if(res.promotion_type)
                  promotion_type = res.promotion_type;
                
                $('#promotion_price').val(res.promotion_amount);
                $('#promotion_type').val(promotion_type);
                $('#id_promotion').val(res.id_promotion);

                $("#vat").val(car_vat); 
                $("#total_price").val(total_price);

                $('#is_use_code').val(1);
              }
              else
              {
                if(res.message)
                  notify_message(res.message);
                else
                  notify_message('ขออภัยค่ะ ไม่พบโค้ดส่วนลดของท่าน');

                $('#id_customer_exchange').val('');
                $('#promotion_price').val('');
                $('#promotion_type').val('');
                $('#id_promotion').val('');
                $('#promotion_code').val('');
                $('#is_use_code').val(0);
              }
            }
          });
        }      
      }
      else
        notify_message('ขออภัยค่ะ โค้ดส่วนลดนี้ไม่เข้าร่วมกับสถานที่ที่ท่านเลือกค่ะ');
    }
    else
      notify_message('ขออภัยค่ะ กรุณากรอกโค้ดส่วนลด');
  });

  $('#baby_seat').click(function(){
    var baby_seat_price = parseInt($(".baby_seat_no").val());
    var baby_seat_num = parseInt($("option:selected", $(".baby_seat_no")).data("display"));

    if ($(this).is(":checked")) 
    {
      $(".baby_seat_no").change(function () {
        baby_seat_price = parseInt($(this).val());
        baby_seat_num = parseInt($("option:selected", this).data("display"));
        
        cal_baby_seat(baby_seat_price,baby_seat_num);
      });
      cal_baby_seat(baby_seat_price,baby_seat_num);
    }
    else
    {
      baby_seat_price = 0;
      baby_seat_num = 0;
      cal_baby_seat(baby_seat_price,baby_seat_num);
    }
  });

  $('#choose_insurance_price').click(function(){
    var insurance_price = parseInt($("#choose_insurance_price").val());

    if ($(this).is(":checked")) 
      cal_insurance_price(insurance_price);
    else
    {
      insurance_price = 0;
      cal_insurance_price(insurance_price);
    }
  });

  if($('#frm-booking').length)
  {
    if($('#g-recaptcha-response').length)
    {
      setInterval(function(){
        grecaptcha.ready(function() {
            grecaptcha.execute('6LdKiuEZAAAAAA6Gc9x9OrntWI0raEzAfgWKzth4', {action: 'booking'}).then(function(token) {
                document.getElementById('g-recaptcha-response').value = token;
            });
        });
       }, 3000); //you can set timeout for expired.
    }

    $('#accept_privacy_policy').click(function(){
      $.ajax({
        type: 'post',
        url: baseUrl+'/show-privacy-policy/'+lang,
        data: {'_token': csrf},
        beforeSend: function(){
          $('.box-loading').show().html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5></div>');
        },
        success: function(res){
          //console.log(res);
          $('.box-loading').hide().empty();
         
          $('.show-box-popup').show().html(res);

          $('.btn-accept').click(function(){
            $(".accept").prop("checked", true);

            $('.show-box-popup').hide().empty();
          });

          $('.close').click(function(){
            $('.show-box-popup').hide().empty();
          });
        }
      });
    });


    $('#btn-booking').click(function(e){
      var form = $('#frm-booking')[0];
      var g_recaptcha = $('#g-recaptcha-response').val(); 

      if (form.checkValidity() === false) {
          e.preventDefault();
          e.stopPropagation();
      }
      else
      {
        if(($('#is_use_code').val()==1)&&($('#id_promotion').val()))
        {
          $('.box-alert-message').empty();
          if(g_recaptcha)
          {
            notify_message('กรุณารอสักครู่ ระบบกำลังบันทึกข้อมูลค่ะ อย่ารีเฟรชหน้าจอ หรือ กดปุ่มใดๆ นะคะ', 'submit');

            setTimeout( function () { 
              form.submit();
            }, 3000);
          }
        }
        else
        if(($('#is_use_code').val()==0)&&($('#id_promotion').val()))
          notify_message('กรุณากดที่ปุ่ม ใช้ส่วนลด ค่ะ');
        else
        {
          if(g_recaptcha)
          {
            notify_message('กรุณารอสักครู่ ระบบกำลังบันทึกข้อมูลค่ะ อย่ารีเฟรชหน้าจอ หรือ กดปุ่มใดๆ นะคะ', 'submit');

            setTimeout( function () { 
              form.submit();
            }, 3000);
          }
        }
      }
        
      form.classList.add('was-validated');

      return false;
    });
  }

});