$(function(){
	$('#id_card').keyup(function(){	
		$('#id_customer').val('');
    	autoComplete('id_card');
    });
	
	$('#name').keyup(function(){
		$('#id_customer').val('');
    	autoComplete('name');
    });

    if($('.btn-edit-swindler-mistake').length)
	{
		$('.btn-edit-swindler-mistake').click(function(){
			var id_swindler_info = $(this).data('id_swindler_info');

			if(id_swindler_info)
			{
				$.ajax({
	                type: 'post',
	                url: baseUrl+'/modal-swindler-mistake/'+lang+'/'+id_branch,
	                data: {'_token': csrf, id_swindler_info:id_swindler_info, id_swindler_mistake:$(this).data('id_swindler_mistake')},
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
			}
			else
				alert('กรุณาบันทึกข้อมูลมิจฉาชีพก่อนค่ะ');
		});
	}
});