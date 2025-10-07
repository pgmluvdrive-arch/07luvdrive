$(function(){
	var csrf = $('meta[name="csrf-token"]').attr('content');

	$('select').select2({ 
		theme: 'bootstrap4',
		width: '100%',
		allowClear: true,
	});

	if($('#id_brand').length)
	{ 
		$('#id_brand').change(function(){});

		$("#id_car_model").chained("#id_brand").change(function(){});

		$("#car_license").chained("#id_car_model").change(function(){});
	}

	
	if($('#frm-customer-service').length)
	{
		if($('#g-recaptcha-response').length)
		{
			setInterval(function(){
				grecaptcha.ready(function() {
				  	grecaptcha.execute('6LcLisspAAAAAAN39M8cQ1gkWd-m6qyWIWIu61JZ', {action: 'customerservice'}).then(function(token) {
				        document.getElementById('g-recaptcha-response').value = token;
				  	});
				});
			 }, 5000); //you can set timeout for expired.
		}

		$('#btn-send-message').click(function(e){
			var form = $('#frm-customer-service')[0];
			var g_recaptcha = $('#g-recaptcha-response').val();	

	   		if (form.checkValidity() === false) {
		      	e.preventDefault();
		      	e.stopPropagation();
		    }
		    else
		    {
		    	if(g_recaptcha)
		    	{
			    	notify_message('กรุณารอสักครู่ ระบบกำลังบันทึกข้อมูลค่ะ อย่ารีเฟรชหน้าจอ หรือ กดปุ่มใดๆ นะคะ', 'submit');

		            setTimeout( function () { 
		              	form.submit();
		            }, 3000);
		        }
			    /*$('.box-alert-message').empty();
				if(g_recaptcha)
					$.ajax({
				      type: 'post',
				      url: baseUrl+'/send-message/'+lang,
				      data: {'_token': csrf, g_recaptcha:g_recaptcha, contact_name:$('#contact_name').val(), contact_lastname:$('#contact_lastname').val(), contact_email:$('#contact_email').val(), contact_phone:$('#contact_phone').val(), contact_remark:$('#contact_remark').val()},
				      dataType: 'json',
				      beforeSend: function(){
				       $('.box-loading').show().html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5></div>');
				      },
				      success: function(res){
				        $('.box-loading').hide().empty();
				        $('#frm-contact-us').removeClass('was-validated')
				        $('#frm-contact-us')[0].reset();

				       	if(res.code==200)
				        	$('.box-alert-message').html('<div class="alert alert-success alert-dismissible fade show" role="alert">ทางบริษัทได้รับข้อมูลของท่านเรียบร้อยแล้ว<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
				        else
				        	$('.box-alert-message').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">ขออภัยคะ ไม่สามารถส่งข้อมูลได้ในขณะนี้ กรุณาลองใหม่อีกครั้งค่ะ<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
				      }
				    });*/
			}
		    
		    form.classList.add('was-validated');

		    return false;
		});
	}
});