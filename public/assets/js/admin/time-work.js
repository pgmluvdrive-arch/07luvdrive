$(function() {
	if ($(".btn-edit-time-work").length) {
		$(".btn-edit-time-work").click(function() {
			$.ajax({
				type: 'post',
				url: baseUrl+'/modal-time-work/'+lang+'/'+id_branch,
				data: {'_token': csrf, 'id_employee_timework': $(this).data('id_employee_timework'), latitude:$('#latitude').val(), longitude:$('#longitude').val(), work_type:$(this).data('work_type')},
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

	if($('#daterange_search_date').length)
    {
        $('#daterange_search_date').daterangepicker({
            opens: 'right',
            showDropdowns: true,
            singleDatePicker : true,
            autoUpdateInput: false,
            autoApply: true,
            locale: {
                format: 'DD/MM/YYYY',
                cancelLabel: 'Clear'
            }
        }, function(start, end, label) {
            $('#daterange_search_date').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY'));
            }); 

            $('#search_start_date').val(start.format('YYYY-MM-DD'));
        });
    }

	if($('.btn-export-timework').length)
    {
        $('.btn-export-timework').click(function(){
            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-export-time-work/'+lang+'/'+id_branch,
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