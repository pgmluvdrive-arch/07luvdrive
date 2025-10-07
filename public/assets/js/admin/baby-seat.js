$(function(){
    if($('.btn-edit-baby-seat-brand').length)
    {
        $('.btn-edit-baby-seat-brand').click(function(){
            $.ajax({
                type: 'post',
                url: baseUrl+'/baby-seat/modal-edit-baby-seat-brand/'+lang+'/'+id_branch,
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

    if($('.btn-edit-baby-seat').length)
    {
        $('.btn-edit-baby-seat').click(function(){
            var id_baby_seat = $(this).data('id_baby_seat');
            $.ajax({
                type: 'post',
                url: baseUrl+'/baby-seat/modal-edit-baby-seat/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_baby_seat:id_baby_seat},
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

        //add_booking();
    }
});