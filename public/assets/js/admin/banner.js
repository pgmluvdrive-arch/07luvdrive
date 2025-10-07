$(function(){
    if($('.btn-edit-banner').length)
    {
        $('.btn-edit-banner').click(function(){
            var id_banner = $(this).data('id_banner');
            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-edit-banner/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_banner:id_banner},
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

    if($('.btn-order-up').length)
    {
    	$('.btn-order-up').click(function(){
    		var id_banner = $(this).data('id_banner');
    		var image_order = parseInt($(this).data('image_order'));
    		var image_order_up = parseInt($(this).data('image_order'))+1;
    		var id_next = $(this).data('id_next');
    		
    		$.ajax({
                type: 'post',
                url: baseUrl+'/update-image-order/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_banner:id_banner, image_order:image_order, image_order_up:image_order_up, id_next:id_next},
                dataType: 'json',
                success: function(res){
                    if(res.success)
                    {
                    	notify_message(res.message, '', '');

			            setTimeout( function () { 
			              	location.reload();
			            }, 2000);
			        }
			        else
			        	notify_message(res.message, '', '');
                }
            });
    	});
    }

    if($('.btn-order-down').length)
    {
    	$('.btn-order-down').click(function(){
    		var id_banner = $(this).data('id_banner');
    		var image_order = parseInt($(this).data('image_order'));
    		var image_order_down = parseInt($(this).data('image_order'))-1;
    		var id_pre = $(this).data('id_pre');

    		$.ajax({
                type: 'post',
                url: baseUrl+'/update-image-order/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_banner:id_banner, image_order:image_order, image_order_down:image_order_down, id_pre:id_pre},
                dataType: 'json',
                success: function(res){
                    if(res.success)
                    {
                    	notify_message(res.message, '', '');

			            setTimeout( function () { 
			              	location.reload();
			            }, 2000);
			        }
			        else
			        	notify_message(res.message, '', '');
            	}
    		});
    	});
    } 
});