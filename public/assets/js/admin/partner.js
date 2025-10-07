$(function(){
	$('[data-toggle="tooltip"]').tooltip();
	
	if($('#daterange_search').length)
    {
        var start = ($('#search_start_date').val())?moment($('#search_start_date').val()):moment();
        var end = ($('#search_end_date').val())?moment($('#search_end_date').val()):moment().add('days', 30);

        $('#daterange_search').daterangepicker({
            opens: 'left',
            showDropdowns: true,
            startDate: start,
            endDate: end,
            locale: {
                format: 'DD/MM/YYYY',
                cancelLabel: 'Clear'
            }
        }, function(start, end, label) {
            $('#daterange_search').val(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
            
            $('#search_start_date').val(start.format('YYYY-MM-DD 00:00:00'));
            $('#search_end_date').val(end.format('YYYY-MM-DD 23:59:59'));
        });
    } 

    if($('.btn-view-appointment-car').length)
    {
    	$('.btn-view-appointment-car').click(function(){
	    	$.ajax({
		        type: 'post',
		        url: baseUrl+'/modal-appointment-car/'+lang+'/'+id_branch,
		        data: {'_token': csrf, partner:$(this).data('partner')},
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

	if($('.btn-partner-edit-car').length)
	{
		$('.btn-partner-edit-car').click(function(){
			var id_partner_car_info = $(this).data('id_partner_car_info');

			$.ajax({
	            type: 'post',
	            url: baseUrl+'/partner-edit-car-info/'+lang+'/'+id_branch,
	            data: {'_token': csrf, id_partner_car_info:id_partner_car_info},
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
	}

	if($('.btn-add-booking').length)
	{
		$('.btn-add-booking').click(function(){
			var has_data = $(this).find('.has-data').data('length');
			var id_car = $(this).data('id_car');
			var booking_date = $(this).data('booking_date');

			if(has_data>0)
			{
				
			}
			else
			{
				$.ajax({
			        type: 'post',
			        url: baseUrl+'/partner-modal-add-booking/'+lang+'/'+id_branch,
			        data: {'_token': csrf, id_car:id_car, booking_date:booking_date},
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
			}
		});
	}

	if($('.btn-booking-data').length)
	{
		$('.btn-booking-data').click(function(){
			var id_booking = $(this).data('id_booking');
			console.log(id_booking);
			$.ajax({
		        type: 'post',
		        url: baseUrl+'/partner-modal-booking-data/'+lang+'/'+id_branch,
		        data: {'_token': csrf, id_booking:id_booking},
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