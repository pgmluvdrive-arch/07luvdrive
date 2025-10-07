$(function(){
	if($('#daterange_ticket_date').length)
    {
        $('#daterange_ticket_date').daterangepicker({
            opens: 'right',
            showDropdowns: true,
            singleDatePicker : true,
            autoApply: true,
            locale: {
                format: 'DD/MM/YYYY',
                cancelLabel: 'Clear'
            }
        }, function(start, end, label) {
            $('#daterange_ticket_date').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY'));
            }); 

            $('#ticket_date').val(start.format('YYYY-MM-DD'));
        });  
    }

    if($('.btn-police-station').length)
    {
    	$('.btn-police-station').click(function(){
    		var id_police_station = $(this).data('id_police_station');
            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-police-station/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_police_station:id_police_station},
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

    /*if($('#police_station').length)
    {
    	$('#police_station').change(function(){
            $.ajax({
                type: 'post',
                url: baseUrl+'/get-police-station/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_police_station:$(this).val()},
                dataType: 'json',
                success: function(res){
                	var address_html = '';
                	address_html += 'เลขที่ '+(res.police_station.address_no?res.police_station.address_no:'-')+' ';
                	address_html += 'หมู่ที่ '+(res.police_station.address_moo?res.police_station.address_moo:'-')+' ';
                	address_html += 'หมู่บ้าน/อาคาร '+(res.police_station.address_place?res.police_station.address_place:'-')+' ';
                	address_html += 'ซอย '+(res.police_station.address_soi?res.police_station.address_soi:'-')+' ';
                	address_html += 'ถนน '+(res.police_station.address_road?res.police_station.address_road:'-')+' ';
                	address_html += 'แขวง/ตำบล '+(res.police_station.district_name?res.police_station.district_name:'-')+' ';
					address_html += 'อำเภอ '+(res.police_station.amphur_name?res.police_station.amphur_name:'-')+' ';
                	address_html += 'จังหวัด '+(res.police_station.province_name?res.police_station.province_name:'-')+' ';
                	address_html += 'รหัสไปรษณีย์ '+(res.police_station.postcode?res.police_station.postcode:'-');

                    $('#police_station_address').val(address_html);
                }
            });   
        });
    }*/

    if($('.btn-search-car').length)
    {
    	$('.btn-search-car').click(function(){
    		var id_car = $('#car_license').val();
    		var car_license = $('#car_license option:selected').text();
    		var ticket_date = $('#ticket_date').val();
    		var m = ["","ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค."];

    		if(!id_car || !ticket_date)
    			alert('กรุณาเลือกทะเบียนรถยนต์ หรือ วันที่เกิดเหตุ ด้วยค่ะ');
    		else
    		{
	    		$.ajax({
					type: 'post',
					url: baseUrl+'/search-car/'+lang+'/'+id_branch,
					data: {'_token': csrf, id_car:id_car, ticket_date:ticket_date},
					dataType:'json',
					beforeSend: function(){
						$('.show-booking-data').hide();
			            $('.box-loading').show().html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5></div>');
			          },
					success: function(res){	
						$('.box-loading').hide();
						$('.show-booking-data').show();
						if(res.data_booking.length)
						{
							$('.tb-search-result').show();
							$('.title_result').html('<h5 class="mt-4 text-orange">ผลการค้นหา '+car_license+'</h5>');
							$('.tb-search-result .tr').empty();
							$.each(res.data_booking, function(i, v) {
								var text_pickup_datetime = '';
								var text_return_datetime = '';

								var dx_pickup_date = v.pickup_date.split('-');
								var dx_pickup_time = v.pickup_time.split(':');
								text_pickup_datetime = '<div class="place-wrap rent-place d-md-flex d-inline-flex justify-content-md-center">';
									text_pickup_datetime += '<span class="date-label">';
										text_pickup_datetime += '<div class="date-label__wrap">';
											text_pickup_datetime += '<div class="date-label__month text-orange">'+m[parseInt(dx_pickup_date[1])]+'</div>';
											text_pickup_datetime += '<div class="date-label__day text-orange">'+dx_pickup_date[2]+'</div>';
											text_pickup_datetime += '<div class="date-label__year">'+dx_pickup_date[0]+'</div>';
										text_pickup_datetime += '</div>';
									text_pickup_datetime += '</span>';
									text_pickup_datetime += '<div class="ml-2 mb-1">';
										text_pickup_datetime += '<i class="fa-regular fa-clock mr-1 my-2"></i>'+dx_pickup_time[0]+':'+dx_pickup_time[1]+' น.';
									text_pickup_datetime += '</div>';
								text_pickup_datetime += '</div>';
								
								var text_return = '';
								if(v.continue_car==1)
								{
									var dx_return_date = v.continue_car_date.split('-');
									var dx_return_time = v.continue_car_time.split(':');
									text_return = 'เช่าต่อ';
								}
								else
								if((v.return_early_date)&&(v.return_early_date!='0000-00-00'))
								{
									var dx_return_date = v.return_early_date.split('-');
									var dx_return_time = v.return_early_time.split(':');
									text_return = 'คืนก่อนกำหนด';
								}
								else
								{
									var dx_return_date = v.return_date.split('-');
									var dx_return_time = v.return_time.split(':');
								}

								text_return_datetime = '<div class="place-wrap rent-place d-md-flex d-inline-flex justify-content-md-center">';
									text_return_datetime += '<span class="date-label">';
										text_return_datetime += '<div class="date-label__wrap">';
											text_return_datetime += '<div class="date-label__month text-orange">'+m[parseInt(dx_return_date[1])]+'</div>';
											text_return_datetime += '<div class="date-label__day text-orange">'+dx_return_date[2]+'</div>';
											text_return_datetime += '<div class="date-label__year">'+dx_return_date[0]+'</div>';
										text_return_datetime += '</div>';
									text_return_datetime += '</span>';
									text_return_datetime += '<div class="ml-2 mb-1">';
										if(text_return)
											text_return_datetime += '<span class="text-orange">'+text_return+'</span><br>';
										text_return_datetime += '<i class="fa-regular fa-clock mr-1 my-2"></i>'+dx_return_time[0]+':'+dx_return_time[1]+' น.';
									text_return_datetime += '</div>';
								text_return_datetime += '</div>';

								$('.tb-search-result').append('<tr class="tr"><td><span class="text-orange font-weight-500">#'+v.booking_code+'</span><br><i class="fa-regular fa-user mr-1"></i>'+v.name+' '+v.lastname+'</td><td>'+text_pickup_datetime+'</td><td>'+text_return_datetime+'</td><td class="text-center"><a href="javascript:void(0)" class="btn btn-orange btn-sm px-3 btn-select-customer" data-id_booking="'+v.id_booking+'" data-booking_code="'+v.booking_code+'" data-id_car="'+v.id_car+'" data-car_title="'+car_license+'" data-id_company="'+v.id_company+'" data-id_customer="'+v.id_customer+'" data-id_card="'+v.id_card+'" data-name="'+v.name+'" data-lastname="'+v.lastname+'" data-pickup_datetime="'+dx_pickup_date[2]+' '+m[parseInt(dx_pickup_date[1])]+' '+dx_pickup_date[0]+', '+dx_pickup_time[0]+':'+dx_pickup_time[1]+' น." data-return_datetime="'+dx_return_date[2]+' '+m[parseInt(dx_return_date[1])]+' '+dx_return_date[0]+', '+dx_return_time[0]+':'+dx_return_time[1]+' น."><i class="fa-solid fa-check mr-1"></i>เลือก</a></td></tr>');
					        });

					        $('.btn-select-customer').click(function(){
					        	var id_booking = $(this).data('id_booking');
					        	var booking_code = $(this).data('booking_code');
					        	var id_car = $(this).data('id_car');
					        	var car_title = $(this).data('car_title');
					        	var id_company = $(this).data('id_company');
					        	var id_customer = $(this).data('id_customer');
					        	var id_card = $(this).data('id_card');
					        	var name = $(this).data('name');
					        	var lastname = $(this).data('lastname');
					        	var pickup_datetime = $(this).data('pickup_datetime');
					        	var return_datetime = $(this).data('return_datetime');					        	

					        	$('#id_booking').val(id_booking);
					        	$('#booking_code').val(booking_code);
					        	$('#id_car').val(id_car);
					        	$('#id_company').val(id_company);
					        	$('#id_customer').val(id_customer);
					        	$('#car').val(car_title);
					        	$('#car_datetime').val(pickup_datetime+' - '+return_datetime);
					        	$('#pickup_datetime').val(pickup_datetime);
					        	$('#return_datetime').val(return_datetime);
					        	$('#id_card').val(id_card);
					        	$('#customer_name').val(name+' '+lastname);
					        });
						}
						else
						{
							$('.tb-search-result').hide();
							$('.title_result').html('<h5 class="mt-4 text-orange">ไม่พบข้อมูล '+car_license+'</h5>');
						}
					}
				});
			}
    	});
    }
});