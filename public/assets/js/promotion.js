function shuffle(array) {
    let counter = array.length;

    // While there are elements in the array
    while (counter > 0) {
        // Pick a random index
        let index = Math.floor(Math.random() * counter);

        // Decrease counter by 1
        counter--;

        // And swap the last element with it
        let temp = array[counter];
        array[counter] = array[index];
        array[index] = temp;
    }
    
    return array;
}
function check_dup(arr_old, new_arr)
{
  var arr_index_dup = [];
  for(var n=0; n<arr_old.length; n++)
  {
    if(arr_old[n]==new_arr[n])
      arr_index_dup.push(n);
  }

  return arr_index_dup;
}

function swap(arr_index_dup, new_arr) {
  $.each(arr_index_dup, function(i, v) {
    index_swap = ((v+2)>5)?0:v+2;

    [new_arr[v], new_arr[index_swap]] = [new_arr[index_swap], new_arr[v]];
  });

  return new_arr;
}

function couple(arr)
{
  var arr_couple = [];
  $.each(arr, function(i, v) {
    arr_couple[i] = arr[i]+', '+( ((i+1)>5)?1:arr[i+1] );
  });

  return arr_couple;
}

function check_dup_couple(arr_old, new_arr, arr_old_couple, arr_new_couple)
{
  var arr_index_dup = check_dup(arr_old,new_arr);
  var arr_dup_couple = [];
  var unique = $.grep(arr_new_couple, function(element) {
    if ($.inArray(element, arr_old_couple) !== -1)
      swap(arr_index_dup, new_arr);
  });

  return arr_dup_couple;
}

$(function(){
  var csrf = $('meta[name="csrf-token"]').attr('content');

  $('.btn-open-box').click(function(){
    //$('.gift').removeClass('animation-shake-05');

    if($('#id_customer').val())
    {
      if($('.word').val())
      {
        var word = $('.word').val();
        var arr_word = ['เลิฟไดร์ฟ', 'รถเช่า', 'ดอนเมือง', 'กรุงเทพ', 'ภูเก็ต', 'รถใหม่', 'ป้ายแดง'];
        var word_not_found = 0;
        $.each(arr_word, function(i, v) {
          if (arr_word[i] == word) {
            word_not_found = 1
          }
        });  
        
        if(word_not_found)
        {
          $.ajax({
            type: 'post',
            url: baseUrl+'/promotion/code-success/'+lang,
            data: {'_token': csrf},
            beforeSend: function(){
              $('.box-loading-random').show().html('<div class="text-center"><span  class="spinner-border text-white" role="status" style="width: 3rem; height: 3rem;"></span><h3 class="mt-2 text-white">กรุณารอสักครู่</h3></div>');
            },
            success: function(res){
              $('.box-loading-random').hide().empty();
              $('.show-random-code').addClass('search-fade');
              $('.search-fade').show();
              $('.show-random-code').html(res).fadeIn('100');

              $('.close_random').click(function(){
                $('.show-random-code').removeClass('search-fade');
                $('.search-fade').hide();
                $('.show-random-code').empty();
              });
            }
          });
        }
        else
          notify_message('ขออภัยค่ะ ไม่พบคำที่ท่านระบุค่ะ', 'not-found');
      }
      else
        notify_message('กรุณาระบุคำศัพท์ 1 คำค่ะ', 'not-found');
    }
    else
      notify_message('ขออภัยค่ะ กรุณาเข้าสู่ระบบค่ะ', 'not-found');
    
  });
  /*$(".flip-card-inner").click(function() {
    if($('#id_customer').val())
    {
      if($('#is_exchange').val()==1)
      {
        $(".flip-card-inner").addClass("flip-card-inner-flip-delay");
        $(".modal-card-selected .flip-card-inner").removeClass("flip-card-inner-flip-delay");
        $(this).removeClass("flip-card-inner-flip-delay");
        $(this).addClass("select_card");

        setTimeout(function() {
          setTimeout(function() {
            $(".modal-card-selected .flip-card-inner").addClass("flip-card-inner-flip");
          },500);
        }, 100);
      }

      $.ajax({
        type: 'post',
        url: baseUrl+'/promotion/code-success/'+lang,
        data: {'_token': csrf},
        beforeSend: function(){
          $('.box-loading-random').show().html('<div class="text-center"><span  class="spinner-border text-white" role="status" style="width: 3rem; height: 3rem;"></span><h3 class="mt-2 text-white">กรุณารอสักครู่</h3></div>');
        },
        success: function(res){
          $('.box-loading-random').hide().empty();
          $('.show-random-code').addClass('search-fade');
          $('.search-fade').show();
          $('.show-random-code').html(res).fadeIn('100');

          var arr_card_back = $('#arr_card').length?$('#arr_card').val().split(','):'';
          var i=0;
          if(arr_card_back)
          {
            $('.flip-card').each(function() {
              if($(this).find(".select_card").not(":empty").length > 0 && $(this).find(".select_card").not(":empty").length > 0) 
                $(this).find(".flip-card-back").html('');
              else
              if($(this).find(".show-card").not(":empty").length > 0 && $(this).find(".show-card").not(":empty").length > 0)
                return true;
              else 
              {
                if(i<arr_card_back.length)
                  $(this).find(".flip-card-back").html('<img src="'+baseUrl+'/public/assets/images/random/card11_11/'+arr_card_back[i]+'00.png" class="w-100">');
                i++;
              }
            });
          }

          $('.close_random').click(function(){
            $('.show-random-code').removeClass('search-fade');
            $('.search-fade').hide();
            $('.show-random-code').empty();
          });
        }
      });
    }
    else
      notify_message('ขออภัยค่ะ กรุณาเข้าสู่ระบบก่อนสุ่มการ์ดค่ะ', 'not-found');
  });

  $(".btn-flipcard-stop").click(function() {
    $(".btn-flipcard").show();
    $(".btn-flipcard-stop").hide();
    });

  $(".modal-body").click(function() {
    location.reload();
  });*/

  /*$('.btn-flipcard').click(function() {
    var old_num_card = $('#card').val().split(',');
    var div_card = $('.flip-card');
    var arr_old = [];

    //keep number old data
    for(var n=0; n<old_num_card.length; n++)
      arr_old.push(old_num_card[n]);
    
    //set array couple
    var arr_old_couple = couple(old_num_card);

    //shuffle number
    var new_arr = shuffle(old_num_card);

    $.each(new_arr, function(i) {  
      var arr_new_couple = couple(new_arr);      
      var arr_dup_couple = check_dup_couple(arr_old, new_arr, arr_old_couple, arr_new_couple);
      var arr_index_dup = check_dup(arr_old,new_arr);

      if( (arr_index_dup.length>0)||(arr_dup_couple.length>0) )
        swap(arr_index_dup, new_arr);
      else
        return false;
    });

    $('#card').val(new_arr);
    for(var i = 1; i <= 6; i++) {
      $('.flip-card').removeClass("card_"+i);
    }

    for (var a = 0; a < new_arr.length; a++) {
      div_card[a].classList.add("card_"+new_arr[a]);
    }
  });*/
});