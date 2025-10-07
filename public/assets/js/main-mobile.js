function notify_message(message, notify_type){
  var csrf = $('meta[name="csrf-token"]').attr('content');
  
  $.ajax({
    type: 'post',
    url: baseUrl+'/notify-message/'+lang,
    data: {'_token': csrf, message: message, notify_type: notify_type},
    success: function(res){
      $('#modal-data').html( res );
      $('#modal-data .modal').modal();
      $('.overlay').hide();
    }
  });
}

function close_popup(box_class) {
  $('.'+box_class).hide();
  $('.show-'+box_class).html('');
}

function ReplaceNumberWithCommas(number) {
    //Seperates the components of the number
    var n= number.toString().split(".");
    //Comma-fies the first part
    n[0] = n[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    //Combines the two sections
    return n.join(".");
} 

function copy_text(element)
{
  var $temp = $("<input>");

  $("body").append($temp);
  $(element).text()?$temp.val($(element).text()).select():$temp.val($(element).val()).select();
  document.execCommand("copy");
  $temp.remove();

  alert('คัดลอกเรียบร้อยแล้ว');
}

function pad(pad, str, padLeft) {
  if (typeof str === 'undefined') 
    return pad;
  if (padLeft) {
    return (pad + str).slice(-pad.length);
  } else {
    return (str + pad).substring(0, pad.length);
  }
}

function showDate(pickup_date, return_date)
{
  m = ["","ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค."];
  m_en = ["","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
  
  //pickup date
  dx_pickup_date = new Date(pickup_date);
  dt_pickup_date = dx_pickup_date.getFullYear()+"-"+pad("00",(dx_pickup_date.getMonth()+1),true)+"-"+pad("00",dx_pickup_date.getDate(),true)
  new_pickup_date = dt_pickup_date.split('-');
  //console.log(dt_pickup_date);
  $('.pickup-date').val(dt_pickup_date);
  $('#pickup_date').val(new_pickup_date[2]+'/'+new_pickup_date[1]+'/'+new_pickup_date[0]);
  $('.text-pickup-date').html(new_pickup_date[2]);

  if(lang=='th')
    $('.text-pickup-month').html(m[parseInt(new_pickup_date[1])]+' '+new_pickup_date[0]);
  else
    $('.text-pickup-month').html(m_en[parseInt(new_pickup_date[1])]+' '+new_pickup_date[0]);

  //return date
  dx_return_date = new Date(return_date);
  dt_return_date = dx_return_date.getFullYear()+"-"+pad("00",(dx_return_date.getMonth()+1),true)+"-"+pad("00",dx_return_date.getDate(),true)
  new_return_date = dt_return_date.split('-');

  $('.return-date').val(dt_return_date);
  $('#return_date').val(new_return_date[2]+'/'+new_return_date[1]+'/'+new_return_date[0]);
  $('.text-return-date').html(new_return_date[2]);

  if(lang=='th')
    $('.text-return-month').html(m[parseInt(new_return_date[1])]+' '+new_return_date[0]);
  else
    $('.text-return-month').html(m_en[parseInt(new_return_date[1])]+' '+new_return_date[0]);
}

function get_location(csrf, id_province, id_location_type, select_pickup, select_return) 
{
  $.ajax({
    type: 'post',
    url: baseUrl+'/car-location/'+lang,
    data: {'_token': csrf, province:id_province, id_location_type:id_location_type, select_pickup:select_pickup, select_return:select_return},
    success: function(res){
      $('.show_location').html(res).fadeIn('100');

      $('.btn_province_location').click(function(){
        $('.location-menu').hide();
        $('.location_content').show();
        $('.text-province-name').html('< '+$(this).data('province_name'));

        get_loction_content(csrf, $(this).data('id_province'), $(this).data('id_location_type'), $(this).data('select_pickup'), $(this).data('select_return'));

        $('.province_back').click(function(){
          $('.location-menu').show();
          $('.location_content').hide();
        });
      });

      $('.btn_location_type').click(function(){
        get_loction_content(csrf, $(this).data('id_province'), $(this).data('id_location_type'), $(this).data('select_pickup'), $(this).data('select_return'));
      });

      $('.close-location-box').click(function() {
        $('.show_location').hide();
        $('.show_location').html('');
      });
    }
  });
}

function get_loction_content(csrf, id_province, id_location_type, select_pickup, select_return)
{
  $.ajax({
    type: 'post',
    url: baseUrl+'/car-location-type/'+lang,
    data: {'_token': csrf, province:id_province, id_location_type:id_location_type, select_pickup:select_pickup, select_return:select_return},
    success: function(res){
      $('.location-menu').hide();
      $('.location_content').show();
      $('.box-location-type').html(res).fadeIn('100');

      $('.btn_location_type').click(function(){
        get_loction_content(csrf, $(this).data('id_province'), $(this).data('id_location_type'), $(this).data('select_pickup'), $(this).data('select_return'));
      });

      $('.select_location').click(function(){
        if(select_pickup==1)
        {
          $('.pickup_location').val($(this).data('id_car_location'));
          $('#pickup_location').val($(this).data('car_location_title'));
          $('#pickup_location').attr('data-id_province', $(this).data('id_province'));
          $('#pickup_location').attr('data-id_location_type', $(this).data('id_location_type'));
        }
        else
        if(select_return==1)
        {
          $('.return_location').val($(this).data('id_car_location'));
          $('#return_location').val($(this).data('car_location_title'));
          $('#return_location').attr('data-id_province', $(this).data('id_province'));
          $('#return_location').attr('data-id_location_type', $(this).data('id_location_type'));
        }

        $('.show_location').hide();
        $('.show_location').html('');
      });
    }
  });
}

function get_random_code(csrf)
{
  $.ajax({
    type: 'post',
    url: baseUrl+'/promotion/code-success/'+lang,
    data: {'_token': csrf},
    success: function(res){
      $('.show-random-code').addClass('search-fade');
      $('.search-fade').show();
      $('.show-random-code').html(res).fadeIn('100');

      $('.close_random').click(function() {
        $('.show-random-code').hide();
        $('.show-random-code').html('');

        location.reload();
      }); 
    }
  });
}

function get_timezone()
{
  var hours = $('#pickup_time').val();
  arr_hours = hours.split(':');
  hours = parseInt(arr_hours[0]);
  var mid = 'am';

  if(hours>=12)
    mid='pm';
          
  $('.text-pickup-timezone').html(mid);

  var hours_return = $('#return_time').val();
  arr_hours_return = hours_return.split(':');
  hours_return = parseInt(arr_hours_return[0]);
  var mid_return = 'am';

  if(hours_return>=12)
    mid_return='pm';
          
  $('.text-return-timezone').html(mid_return);
}

function modalHBD(csrf, id_customer)
{
  $.ajax({
    type: 'post',
    url: baseUrl+'/happy-birthday-gift/'+lang,
    data: {'_token': csrf, id_customer:id_customer},
    async: false,
    success: function(res){
      if(res.exchange)
        console.log(res.exchange);
      else
      {
        setTimeout(function() {
          $('#modal-data').html( res );
          $('#modal-data .modal').modal({backdrop: 'static',keyboard: false});
          $('.overlay').hide();
        }, 1000);
      }
    }
  });
}

$(function(){
  var csrf = $('meta[name="csrf-token"]').attr('content');
  //loading
  window.addEventListener("load", function(){
    $('.load-wrap').hide();

    if($('.modal-hbd').length)
    { 
      if($('#id_customer').val())
        modalHBD(csrf, $('#id_customer').val());
    }
  });

  AOS.init({
    easing: 'ease-in-out-sine'
  });

  if($('.website-link').length)
  {
    $('.website-link').click(function(){
      window.open('https://luvdrive.com/th', '_blank');
    });
  }

  if($('.line-link').length)
  {
    $('.line-link').click(function(){
      window.open('https://lin.ee/IScREC0', '_blank');
    });
  }

  if($('.facebook-link').length)
  {
    $('.facebook-link').click(function(){
      window.open('https://www.facebook.com/luvdrive', '_blank');
    });
  }

  if($('.instagram-link').length)
  {
    $('.instagram-link').click(function(){
      window.open('https://www.instagram.com/luvdrivecarrent', '_blank');
    });
  }

  if($('.tiktok-link').length)
  {
    $('.tiktok-link').click(function(){
      window.open('https://www.tiktok.com/@luvdrive_carrent', '_blank');
    });
  }

  if($('.youtube-link').length)
  {
    $('.youtube-link').click(function(){
      window.open('https://www.youtube.com/@luvdrive', '_blank');
    });
  }
  
  if($('#menu_open').length)
  {
    $('#menu_open').click(function(){
      $('.menu-mobile').css("left","0");
    });

    $('.close_menu').click(function(){
      $('.menu-mobile').css("left","-100%");
    });
  }

  $(window).scroll(function() {
    // scrollToTop is not a function - changed to scrollTop
    if ($(this).scrollTop() > 75)
      $('#scrollToTop').fadeIn();
    else
      $('#scrollToTop').fadeOut();
  }).trigger('scroll');
  
  $('#pickup_location').click(function() {
    $('.location-loading').show();
    $('.show_location').html('');

    get_location(csrf, $(this).attr('data-id_province'), $(this).attr('data-id_location_type'), $(this).data('select_pickup'), $(this).data('select_return'));
  });

  $('#return_location').click(function() {
    $('.location-loading').show();
    $('.show_location').html('');

    get_location(csrf, $(this).attr('data-id_province'), $(this).attr('data-id_location_type'), $(this).data('select_pickup'), $(this).data('select_return'));
  });
  
  showDate($('.pickup-date').val(), $('.return-date').val());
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
    minDate: ( moment(new Date()).format('YYYY/MM/DD') ==  moment(new Date($('.pickup-date').val())).format('YYYY/MM/DD') )?moment(new Date($('.pickup-date').val())).format('YYYY/MM/DD'):'today',
    range: true, 
    value: moment(new Date($('.pickup-date').val())).format('YYYY/MM/DD')+'-'+moment(new Date($('.return-date').val())).format('YYYY/MM/DD'),
    clearBtn: true,
    events: {
      dateChanged: function (data) {
        if(data.dateFrom&&data.dateTo)
        {
          var pickup_date = data.dateFrom.split('/');
          pickup_date = pickup_date[0]+'-'+pickup_date[1]+'-'+pickup_date[2];
          pickup_date = moment(new Date(pickup_date)).format('YYYY-MM-DD');

          var return_date = data.dateTo.split('/');
          return_date = return_date[0]+'-'+return_date[1]+'-'+return_date[2];
          return_date = moment(new Date(return_date)).format("YYYY-MM-DD");
          
          showDate(pickup_date,return_date);
        }
      }
    }
  });

  if(lang=='th')
  {
    $('.text-pickup-timezone').html('น.');
    $('.text-return-timezone').html('น.');
  }
  else
    get_timezone();
    
  $('#pickup_time').timepicker({
    'timeFormat': 'H:i',
    'minTime': '06:00 am',
    'maxTime': '11:30 pm',
  }).change(function(){
    if(lang=='th')
      $('.text-pickup-timezone').html('น.');
    else
      get_timezone();
  });

  $('#return_time').timepicker({
    'timeFormat': 'H:i',
    'minTime': '06:00 am',
    'maxTime': '11:30 pm'
  }).change(function(){
    if(lang=='th')
      $('.text-return-timezone').html('น.');
    else
      get_timezone();
  });

  if($('.btn-login').length)
  {
    $('.btn-login').click(function(){
      $.ajax({
        type: 'post',
        url: baseUrl+'/show-sign-in/'+lang,
        data: {'_token': csrf, url:$(this).data('url'), id_branch:$(this).data('id_branch'), id_brand:$(this).data('id_brand'), id_car_model:$(this).data('id_car_model'), id_car_model_year:$(this).data('id_car_model_year'), car_generation:$(this).data('car_generation'), id_model_type:$(this).data('id_model_type'), pickup_location:$(this).data('id_pickup_location'), return_location:$(this).data('id_return_location'), pickup_date:$(this).data('pickup_date'), return_date:$(this).data('return_date'), pickup_time:$(this).data('pickup_time'), return_time:$(this).data('return_time'), pickup_location_title:$(this).data('pickup_location_title'), return_location_title:$(this).data('return_location_title')},
        success: function(res){
          $('#modal-data').html( res );
          $('#modal-data .modal').modal();
          $('.overlay').hide();          
        }
      });
    });
  }

  if($('.btn_edit_booking').length)
  {
    $('.btn_edit_booking').click(function(){
      $.ajax({
        type: 'post',
        url: baseUrl+'/popup-search/'+lang,
        data: {'_token': csrf, id_branch:$(this).data('id_branch'), pickup_date:$(this).data('pickup_date'), pickup_time:$(this).data('pickup_time'), return_date:$(this).data('return_date'), return_time:$(this).data('return_time'), pickup_location:$(this).data('pickup_location'), return_location:$(this).data('return_location'), pickup_location_title:$(this).data('pickup_location_title'), return_location_title:$(this).data('return_location_title')},
        success: function(res){
          $('.show-box-search').html(res).fadeIn('100');
          $('.edit_search_box').css("bottom","0");

          $('#pickup_location').click(function() {
            $('.location-loading').show();
            $('.show_location').html('');

            get_location(csrf, $(this).attr('data-id_province'), $(this).attr('data-id_location_type'), $(this).data('select_pickup'), $(this).data('select_return'));
          });

          $('#return_location').click(function() {
            $('.location-loading').show();
            $('.show_location').html('');

            get_location(csrf, $(this).attr('data-id_province'), $(this).attr('data-id_location_type'), $(this).data('select_pickup'), $(this).data('select_return'));
          });

          duDatepicker('#calendar-rent', {
            auto: true,
            format: 'yyyy/mm/dd', 
            theme: 'orange',
            minDate: 'today',
            range: true, 
            clearBtn: true,
            events: {
              dateChanged: function (data) {
                if(data.dateFrom&&data.dateTo)
                {
                  var pickup_date = data.dateFrom.split('/');
                  pickup_date = pickup_date[0]+'-'+pickup_date[1]+'-'+pickup_date[2];
                  pickup_date = moment(new Date(pickup_date)).format('YYYY-MM-DD');

                  var return_date = data.dateTo.split('/');
                  return_date = return_date[0]+'-'+return_date[1]+'-'+return_date[2];
                  return_date = moment(new Date(return_date)).format("YYYY-MM-DD");
                  
                  showDate(pickup_date,return_date);
                }
              }
            }
          });

          showDate($('.pickup-date').val(), $('.return-date').val());
          //pickup date 
          $('#pickup_date').click(function(){
            duDatepicker('#calendar-rent','show');
          });
          
          //return date
          $('#return_date').click(function(){
            duDatepicker('#calendar-rent','show');
          });

          $('#pickup_time').timepicker({
            'timeFormat': 'H:i',
            'minTime': '06:00 am',
            'maxTime': '11:30 pm',
          });

          $('#return_time').timepicker({
            'timeFormat': 'H:i',
            'minTime': '06:00 am',
            'maxTime': '11:30 pm'
          });

          $('.close_search').click(function(){
            $('.show-box-search').hide();
          });
        }
      });

      $('.close_search').click(function(){
        $('.show-box-search').hide();
      });
    });
  }

  if($('.btn-random-reward').length)
  {
    var id_customer = $('#id_customer').val();
    var is_exchange = $('#is_exchange').val();

    $('.btn-random-reward').click(function() {
      if(id_customer)
      {
        if(is_exchange==1)
          notify_message('ขออภัยค่ะ ท่านได้เข้าร่วมกิจกรรมครั้งนี้แล้ว สามารถตรวจสอบของรางวัลได้ที่เมนูโค้ดส่วนลดของฉันค่ะ')
        else
          $.ajax({
            type: 'post',
            url: baseUrl+'/promotion/waiting/'+lang,
            data: {'_token': csrf},
            success: function(res){
                $('.show-random-code').addClass('search-fade');
                $('.search-fade').show();
                $('.show-random-code').html(res).fadeIn('100'); 

                $(".box-waiting").animate({
                    opacity:1
                }, 3000, function() {
                  $('.box-waiting').hide();
                  get_random_code(csrf);
                }); 
            }
          });
      }
      else
        notify_message('ขออภัยค่ะ กรุณาเข้าสู่ระบบ หรือ สมัครสมาชิกเพื่อลุ้นรับส่วนลดค่ะ');
    });
  }

  if($('.progressbar').length)
  {
    var x =0 ;
    var a = $('.progressbar li')
    if($('.active').length==3)
    {
      while ( x < 3) {
        a[x].classList.add("active");
        if (x == 2) {
          $('#status-step-1 .mascot-img').hide();
          $('#status-step-2 .mascot-img').addClass("left-transition-step3");
        }
        x++;
      }
    }
    else
    if($('.active').length==2)
    {
      while ( x < 2) {
        a[x].classList.add("active");
        if (x == 1) {
          $('#status-step-2 .mascot-img').hide();
          $('#status-step-1 .mascot-img').addClass("left-transition-step2");
        }
        x++;
      }
    }
  }
});
