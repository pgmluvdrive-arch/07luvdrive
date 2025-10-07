$(function(){
	if($('#chart_sum_booking_by_channel').length)
	{
        let search_start_date = $('#search_start_date').val();
        let search_end_date = $('#search_end_date').val();
        let search_report_branch = $('#search_report_branch').val();

        $.ajax({
            type: 'post',
            url: baseUrl+'/chart-data-report/'+lang+'/'+id_branch,
            data: {'_token': csrf, chart_type:'dashboard', search_start_date:search_start_date, search_end_date:search_end_date, search_report_branch:search_report_branch},
            dataType:'json',
            async: false,
            success: function(res){
                let data_count = '';
                chartSaleReport(data_count, res.data.admin_booking, res.data.total_price_exclude_damage_insurance_price, res.data.total_booking);
                chartByPartner(data_count, res.data.partner_booking, res.data.booking_price, res.data.total_booking, res.data.booking_channel);
                chartByGender(data_count, res.data.total_gender);
                chartByCountry(data_count, res.data.country_booking.country);
                chartByLocation(data_count, res.data.pickup_location, res.data.return_location);
                //chartByPrice(data_count, res.data.booking_date_price);
                //chartByStatus(data_count, res.data.booking_date_price, res.data.sum_booking_status);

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
            }
        });
	}
	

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
            },
            ranges: {
		        '30 วันที่ผ่านมา': [moment().subtract(30, 'days'), moment()],
		        'เดือนปัจจุบัน': [moment().startOf('month'), moment().endOf('month')],
		        'เดือนที่ผ่านมา': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
		    },
        }, function(start, end, label) {
            $('#daterange_search').val(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
            
            $('#search_start_date').val(start.format('YYYY-MM-DD 00:00:00'));
            $('#search_end_date').val(end.format('YYYY-MM-DD 23:59:59'));
        });
    }

    if($('.btn-export-report').length)
    {
    	$('.btn-export-report').click(function(){
    		$.ajax({
                type: 'post',
                url: baseUrl+'/modal-export-report/'+lang+'/'+id_branch,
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
});