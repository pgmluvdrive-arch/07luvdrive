$(function(){	
	$('.btn-filter').on('click', function() {
		var chart_type = $(this).data('chart_type');
		
		animateDiv(chart_type);
		search_date(chart_type);
	});

	let car_maintenance = '';
	let start_date = '';
	let end_date = '';

	$.ajax({
		type: 'post',
		url: baseUrl+'/chart-data-report/'+lang+'/'+id_branch,
		data: {'_token': csrf, chart_type:'dashboard'},
		dataType:'json',
		async: false,
		success: function(res){
			let data_count = '';
			chartByPartner(data_count, res.data.partner_booking, res.data.booking_price, res.data.total_booking, res.data.booking_channel);
			chartByPrice(data_count, res.data.booking_date_price);
			chartByStatus(data_count, res.data.booking_date_price, res.data.sum_booking_status);

			$('.text-total-price-all').html(ReplaceNumberWithCommas((res.data.total_price_all).toFixed(2)));
			$('.text-total-price-exclude-damage-insurance-price').html(ReplaceNumberWithCommas((res.data.total_price_exclude_damage_insurance_price).toFixed(2)));
			$('.text-total-damage-insurance-price').html(ReplaceNumberWithCommas((res.data.total_damage_insurance_price).toFixed(2)));
			$('.text-total_continue_price').html(ReplaceNumberWithCommas((res.data.total_continue_price).toFixed(2)));
			$('.text-total-price-all-waiting').html(ReplaceNumberWithCommas((res.data.total_price_all_waiting).toFixed(2)));
			$('.text-total-sldw').html(ReplaceNumberWithCommas((res.data.total_sldw).toFixed(2)));
			$('.text-total-pickup-carfee').html(ReplaceNumberWithCommas((res.data.total_pickup_carfee).toFixed(2)));
			$('.text-total-return-carfee').html(ReplaceNumberWithCommas((res.data.total_return_carfee).toFixed(2)));
			$('.text-total-all-carfee').html(ReplaceNumberWithCommas((res.data.total_all_carfee).toFixed(2)));
			$('.text-total-pickup-ot').html(ReplaceNumberWithCommas((res.data.total_pickup_ot).toFixed(2)));
			$('.text-total-return-ot').html(ReplaceNumberWithCommas((res.data.total_return_ot).toFixed(2)));
			$('.text-total-all-ot').html(ReplaceNumberWithCommas((res.data.total_all_ot).toFixed(2)));
			$('.text-total_booking').html(res.data.total_booking);

			car_maintenance = res.data.car_maintenance;
			start_date = month_short_thai(res.data.start_date);
			end_date = month_short_thai(res.data.end_date);
		}
	});

	if($('#chart_car_status').length)
	{
		start_date = $.datepicker.formatDate('yy-mm-dd', new Date());
		var tomorrow = new Date();
		tomorrow.setDate(tomorrow.getDate() + 1);
		tomorrow = $.datepicker.formatDate('yy-mm-dd', tomorrow);
		chartByCar(car_maintenance, start_date, tomorrow);
	}

	if($('.btn-search-chart').length)
	{
		$('.btn-search-chart').click(function() {
			var chart_type = $(this).data('chart_type');
			var start_date = $('#start_date_'+chart_type).val();
			var end_date = $('#end_date_'+chart_type).val();
			
			if(chart_type=='channel')
			{
				$.ajax({
					type: 'post',
					url: baseUrl+'/chart-data-report/'+lang+'/'+id_branch,
					data: {'_token': csrf, search_start_date:start_date, search_end_date:end_date},
					dataType:'json',
					async: false,
					success: function(res){
						let data_count = '';
						chartByPartner2(data_count, res.data.partner_booking, res.data.booking_price, res.data.total_booking, res.data.booking_channel);
						chartByPrice(data_count, res.data.booking_date_price);
						chartByStatus(data_count, res.data.booking_date_price, res.data.sum_booking_status);

						$('.text-total-price-all').html(ReplaceNumberWithCommas((res.data.total_price_all).toFixed(2)));
						$('.text-total-price-exclude-damage-insurance-price').html(ReplaceNumberWithCommas((res.data.total_price_exclude_damage_insurance_price).toFixed(2)));
						$('.text-total-damage-insurance-price').html(ReplaceNumberWithCommas((res.data.total_damage_insurance_price).toFixed(2)));
						$('.text-total_continue_price').html(ReplaceNumberWithCommas((res.data.total_continue_price).toFixed(2)));
						$('.text-total-price-all-waiting').html(ReplaceNumberWithCommas((res.data.total_price_all_waiting).toFixed(2)));
						$('.text-total-sldw').html(ReplaceNumberWithCommas((res.data.total_sldw).toFixed(2)));
						$('.text-total-pickup-carfee').html(ReplaceNumberWithCommas((res.data.total_pickup_carfee).toFixed(2)));
						$('.text-total-return-carfee').html(ReplaceNumberWithCommas((res.data.total_return_carfee).toFixed(2)));
						$('.text-total-all-carfee').html(ReplaceNumberWithCommas((res.data.total_all_carfee).toFixed(2)));
						$('.text-total-pickup-ot').html(ReplaceNumberWithCommas((res.data.total_pickup_ot).toFixed(2)));
						$('.text-total-return-ot').html(ReplaceNumberWithCommas((res.data.total_return_ot).toFixed(2)));
						$('.text-total-all-ot').html(ReplaceNumberWithCommas((res.data.total_all_ot).toFixed(2)));
						$('.text-total_booking').html(res.data.total_booking);

						car_maintenance = res.data.car_maintenance;
						start_date = month_short_thai(res.data.start_date);
						end_date = month_short_thai(res.data.end_date);

						$('.text-date-channel').html(start_date+' - '+end_date)
					}
				});
			}
			else
			if(chart_type=='car')
				chartByCar(car_maintenance, start_date, end_date);
		});
	}


	$(".clickable-row").click(function() {
		window.open( $(this).data("href"), "_blank" );
    });

	if($('#chart_maintenance_car_transfer_money').length)
	{
		chartMaintenanceCarTransferMoney(1);
	}

	if($('#chart_maintenance_car_expense').length)
	{
		chartMaintenanceCarExpense(1);
	}

	if($('.btn-search-insurance-tax').length)
	{
		$('.btn-search-insurance-tax').click(function(){
			var start_date = $('#start_date_insurance_tax').val();
			var end_date = $('#end_date_insurance_tax').val();
			$.ajax({
                type: 'post',
                url: baseUrl+'/chart-report/'+lang+'/'+id_branch,
                data: {'_token': csrf, chart_type:'insurance_tax', start_date:start_date, end_date:end_date},
                dataType:'json',
				success: function(res){
					if(res.data.tax)
					{
						var row_tax_expire = 1;
						var total_tax_expire = res.data.total_tax_expire;
						var html_tax_expire = '';
						
						$.each(res.data.tax, function(i, v){
							var car_tax_date = month_short_thai(v.car_tax);
							var border_dashed_bottom_c5c5c5 = (row_tax_expire<total_tax_expire)?'border-dashed-bottom-c5c5c5':'';

							html_tax_expire += '<li style="list-style: none;" class="py-2 '+border_dashed_bottom_c5c5c5+'"><i class="fa-solid fa-car mr-2"></i>'+v.car_model_title+' '+v.car_license.car_license+' หมดวันที่ <span class="text-orange">'+car_tax_date+'</span><a href="'+baseUrl+'/car-edit-info/'+lang+'/'+id_branch+'?id_car='+i+'" target="_blank" class="text-orange"><i class="fa-regular fa-eye ml-2"></i></a></li>';

							row_tax_expire++;
						});
						$('.total-tax-expire').html(total_tax_expire);
						$('.car-tax-expire').html(html_tax_expire);
					}
					
					if(res.data.insurance)
					{
						var row_insurance_expire = 1;
						var total_insurance_expire = res.data.total_insurance_expire;
						var html_insurance_expire = '';

						$.each(res.data.insurance, function(i, v){
							var car_insurance_date = month_short_thai(v.car_insurance);
							var border_dashed_bottom_c5c5c5 = (row_insurance_expire<total_insurance_expire)?'border-dashed-bottom-c5c5c5':'';

							html_insurance_expire += '<li style="list-style: none;" class="py-2 '+border_dashed_bottom_c5c5c5+'"><i class="fa-solid fa-car mr-2"></i>'+v.car_model_title+' '+v.car_license.car_license+' หมดวันที่ <span class="text-orange">'+car_insurance_date+'</span><a href="'+baseUrl+'/car-edit-info/'+lang+'/'+id_branch+'?id_car='+i+'" target="_blank" class="text-orange"><i class="fa-regular fa-eye ml-2"></i></a></li>';

							row_insurance_expire++;
						});
						$('.total-insurance-expire').html(total_insurance_expire);
						$('.car-insurance-expire').html(html_insurance_expire);
					}
				}
            });
		});
	}
});