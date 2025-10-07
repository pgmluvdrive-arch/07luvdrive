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
  
  //pickup date
  dx_pickup_date = new Date(pickup_date);
  dt_pickup_date = dx_pickup_date.getFullYear()+"-"+pad("00",(dx_pickup_date.getMonth()+1),true)+"-"+pad("00",dx_pickup_date.getDate(),true)
  new_pickup_date = dt_pickup_date.split('-');
  //console.log(dt_pickup_date);
  $('.pickup-date').val(dt_pickup_date);
  $('#pickup_date').val(new_pickup_date[2]+'/'+new_pickup_date[1]+'/'+new_pickup_date[0]);

  //return date
  dx_return_date = new Date(return_date);
  dt_return_date = dx_return_date.getFullYear()+"-"+pad("00",(dx_return_date.getMonth()+1),true)+"-"+pad("00",dx_return_date.getDate(),true)
  new_return_date = dt_return_date.split('-');

  $('.return-date').val(dt_return_date);
  $('#return_date').val(new_return_date[2]+'/'+new_return_date[1]+'/'+new_return_date[0]);
}

function get_location(csrf, id_province, id_location_type, select_pickup, select_return) {
  $.ajax({
    type: 'post',
    url: baseUrl+'/car-location/'+lang,
    data: {'_token': csrf, province:id_province, id_location_type:id_location_type, select_pickup:select_pickup, select_return:select_return},
    beforeSend: function(){
      $('.location-loading').html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5></div>');
    },
    success: function(res){
      $('.location-loading').hide();      

      $('.show_location').html(res).fadeIn('100');

      $('.btn_province_location').click(function(){
        get_location(csrf, $(this).data('id_province'), $(this).data('id_location_type'), $(this).data('select_pickup'), $(this).data('select_return'));
      });

      $('.btn_location_type').click(function(){
        get_location(csrf, $(this).data('id_province'), $(this).data('id_location_type'), $(this).data('select_pickup'), $(this).data('select_return'));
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

      $('.close-location-box').click(function() {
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
          $('#modal-data .modal').modal();
          $('.overlay').hide();
        }, 1000);
      }
    }
  });
}

$(function(){
  var csrf = $('meta[name="csrf-token"]').attr('content');

  $('[data-toggle="tooltip"]').tooltip();
  
  //loading
  window.addEventListener("load", function(){
    $('.load-wrap').hide();

    if($('.modal-hbd').length)
    { 
      if($('#id_customer').val())
      {
        modalHBD(csrf, $('#id_customer').val());
      }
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
    value: moment(new Date($('.pickup-date').val())).format('YYYY/MM/DD')+'-'+moment(new Date($('.return-date').val())).format('YYYY/MM/DD'),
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

  if($('.btn-submit-search').length)
  {
    $('.btn-submit-search').click(function(){
      var form = $('#frm-search')[0];
      
      setTimeout(function(){
        $('.load-wrap').show();
      }, 300);   
      
      form.submit();  
    });
  }

  if($('.btn_edit_booking').length)
  {
    $('.btn_edit_booking').click(function(){
      $('.show-box-search').addClass('search-fade');
      $('.search-fade').show();
      $('.show-box-search-close').show();
      $('.close_search').show();
      $('.show-box-search').css("padding","5% 5%");
      $('.show-box-search').css("z-index","99");
    });

    $('.close_search').click(function(){
      $('.show-box-search-close').css('display','none');
      $('.show-box-search').removeClass('search-fade');
      $('.show-box-search').css("padding","0");
      $('.search-fade').hide();
      $('.close_search').hide();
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
