function add_booking()
{
	if($('.btn-new-booking').length)
    {
		$('.btn-new-booking').on('click', function(){
			var id_brand = $(this).data('id_brand');
			var id_car_model = $(this).data('id_car_model');
			var id_car = $(this).data('id_car');
			var booking_date = $(this).data('pickup_date');
			var search_start_booking_date = $('#select_start_booking_date').val();
			var search_end_booking_date = $('#select_end_booking_date').val();
			
			$.ajax({
		        type: 'post',
		        url: baseUrl+'/modal-add-booking-data/'+lang+'/'+id_branch,
		        data: {'_token': csrf, booking_date:booking_date, id_brand:id_brand, id_car_model:id_car_model, id_car:id_car, search_start_booking_date:search_start_booking_date, search_end_booking_date:search_end_booking_date },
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
}

$(function(){
	$('[data-toggle="tooltip"]').tooltip();
	
	if($('.btn-payment').length)
	{
		$('.btn-payment').click(function(){
			$.ajax({
		        type: 'post',
		        url: baseUrl+'/modal-confirm-booking/'+lang+'/'+id_branch,
		        data: {'_token': csrf, id_branch:id_branch, id_booking:$('#id_booking').val(), booking_code:$(this).data('booking_code'), id_customer:$('#id_customer').val(), total_all_day:$('#total_all_day').val(), overtime:$('#overtime').val(), point_status:$('#point_status').val(), partner:$('#partner').val()},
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

	if($('.btn-refresh-booking').length)
	{
		$('.btn-refresh-booking').click(function(){
			var month_start_date = $(this).data('month_start_date');
			var month_end_date = $(this).data('month_end_date');
			var calendar_year = $(this).data('year');
			var id_car = $('#id_car').val();
			$.ajax({
		        type: 'post',
		        url: baseUrl+'/booking-by-month/'+lang+'/'+id_branch,
		        data: {'_token': csrf, month_start_date:month_start_date, month_end_date:month_end_date, id_car:id_car},
		        dataType: 'json',
		        success: function(res){
		        	$.each(res.have_booking,function(i, v){
		        		if($('.bg-orange').length)
			          		$('.view-'+v).removeClass('bg-orange text-white');

			          	if($('.bg-f1f1f1').length)
		        			$('.view-'+v).removeClass('bg-f1f1f1');

			          	$('.view-'+v).addClass('bg-orange text-white');
			        });
		        }
		    });
		});
	}

	if($('.view-booking-data').length)
	{
		$('.view-booking-data').click(function(){
			var booking_date = $(this).data('have_date');
			var id_car = $('#id_car').val();

			$.ajax({
		        type: 'post',
		        url: baseUrl+'/modal-view-booking-car/'+lang+'/'+id_branch,
		        data: {'_token': csrf, booking_date:booking_date, id_car:id_car},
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

	if($('.btn-view-log').length)
    {
		$('.btn-view-log').click(function(){
			var id_booking = $(this).data('id_booking');
			
			$.ajax({
		        type: 'post',
		        url: baseUrl+'/modal-log/'+lang+'/'+id_branch,
		        data: {'_token': csrf, id_booking:id_booking},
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

	if($('.btn-update-booking').length)
	{
		$('.btn-update-booking').click(function(e){
			if($('#id_country').val()==224)
			{
				if(!$('#id_card').val())
				{
					alert('กรุณาระบุเลขบัตรประชาชนด้วยค่ะ');
					$('#id_card').prop('required',true);
	    			e.preventDefault();
				}
				else
					$('#id_card').prop('required', false);

				if(!$('.birthday').val())
				{
					alert('กรุณาระบุวันเกิดด้วยค่ะ');
					$('.birthday').prop('required',true);
	    			e.preventDefault();
				}
				else
					$('.birthday').prop('required', false);
			}
			else
			{
				var form = $('#frm-booking')[0];

				notify_message('กรุณารอสักครู่ ระบบกำลังบันทึกข้อมูล อย่ารีเฟรชหน้าจอ หรือ กดปุ่มใดๆ นะคะ', '', 'disable_button');

	            setTimeout( function () { 
	              form.submit();
	            }, 5000);
	        }
		});
	}

	if($('.btn-print-agreement').length)
	{
		$('.btn-print-agreement').click(function(e) {
			if($('.no_country').is(':checked'))
			{
				$('#id_country').prop('required', false);
				$('#address_no').prop('required', false);
				$('#province').prop('required', false);
				$('#amphur').prop('required', false);
				$('#district').prop('required', false);
				$('#postcode').prop('required', false);
			}
			else
			{
				if(!$('#id_country').val())
				{
					alert('กรุณาเลือกประเทศด้วยค่ะ');
					$(this).prop('required',true);
	    			e.preventDefault();
				}
				else
				{
					$(this).prop('required', false);
					if($('#id_country').val()==224)
					{
						if(!$('#id_card').val())
						{
							alert('กรุณาระบุเลขบัตรประชาชนด้วยค่ะ');
							$('#id_card').prop('required',true);
			    			e.preventDefault();
						}
						else
							$('#id_card').prop('required', false);

						if(!$('.birthday').val())
						{
							alert('กรุณาระบุวันเกิดด้วยค่ะ');
							$('.birthday').prop('required',true);
			    			e.preventDefault();
						}
						else
							$('.birthday').prop('required', false);
					}
				}
			}
		});
	}

	if($('.no_country').length)
	{
		$('.no_country').click(function(){
			if($(this).is(':checked'))
				$('#id_country').prop('required',false);
			else
				$('#id_country').prop('required',true);
		});
	}


	if($('.address_outbound').length)
	{
		$('.address_outbound').click(function(){
			if($('.no_country').is(':checked'))
			{
				$('#id_country').prop('required', false);
				$('#address_no').prop('required', false);
				$('#province').prop('required', false);
				$('#amphur').prop('required', false);
				$('#district').prop('required', false);
				$('#postcode').prop('required', false);
			}
			else
			{
				if($(this).is(':checked'))
				{
					if($('#id_country').val()=='224')
					{
						alert('ประเทศไทยต้องกรอกข้อมูลที่อยู่ลูกค้านะคะ');

						$(this).prop('checked',false);
						$('.birthday').prop('required', true);
						$('.show-inbound').show();
						$('#address_no').prop('required', true);
						$('#province').prop('required', true);
						$('#amphur').prop('required', true);
						$('#district').prop('required', true);
						$('#postcode').prop('required', true);
					}
					else
					{
						$('.birthday').prop('required', false);
						$('.show-inbound').hide();
						$('#address_no').prop('required', false);
						$('#province').prop('required', false);
						$('#amphur').prop('required', false);
						$('#district').prop('required', false);
						$('#postcode').prop('required', false);
					}
				}
				else
				{
					$('.birthday').prop('required', true);
					$('.show-inbound').show();
					$('#address_no').prop('required', true);
					$('#province').prop('required', true);
					$('#amphur').prop('required', true);
					$('#district').prop('required', true);
					$('#postcode').prop('required', true);
				}
			}
		});
	}

	if($('#birthday').length)
	{
		$('#birthday').click(function(){
	      duDatepicker('#customer_birthday','show');
	    });

	    duDatepicker('#customer_birthday', {
	      auto: true,
	      format: 'yyyy/mm/dd', 
	      theme: 'orange',
	      clearBtn: true,
	      events: {
	        dateChanged: function (data) {
	        	console.log(data.date);
	            var birthday = data.date.split('/');
	            dt_birthday = birthday[0]+'-'+birthday[1]+'-'+birthday[2];
	            dx_birthday = birthday[2]+'/'+birthday[1]+'/'+birthday[0];
	            new_birthday = moment(new Date(dt_birthday)).format('YYYY-MM-DD');

	            $('.birthday').val(new_birthday);
	            $('#birthday').val(dx_birthday);
	        }
	      }
	    });
	}

	if($('#province').length)
	{
		// 1. Initial setup for the main address fields
	    const currentProvinceId = $('#province').data('id_province');
	    const currentAmphurId = $('#amphur').data('id_amphur');
	    const currentDistrictId = $('#district').data('id_district');
	    const currentPostcode = $('#postcode').val();

	    

	    // 3. Load all address data once, and then set up the Tom Select fields.
	    loadAddressData().done(function() {
	        // Main Address Fields
	        setupAddressTomSelect('#province', addressData.provinces, 'province', currentProvinceId);
	        if (currentProvinceId) {
	            const filteredAmphures = addressData.amphures.filter(a => a.province_id == currentProvinceId);
	            setupAddressTomSelect('#amphur', filteredAmphures, 'amphur', currentAmphurId);
	        }
	        if (currentAmphurId) {
	            const filteredDistricts = addressData.districts.filter(d => d.amphur_id == currentAmphurId);
	            setupAddressTomSelect('#district', filteredDistricts, 'district', currentDistrictId);

	            const filteredZipcodes = addressData.amphures.filter(z => z.amphur_id == currentAmphurId);
	            setupAddressTomSelect('#postcode', filteredZipcodes, 'postcode');
	        }

	        // 4. Event handlers for dynamic updates
	        $('#province').on('change', function() {
	            const provinceId = $(this).val();
	            const filteredAmphures = addressData.amphures.filter(a => a.province_id == provinceId);
	            setupAddressTomSelect('#amphur', filteredAmphures, 'amphur');
	            setupAddressTomSelect('#district', [], 'district');
	            setupAddressTomSelect('#postcode', [], 'postcode');
	        });

	        $('#amphur').on('change', function() {
	            const amphurId = $(this).val();
	            const filteredDistricts = addressData.districts.filter(d => d.amphur_id == amphurId);
	            setupAddressTomSelect('#district', filteredDistricts, 'district');
	            setupAddressTomSelect('#postcode', [], 'postcode');
	        });

	        $('#district').on('change', function() {
	            const districtId = $(this).val();
	            const amphur = $('#amphur').val();
	            const filteredZipcodes = addressData.amphures.filter(z => z.amphur_id == amphur);
	            setupAddressTomSelect('#postcode', filteredZipcodes, 'postcode');
	        });
	    });
	}

	if($('#tax_province').length)
    {	      
    	// 2. Setup for Tax Address fields
	    const currentTaxProvinceId = $('#tax_province').data('id_province');
	    const currentTaxAmphurId = $('#tax_amphur').data('id_amphur');
	    const currentTaxDistrictId = $('#tax_district').data('id_district');
	    const currentTaxPostcode = $('#tax_postcode').val();
	      
        // Tax Address Fields
        setupAddressTomSelect('#tax_province', addressData.provinces, 'province', currentTaxProvinceId);
        if (currentTaxProvinceId) {
            const filteredTaxAmphures = addressData.amphures.filter(a => a.province_id == currentTaxProvinceId);
            setupAddressTomSelect('#tax_amphur', filteredTaxAmphures, 'amphur', currentTaxAmphurId);
        }
        if (currentTaxAmphurId) {
            const filteredTaxDistricts = addressData.districts.filter(d => d.amphur_id == currentTaxAmphurId);
            setupAddressTomSelect('#tax_district', filteredTaxDistricts, 'district', currentTaxDistrictId);

            const filteredTaxZipcodes = addressData.amphures.filter(z => z.amphur_id == currentTaxAmphurId);
            setupAddressTomSelect('#tax_postcode', filteredTaxZipcodes, 'postcode');
        }

        $('#tax_province').on('change', function() {
            const provinceId = $(this).val();
            const filteredAmphures = addressData.amphures.filter(a => a.province_id == provinceId);
            setupAddressTomSelect('#tax_amphur', filteredAmphures, 'amphur');
            setupAddressTomSelect('#tax_district', [], 'district');
            setupAddressTomSelect('#tax_postcode', [], 'tax_postcode');
        });

        $('#tax_amphur').on('change', function() {
            const amphurId = $(this).val();
            const filteredDistricts = addressData.districts.filter(d => d.amphur_id == amphurId);
            setupAddressTomSelect('#tax_district', filteredDistricts, 'district');
            setupAddressTomSelect('#tax_postcode', [], 'tax_postcode');
        });

        $('#tax_district').on('change', function() {
            const districtId = $(this).val();
            const tax_amphur = $('#tax_amphur').val();
            const filteredZipcodes = addressData.amphures.filter(z => z.amphur_id == tax_amphur);
            setupAddressTomSelect('#tax_postcode', filteredZipcodes, 'tax_postcode');
        });
    }

	
	
	$('#id_card').keyup(function(){	
		$('#id_customer').val('');
		
    	autoComplete('id_card');
    });
	
	$('#name').keyup(function(){
		$('#id_customer').val('');
    	autoComplete('name');
    });

	if($('.btn-modal-continue-car').length)
	{
		$('.btn-modal-continue-car').click(function(){
			modalContinueCar($(this).data('id_booking'), $(this).data('booking_code'));
		});
	}

	var start = ($('#select_start_booking_date').val())?moment($('#select_start_booking_date').val()):moment();
    var end = ($('#select_end_booking_date').val())?moment($('#select_end_booking_date').val()):moment().add('days', 30);

    if($('#reportrange').length)
    {
	    $('#reportrange').daterangepicker({
            opens: 'left',
            showDropdowns: true,
            startDate: start,
            endDate: end,
            locale: {
                format: 'DD/MM/YYYY',
                cancelLabel: 'Clear'
            },
            ranges: {
		        '30 วันที่ผ่านมา': [moment().subtract(30, 'days'), moment()],
		        'เดือนปัจจุบัน': [moment().startOf('month'), moment().endOf('month')],
		        'เดือนที่ผ่านมา': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
		        'เดือนถัดไป': [moment().add(1, 'month').startOf('month'), moment().add(1, 'month').endOf('month')]
		    },
		    dateLimit: {
	            "month": 1
	        },
        }, function(start, end, label) {
        	if(start.format('DD')!='01')
        	{
	        	var star_date = moment(start).subtract(10, 'days');
	        	var end_date = moment(end).subtract(11, 'days');
	        }
	        else
	        {
	        	var star_date = start;
	        	var end_date = end;
	        }
	        
            $('#reportrange').val(star_date.format('MMMM D, YYYY') + ' - ' + end_date.format('MMMM D, YYYY'));

            $('#select_start_booking_date').val(star_date.format('YYYY-MM-DD 00:00:00'));
            $('#select_end_booking_date').val(end_date.format('YYYY-MM-DD 23:59:59'));
        });  
	}

    if($('#daterange_search').length)
    {
        var start = ($('#select_start_booking_date').val())?moment($('#select_start_booking_date').val()):moment();
        var end = ($('#select_end_booking_date').val())?moment($('#select_end_booking_date').val()):moment().add('days', 30);

        $('#daterange_search').daterangepicker({
            opens: 'right',
            showDropdowns: true,
            startDate: start,
            endDate: end,
            locale: {
                format: 'DD/MM/YYYY',
                cancelLabel: 'Clear'
            },
            ranges: {
		        '30 วันที่ผ่านมา': [moment().subtract(30, 'days'), moment()],
		        'เดือนปัจจุบัน': [moment().startOf('month'), moment().endOf('month')],
		        'เดือนที่ผ่านมา': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
		        'เดือนถัดไป': [moment().add(1, 'month').startOf('month'), moment().add(1, 'month').endOf('month')]
		    },
		    dateLimit: {
	            "month": 1
	        },
        }, function(start, end, label) {
            $('#daterange_search').val(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
            
            $('#select_start_booking_date').val(start.format('YYYY-MM-DD 00:00:00'));
            $('#select_end_booking_date').val(end.format('YYYY-MM-DD 23:59:59'));
        });
    }
    
    if($('#coupon').length)
	{
		$('#coupon').change(function(){
		  	let id_coupon = $(this).val();
		  	let id_customer = $('#id_customer').val();

		  	$.ajax({
		        type: 'post',
		        url: baseUrl+'/get-coupon-code/'+lang+'/'+id_branch,
		        data: {'_token': csrf, id_coupon:id_coupon, id_customer:id_customer},
		        success: function(res){
		        	$.each(res.coupon_code, function (i, item) {
					    $('#coupon_code').append($('<option>', { 
					        value: i,
					        text : item
					    }));
					});

					$('.discount_price').val(res.coupon_amount);
		        }
		    });
		});
	}

	if($('#booking_reward').length)
	{
		$('#booking_reward').change(function(){
			let id_customer_exchange = $(this).val();
			if(id_customer_exchange)
		  		$('.discount_price').val(200);
		  	else
		  	if(!id_customer_exchange)
		  		$('.discount_price').val('');

		  	shortCalPrice();
		});
	}

    $('.btn-view-appointment-car').click(function(){
    	$.ajax({
	        type: 'post',
	        url: baseUrl+'/modal-appointment-car/'+lang+'/'+id_branch,
	        data: {'_token': csrf},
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

    if($('.btn-view-appointment-car-partner').length)
    {
	    $('.btn-view-appointment-car-partner').click(function(){
	    	$.ajax({
		        type: 'post',
		        url: baseUrl+'/modal-appointment-car/'+lang+'/'+id_branch,
		        data: {'_token': csrf, partner:1},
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

    if($('.btn-add-booking').length)
    {
		$('.btn-add-booking').click(function(){
			var has_data = $(this).find('.has-data').data('length');
			var booking_date = $(this).data('booking_date');
			var id_brand = $(this).data('id_brand');
			var id_car_model = $(this).data('id_car_model');
			var id_car = $(this).data('id_car');
			var search_start_booking_date = $('#select_start_booking_date').val();
			var search_end_booking_date = $('#select_end_booking_date').val();

			if(has_data>0)
				console.log(has_data);
			else
			{
				$.ajax({
			        type: 'post',
			        url: baseUrl+'/modal-add-booking-data/'+lang+'/'+id_branch,
			        data: {'_token': csrf, booking_date:booking_date, id_brand:id_brand, id_car_model:id_car_model, id_car:id_car, search_start_booking_date:search_start_booking_date, search_end_booking_date:search_end_booking_date },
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

		add_booking();
	}
	
	if($('.btn-booking-data').length)
    {
		$('.btn-booking-data').click(function(){

			if($('.btn-new-booking').length)
				$('.btn-new-booking').off('click');

			var id_booking = $(this).data('id_booking'); //$(this).find(".booking-time").data('id_booking');
			var search_start_booking_date = $('#select_start_booking_date').val();
			var search_end_booking_date = $('#select_end_booking_date').val();
			
			$.ajax({
		        type: 'post',
		        url: baseUrl+'/modal-timeline-booking-data/'+lang+'/'+id_branch,
		        data: {'_token': csrf, id_booking:id_booking, search_start_booking_date:search_start_booking_date, search_end_booking_date:search_end_booking_date},
		        beforeSend: function(){
		            $('.box-loading').show().html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5></div>');
		          },
		        success: function(res){
		        	$('.box-loading').hide();
					$('#modal-data').html( res );
					$('#modal-data .modal').modal();
					$('.overlay').hide();

					if($('.btn-new-booking').length)
		          		add_booking();

					$(".modal").on("shown.bs.modal", function () {
						if ($(".modal-backdrop").length > 1) {
						    $(".modal-backdrop").not(':first').remove();
						}
		          	});
		        }
		    });   
		});
	}

	if($('.btn-checklist').length)
	{
		$('.btn-checklist').click(function(){
		  $.ajax({
		    type: 'post',
		    url: baseUrl+'/modal-checklist-data/'+lang+'/'+id_branch,
		    data: {'_token': csrf, id_branch: id_branch, id_booking: $(this).data('id_booking'), booking_code: $(this).data('booking_code'), search_start_booking_date: $(this).data('search_start_booking_date'), search_end_booking_date: $(this).data('search_end_booking_date'), booking_channel: $(this).data('booking_channel'), booking_checklist_type: $(this).data('booking_checklist_type')},
		    success: function(res){
		      $('#modal-data').html( res );
		      $('#modal-data .modal').modal();
		      $('.overlay').hide();
		    }
		  });
		});
	}
});