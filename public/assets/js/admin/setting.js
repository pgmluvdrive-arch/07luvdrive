$(function(){
	if($('.admin_status').length)
	{
		$('.admin_status').change(function(){
			var id = $(this).data('id');
			var admin_status = $(this).val();
			console.log(admin_status);
		});
	}
});