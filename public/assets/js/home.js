$(function(){
  var csrf = $('meta[name="csrf-token"]').attr('content');
  //slideshow
  $('#home-slider').owlCarousel({
    autoplay: true,
    loop: true,
    margin: 25,
    touchDrag: true,
    mouseDrag: true,
    items: 1,
    nav: true,
    dots: false,
    autoplayTimeout: 5000,
    autoplaySpeed: 800,
    navText: ["<i class='fa-solid fa-circle-chevron-left'></i>", "<i class='fa-solid fa-circle-chevron-right'></i>"],
    responsive: {
      0: {
        items: 1
      },
      480: {
        items: 1
      },
      600: {
        items: 1
      },
      1000: {
        items: 1
      },
      1200: {
        items: 1
      }
    }
  });

  $(".our-partner-slide").owlCarousel({
    autoplay: true,
    loop: true,
    margin: 25,
    touchDrag: true,
    mouseDrag: true,
    items: 6,
    nav: false,
    dots: true,
    autoplayTimeout: 3000,
    autoplaySpeed: 500,
    navText: ["<i class='fa-solid fa-circle-chevron-left'></i>", "<i class='fa-solid fa-circle-chevron-right'></i>"],
    responsive: {
      0: {
        items: 3
      },
      480: {
        items: 3
      },
      600: {
        items: 4
      },
      1000: {
        items: 4
      },
      1200: {
        items: 6
      }
    }
  });

  $(".promotion-slide").owlCarousel({
    autoplay: true,
    loop: true,
    margin: 25,
    touchDrag: true,
    mouseDrag: true,
    items: 3,
    nav: false,
    dots: true,
    autoplayTimeout: 3000,
    autoplaySpeed: 500,
    navText: ["<i class='fa-solid fa-circle-chevron-left'></i>", "<i class='fa-solid fa-circle-chevron-right'></i>"],
    responsive: {
      0: {
        items: 2
      },
      480: {
        items: 2
      },
      600: {
        items: 2
      },
      1000: {
        items: 3
      },
      1200: {
        items: 3
      }
    }
  });

  if( (new Date() >= new Date('2023-11-06 00:00:00'.replace(/\s+/g, 'T').concat('.000+07:00')).getTime())&&(new Date() <= new Date('2023-11-12 23:59:59'.replace(/\s+/g, 'T').concat('.000+07:00')).getTime()) )
  {
    $.ajax({
      type: 'post',
      url: baseUrl+'/popup-promotion/'+lang,
      data: {'_token': csrf},
      success: function(res){
        $('#modal-data').html( res );
        $('#modal-data .modal').modal();
        $('.overlay').hide();
      }
    });
  }

  //car by brand
  $('.btn-brand').click(function() {
    var csrf = $('meta[name="csrf-token"]').attr('content');
    var id_brand = $(this).data('id_brand');

    if (!$(this).hasClass('active')) 
    {
      $('.btn-brand').removeClass('active');
      $(this).addClass('active');
    }

    $('#content').empty();

    $.ajax({
      type: 'post',
      url: baseUrl+'/car-by-brand/'+lang,
      data: {'_token': csrf, id_brand: id_brand},
      beforeSend: function(){
        $('.content-loading').html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5></div>');
      },
      success: function(res){
        $('.content-loading').empty();
       
        $('#content').html(res).hide().fadeIn(1000);
      }
    });
  });
});