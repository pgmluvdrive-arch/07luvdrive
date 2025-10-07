function makeaction(){
    document.getElementById('btn_submit').disabled = false;  
}

function get_score(csrf, page, point_status)
{
	$('.content-loading').empty();
	$.ajax({
    type: 'post',
    url: baseUrl+'/get-point/'+lang,
    data: {'_token': csrf, page:page, point_status:point_status},
    beforeSend: function(){
      $('.content-loading').html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5></div>');
    },
    success: function(res){
      $('.content-loading').empty();
     
      $('#box-history-score').html(res).hide().fadeIn(1000);
    }
  });
}

function get_car(csrf, page, booking_status)
{
	$('.content-loading').empty();
	$.ajax({
      type: 'post',
      url: baseUrl+'/get-car/'+lang,
      data: {'_token': csrf, page:page, booking_status:booking_status},
      beforeSend: function(){
        $('.content-loading').html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5></div>');
      },
      success: function(res){
        $('.content-loading').empty();
       
        $('#box-history-car').html(res).hide().fadeIn(1000);
      }
    });
}

function get_reward(csrf, page, reward_status)
{
	$('.content-loading').empty();
	$.ajax({
      type: 'post',
      url: baseUrl+'/get-reward/'+lang,
      data: {'_token': csrf, page:page, reward_status:reward_status},
      beforeSend: function(){
        $('.content-loading').html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5></div>');
      },
      success: function(res){
        $('.content-loading').empty();
       
        $('#box-history-reward').html(res).hide().fadeIn(1000);
      }
    });
}

$(function(){
	var csrf = $('meta[name="csrf-token"]').attr('content');

	if(('#frm-update-profile').length)
	{
		$('#province').select2({
			theme: 'bootstrap4'
		});
		$('#amphur').select2({
			theme: 'bootstrap4'
		});
		$('#district').select2({
			theme: 'bootstrap4'
		});
		
		if($('#province').length)
			$('body').AutoProvince({
				PROVINCE: '#province', //  select สำหรับรายชื่อจังหวัด
				AMPHUR: '#amphur', //  select สำหรับรายชื่ออำเภอ
				DISTRICT: '#district', //  select สำหรับรายชื่อตำบล
				POSTCODE: '#postcode', //  input field สำหรับรายชื่อรหัสไปรษณีย์
				//GEOGRAPHY: '#geography', // input field แสดงภาค
				CURRENT_PROVINCE: $('#province').data('id_province'), //  แสดงค่าเริ่มต้น ใส่ไอดีจังหวัดที่เคยเลือกไว้
				CURRENT_AMPHUR: $('#amphur').data('id_amphur'), // แสดงค่าเริ่มต้น  ใส่ไอดีอำเภอที่เคยเลือกไว้
				CURRENT_DISTRICT: $('#district').data('id_district'), // แสดงค่าเริ่มต้น  ใส่ไอดีตำบลที่เคยเลือกไว้
				arrangeByName: true // กำหนดให้เรียงตามตัวอักษร ลำดับจังหวัด
			});

		if($('#tax_province').length)
			$('body').AutoProvince({
				PROVINCE: '#tax_province', //  select สำหรับรายชื่อจังหวัด
				AMPHUR: '#tax_amphur', //  select สำหรับรายชื่ออำเภอ
				DISTRICT: '#tax_district', //  select สำหรับรายชื่อตำบล
				POSTCODE: '#tax_postcode', //  input field สำหรับรายชื่อรหัสไปรษณีย์
				//GEOGRAPHY: '#geography', // input field แสดงภาค
				CURRENT_PROVINCE: $('#tax_province').data('id_province'), //  แสดงค่าเริ่มต้น ใส่ไอดีจังหวัดที่เคยเลือกไว้
				CURRENT_AMPHUR: $('#tax_amphur').data('id_amphur'), // แสดงค่าเริ่มต้น  ใส่ไอดีอำเภอที่เคยเลือกไว้
				CURRENT_DISTRICT: $('#tax_district').data('id_district'), // แสดงค่าเริ่มต้น  ใส่ไอดีตำบลที่เคยเลือกไว้
				arrangeByName: true // กำหนดให้เรียงตามตัวอักษร ลำดับจังหวัด
			});

		$("#btn-update-profile").click(function(e){
    	var form = $('#frm-update-profile')[0];
    	
   		if (form.checkValidity() === false) {
      	e.preventDefault();
      	e.stopPropagation();
	    }
			else
				form.submit();
			
	    form.classList.add('was-validated');

	    return false;
   	});
	}

	if($('#g-recaptcha-response-register').length)
	{
		setInterval(function(){
			grecaptcha.ready(function() {
			  	grecaptcha.execute('6LeRofwgAAAAAOgzWuP_sIyNvyr_OIMYD1HNCpKr', {action: 'register'}).then(function(token) {
			        document.getElementById('g-recaptcha-response-register').value = token;
			       	makeaction();
			  	});
			});
		 }, 5000); //you can set timeout for expired.
	}

	if($("#frm-login").length)
	{
   	$("#btn-customer-login").click(function(e){
    	var form = $('#frm-login')[0];
    	
    	$('.box-alert-message').empty();

   		if (form.checkValidity() === false) {
      	e.preventDefault();
      	e.stopPropagation();
	    }
			else
			{
		    $.ajax({
		      type: 'post',
		      url: baseUrl+'/check-customer/'+lang,
		      data: {'_token': csrf, customer_email: $('#customer_username').val(), customer_password: $('#customer_password').val(), 'page_type':'login',},
		      dataType: 'json',
		      beforeSend: function(){
		        $('.box-loading').show().html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5></div>');
		      },
		      success: function(res){
		        $('.box-loading').hide().empty();
		       	
		        if(res.is_user==0)
		        	$('.box-alert-message').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">'+res.message+'<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
		        else
		        	form.submit();
		      }
		    });
		  }
			
	    form.classList.add('was-validated');

	    return false;
   	});
  }	

  if($("#frm-update-password").length)
	{
   	$("#btn-update-password").click(function(e){
    	var form = $('#frm-update-password')[0];
    	var customer_password = $('#customer_password').val();
    	var customer_confirm_password = $('#customer_confirm_password').val();

   		if (form.checkValidity() === false) {
      	e.preventDefault();
      	e.stopPropagation();
	    }
	    else
			if(customer_password&&customer_confirm_password)
			{	
				if(customer_password!=customer_confirm_password)
				{
					$('.password-not-correct').html('รหัสผ่านไม่ตรงกันกับยืนยันรหัสผ่าน');

					e.preventDefault();
		      e.stopPropagation();
		    }
		    else
		    {
		    	$('.password-not-correct').empty();
		    	form.submit();
		    }
			}				
			
	    form.classList.add('was-validated');

	    return false;
   	});
  }	

  if($('#frm-update-tax-invoince').length)
  {
  	$('.tax_type').click(function() {
  		$('.tax_type').not(this).prop('checked', false);  

  		$('#box-'+$(this).val()).toggle(this.checked);
  	});
  }
	
	if($('#box-history-score').length)
	{
		var page = 1;
		var point_status = 1;

		get_score(csrf, page, point_status);

		$('.btn-point-status').click(function(){
			$('#box-history-score').empty();
			if (!$(this).hasClass('active')) 
	    {
	      $('.btn-point-status').removeClass('active');
	      $(this).addClass('active');
	    }

			get_score(csrf, 1, $(this).data('point_status'));
		});

    $(document).on('click','.pagination a', function(e) {
    		$('#box-history-score').empty();
		    e.preventDefault();

		    //to get what page, when you click paging
		    page = $(this).attr('href').split('page=')[1];
		    point_status = $('button.active').map(function() { return $(this).attr("data-point_status") }).get().toString();
		    //console.log(booking_status);

		    get_score(csrf, page, point_status);
		    location.hash = page;
		});
	}

	if($('#box-history-car').length)
	{
		var page = 1;
		var booking_status = 1;

		get_car(csrf, page, booking_status);

		$('.btn-booking-status').click(function(){
			$('#box-history-car').empty();
			if (!$(this).hasClass('active')) 
	    {
	      $('.btn-booking-status').removeClass('active');
	      $(this).addClass('active');
	    }

			get_car(csrf, 1, $(this).data('booking_status'));
		});

    $(document).on('click','.pagination a', function(e) {
    		$('#box-history-car').empty();
		    e.preventDefault();

		    //to get what page, when you click paging
		    page = $(this).attr('href').split('page=')[1];
		    booking_status = $('button.active').map(function() { return $(this).attr("data-booking_status") }).get().toString();
		    //console.log(booking_status);

		    get_car(csrf, page, booking_status);
		    location.hash = page;
		});
	}

	if($('#box-history-reward').length)
	{
		var page = 1;
		var reward_status = 0;

		get_reward(csrf, page, reward_status);

		$('.btn-reward-status').click(function(){
			$('#box-history-reward').empty();
			if (!$(this).hasClass('active')) 
	    {
	      $('.btn-reward-status').removeClass('active');
	      $(this).addClass('active');
	    }

			get_reward(csrf, 1, $(this).data('reward_status'));
		});

    $(document).on('click','.pagination a', function(e) {
  		$('#box-history-reward').empty();
	    e.preventDefault();

	    //to get what page, when you click paging
	    page = $(this).attr('href').split('page=')[1];
	    reward_status = $('button.active').map(function() { return $(this).attr("data-reward_status") }).get().toString();
	    //console.log(booking_status);

	    get_reward(csrf, page, reward_status);
	    location.hash = page;
		});
  }

	if($('.btn-exchange').length)
	{
		$('.btn-exchange').click(function(){      
      var id_reward = $(this).data('id_reward');
      var customer_point = $(this).data('customer_point');
      var reward_point = $(this).data('reward_point');
      
      //$('.content-loading').hide().empty();

      $.ajax({
	      type: 'post',
	      url: baseUrl+'/exchange-reward/'+lang,
	      data: {'_token': csrf, id_reward: id_reward, customer_point:customer_point, reward_point:reward_point},
	      beforeSend: function(){
	        /*$('.content-loading').show().html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5></div>');*/
	      },
	      success: function(res){
	        //$('.content-loading').hide().empty();
	        $('#modal-data').html( res );
					$('#modal-data .modal').modal();
					$('.overlay').hide();
	      }
	    });
  	});
	}

	if($('.btn-exchange-gifts').length)
	{
		$('.btn-exchange-gifts').click(function(){      
      var customer_point = $(this).data('customer_point');
      var reward_point = $(this).data('reward_point');
      var item_gifts = $(this).data('item_gifts');

      $.ajax({
	      type: 'post',
	      url: baseUrl+'/exchange-gifts/'+lang,
	      data: {'_token': csrf, customer_point:customer_point, reward_point:reward_point, item_gifts:item_gifts},
	      beforeSend: function(){
          $('.box-loading-random').show().html('<div class="text-center"><span  class="spinner-border text-white" role="status" style="width: 3rem; height: 3rem;"></span><h3 class="mt-2 text-white">กรุณารอสักครู่</h3></div>');
        },
	      success: function(res){
	        $('.box-loading-random').hide().empty();
	        
	        if(item_gifts==5)
	        	$('.btn-exchange-gifts').prop("disabled", true);

          $('.show-random-code').addClass('search-fade');
          $('.search-fade').show();
          $('.show-random-code').html(res).fadeIn('100');

          $('.btn-close-random').click(function(){
            $('.show-random-code').removeClass('search-fade');
            $('.search-fade').hide();
            $('.show-random-code').empty();
            location.reload();
          });
	      }
	    });
  	});
	}
	
	if($(".show-old-password").length)
	{
		$('#customer_old_password').keyup(function(){
		  $.ajax({
	      type: 'post',
	      url: baseUrl+'/check-customer/'+lang,
	      data: {'_token': csrf, id_customer:$('#id_customer').val(), customer_password:$(this).val(), 'page_type':'change_password'},
	      dataType: 'json',
	      success: function(res){
	        $('.message_password').html(res.message);
	      }
	    });
		});

		$(".show-old-password").click(function() {
      $(this).toggleClass("fa-eye fa-eye-slash");
      var input = $($(this).attr("toggle"));
      if ($('#customer_old_password').attr("type") == "password")
        $('#customer_old_password').attr("type", "text");
      else
        $('#customer_old_password').attr("type", "password");
  	});
	}

	if($(".show-password").length)
		$(".show-password").click(function() {
      $(this).toggleClass("fa-eye fa-eye-slash");
      var input = $($(this).attr("toggle"));
      if ($('#customer_password').attr("type") == "password")
        $('#customer_password').attr("type", "text");
      else
        $('#customer_password').attr("type", "password");
  	});

	if($(".show-confirm-password").length)
  	$(".show-confirm-password").click(function() {
      $(this).toggleClass("fa-eye fa-eye-slash");
      var input = $($(this).attr("toggle"));
      if ($('#customer_confirm_password').attr("type") == "password")
        $('#customer_confirm_password').attr("type", "text");
      else
        $('#customer_confirm_password').attr("type", "password");
  	});

	if($("#frm-register").length)
	{
		var csrf = $('meta[name="csrf-token"]').attr('content');
		var isValidity = 1;

		$('#customer_email').keyup(function(){
		  $.ajax({
	      type: 'post',
	      url: baseUrl+'/check-customer/'+lang,
	      data: {'_token': csrf, customer_email: $(this).val(), 'page_type':'register'},
	      dataType: 'json',
	      success: function(res){
	        if(res.is_user)
	        	isValidity = 0;
	        else
	        	isValidity = 1;

	        $('.found-email').html(res.message);
	      }
	    });
		});
		
   	$("#frm-register").on('submit', function(){
    	var form = $(this)[0];
   		var customer_password = $('#customer_password').val();
    	var customer_confirm_password = $('#customer_confirm_password').val();

   		if (form.checkValidity() === false) {
	      	event.preventDefault();
	      	event.stopPropagation();
	    }

	    if(isValidity == 0)
	    {
	    	event.preventDefault();
	      event.stopPropagation();
	    }

	    if(customer_password&&customer_confirm_password)
			{	
				if(customer_password!=customer_confirm_password)
				{
					$('.password-not-correct').html('รหัสผ่านไม่ตรงกันกับยืนยันรหัสผ่าน');

					event.preventDefault();
		      event.stopPropagation();
		    }
		    else
		    	$('.password-not-correct').empty();
			}
			
	    form.classList.add('was-validated');
   	});
  }	

  if($("#frm-forgot-password").length)
	{
		var csrf = $('meta[name="csrf-token"]').attr('content');
		var isValidity = 1;

		$('#customer_email').keyup(function(){
			$('.found-email').empty();
		  $.ajax({
	      type: 'post',
	      url: baseUrl+'/check-customer/'+lang,
	      data: {'_token': csrf, customer_email: $(this).val(), 'page_type':'forgot_password'},
	      dataType: 'json',
	      success: function(res){
	        if(res.is_user)
	        	isValidity = 1;
	        else
	        	isValidity = 0;

	        $('.found-email').html(res.message);
	      }
	    });
		});
		
   	$("#btn_submit").click(function(e){
    	var form = $('#frm-forgot-password')[0];
    	var g_recaptcha = $('#g-recaptcha-response-register').val();	

   		if (form.checkValidity() === false) {
      	e.preventDefault();
      	e.stopPropagation();
	    }
			else
			if(isValidity == 0)
	    {
	    	e.preventDefault();
	      e.stopPropagation();
	    }
	    else
	    {
	    	$('.found-email').empty();
		    $.ajax({
		      type: 'post',
		      url: baseUrl+'/send-password/'+lang,
		      data: {'_token': csrf, g_recaptcha:g_recaptcha, customer_email: $('#customer_email').val()},
		      dataType: 'json',
		      beforeSend: function(){
		        $('.box-loading').show().html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5><h5 class="mt-2">ระบบกำลังจัดส่งข้อมูลให้ท่าน</h5></div>');
		      },
		      success: function(res){
		        $('.box-loading').hide().empty();
		       
		       	if(res.code==200)
		        	$('.box-alert-message').html('<div class="alert alert-success alert-dismissible fade show" role="alert">ระบบจัดส่งรายละเอียดการเข้าใช้เว็บไซต์ไปยังอีเมลของท่าน หากท่านไม่พบอีเมลในกล่องจดหมาย กรุณาตรวจสอบที่เมนู SPAM (อีเมลขยะ)<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
		        else
		        	$('.box-alert-message').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">ขออภัยคะ ไม่พบอีเมลของท่าน กรุณาตรวจสอบอีกครั้ง<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
		      }
		    });
		  }

	    form.classList.add('was-validated');

	    return false;
   	});
  }	

  //upload file
  var applyFiles = function() {
    var upload_type = $(this).data('upload_type');
    if (this.files.length <= 0) {
      $('.choosen_id_card').html('No file choosen.');
      $('.choosen_driver_card').html('No file choosen.');
      //$('.guide').show();
    } else {
      $('.choosen_'+upload_type).empty();
      //$('.guide').hide();
      
      for (var i = 0; i < this.files.length; ++i) {
        $('.choosen_'+upload_type).append($('<li style="list-style: none;">').html(this.files[i].name));
      }
    }
  }

  $('.choose_file').each(function() {
    applyFiles.call(this);
  }).change(function() {
    applyFiles.call(this);
  });
});