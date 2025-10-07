$(function(){
	if($('#editor_description').length)
	{
		DecoupledEditor
	        .create( document.querySelector( '#editor_description' ), {
	        	fontSize: {
		            options: [14, 16, 18, 20, 22, 24, 26, 28, 30, 32, 34, 36]
		        },
		        heading: {
		            options: [
		                { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
		                { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
		                { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
		                { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
		                { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
		                { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
		                { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
		            ]
		        },		        
	        	toolbar: {
				    items: [
				        'undo', 'redo',
				        '|', 'heading', 'sourceEditing',
				        '|', 'fontfamily', 'fontsize', 'fontColor', 'fontBackgroundColor',
				        '|', 'bold', 'italic', 'underline', 'strikethrough', 'subscript', 'superscript', 'code',
				        '|', 'link', 'blockQuote', 'codeBlock',
				        '|', 'alignment:left', 'alignment:right', 'alignment:center', 'alignment:justify',
				        '|', 'bulletedList', 'numberedList', 'todoList', 'outdent', 'indent'
				    ],
				    shouldNotGroupWhenFull: true
				}
	        })
	        .then( editor => {
	            const toolbarContainer = document.querySelector( '#toolbar-container' );

	            toolbarContainer.appendChild( editor.ui.view.toolbar.element );
	        } )
	        .catch( error => {
	            console.error( error );
	        } );

	    DecoupledEditor
	        .create( document.querySelector( '#editor_condition' ), {
	        	fontSize: {
		            options: [14, 16, 18, 20, 22, 24, 26, 28, 30, 32, 34, 36]
		        },
		        heading: {
		            options: [
		                { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
		                { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
		                { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
		                { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
		                { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
		                { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
		                { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
		            ]
		        },
	        	toolbar: {
				    items: [
				        'undo', 'redo',
				        '|', 'heading',
				        '|', 'fontfamily', 'fontsize', 'fontColor', 'fontBackgroundColor',
				        '|', 'bold', 'italic', 'underline', 'strikethrough', 'subscript', 'superscript', 'code',
				        '|', 'link', 'blockQuote', 'codeBlock',
				        '|', 'alignment:left', 'alignment:right', 'alignment:center', 'alignment:justify',
				        '|', 'bulletedList', 'numberedList', 'todoList', 'outdent', 'indent'
				    ],
				    shouldNotGroupWhenFull: true
				}
	        })
	        .then( editor => {
	            const toolbarContainer = document.querySelector( '#toolbar-container-condition' );

	            toolbarContainer.appendChild( editor.ui.view.toolbar.element );
	        } )
	        .catch( error => {
	            console.error( error );
	        } );
	}

  if($('.promotion_all').length)
  {
  	$('.promotion_all').click(function(){

  		if($(this).is(':checked'))
  		{
  			$('.promotion_new_member_code').prop("disabled", false);
  			$('.promotion_new_member_amount').prop("disabled", false);
  		}
  		else
  		{
  			$('.promotion_new_member_code').prop("disabled", true);
  			$('.promotion_new_member_amount').prop("disabled", true);
  		}
  	});
  }

  if($('.promotion_use_car').length)
  {
  	$('.promotion_use_car').change(function(){
  		var promotion_use_car = $(this).val();

  		if(promotion_use_car==2)
  			$('.id_car_model').prop("disabled", false);
  		else
  			$('.id_car_model').prop("disabled", true);
  	});
  }

  if($('#daterange_promotion_startdate').length)
  {
    $('#daterange_promotion_startdate').daterangepicker({
	    opens: 'right',
	    showDropdowns: true,
	    singleDatePicker : true,
	    autoApply: true,
	    autoUpdateInput: false,
	    minDate: moment(new Date($('#promotion_startdate').val())).format('DD/MM/YYYY'),
	    locale: {
	        format: 'DD/MM/YYYY',
	        cancelLabel: 'Clear'
	    }
		}, function(start, end, label) {
	    $('#daterange_promotion_startdate').on('apply.daterangepicker', function(ev, picker) {
	        $(this).val(picker.startDate.format('DD/MM/YYYY'));

	        var end_date = moment(picker.startDate).add(1,'days');
	        $('#promotion_enddate').val(picker.startDate.format('YYYY-MM-DD'));
	        $('#daterange_promotion_enddate').val(picker.startDate.format('DD/MM/YYYY'));
	        $('#daterange_promotion_enddate').data('daterangepicker').setStartDate(picker.startDate.format('DD/MM/YYYY'));
	        $('#daterange_promotion_enddate').data('daterangepicker').setEndDate(picker.startDate.format('DD/MM/YYYY'));
	   	}); 

    	$('#promotion_startdate').val(start.format('YYYY-MM-DD'));
  	});

  	$('#daterange_promotion_enddate').daterangepicker({
	    opens: 'right',
	    showDropdowns: true,
	    singleDatePicker : true,
	    autoApply: true,
	    autoUpdateInput: false,
	    minDate: moment(new Date($('#promotion_startdate').val())).format('DD/MM/YYYY'),
	    locale: {
	        format: 'DD/MM/YYYY',
	        cancelLabel: 'Clear'
	    }
		}, function(start, end, label) {
	    $('#daterange_promotion_enddate').on('apply.daterangepicker', function(ev, picker) {
	        $(this).val(picker.startDate.format('DD/MM/YYYY'));
	    }); 

    	$('#promotion_enddate').val(start.format('YYYY-MM-DD'));
  	});
	}

	if($('.choose_file').length)
	{
		//upload file
		var applyFiles = function() {
		      var upload_type = $(this).data('upload_type');
		      if (this.files.length <= 0) {
		          $('.choosen_banner').html('<i class="fas fa-upload" aria-hidden="true"></i> เลือกไฟล์');
		      } else {
		          $('.choosen_'+upload_type).empty();
		        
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
	}

	if($('.btn-submit-promotion').length)
	{
		$('.btn-submit-promotion').click(function(e){
			var form = $('#frm-promotion')[0];
			var editor_description = $('#editor_description').html();
			var editor_condition = $('#editor_condition').html();

			e.preventDefault();
            e.stopPropagation();

            $('#promotion_description').val(editor_description);
            $('#promotion_remark').val(editor_condition);
            
            notify_message('กรุณารอสักครู่ ระบบกำลังบันทึกข้อมูลค่ะ', '', 'disable_button');

            setTimeout( function () { 
              form.submit();
            }, 5000);

            return false;
			//form.submit();
		})
	}

	//coupon
	if($('.gen-coupon-code').length)
	{
		$('.gen-coupon-code').click(function(){
      var id_coupon = $(this).data('id_coupon');

      $.ajax({
          type: 'post',
          url: baseUrl+'/modal-gen-coupon-code/'+lang+'/'+id_branch,
          data: {'_token': csrf, id_coupon:id_coupon},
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

	if($('.btn-submit-coupon').length)
	{
		$('.btn-submit-coupon').click(function(e){
			var form = $('#frm-coupon')[0];
			var coupon_description = $('#editor_description').html();
			var coupon_remark = $('#editor_condition').html();

			e.preventDefault();
            e.stopPropagation();

            $('#coupon_description').val(coupon_description);
            $('#coupon_remark').val(coupon_remark);
            
            notify_message('กรุณารอสักครู่ ระบบกำลังบันทึกข้อมูลค่ะ', '', 'disable_button');

            setTimeout( function () { 
              form.submit();
            }, 5000);

            return false;
			//form.submit();
		})
	}

	if($('#daterange_coupon_startdate').length)
    {
	    $('#daterange_coupon_startdate').daterangepicker({
		    opens: 'right',
		    showDropdowns: true,
		    singleDatePicker : true,
		    autoApply: true,
		    autoUpdateInput: false,
		    minDate: moment(new Date($('#coupon_startdate').val())).format('DD/MM/YYYY'),
		    locale: {
		        format: 'DD/MM/YYYY',
		        cancelLabel: 'Clear'
		    }
			}, function(start, end, label) {
		    $('#daterange_coupon_startdate').on('apply.daterangepicker', function(ev, picker) {
		        $(this).val(picker.startDate.format('DD/MM/YYYY'));

		        var end_date = moment(picker.startDate).add(1,'days');
		        $('#coupon_enddate').val(picker.startDate.format('YYYY-MM-DD'));
		        $('#daterange_coupon_enddate').val(picker.startDate.format('DD/MM/YYYY'));
		        $('#daterange_coupon_enddate').data('daterangepicker').setStartDate(picker.startDate.format('DD/MM/YYYY'));
		        $('#daterange_coupon_enddate').data('daterangepicker').setEndDate(picker.startDate.format('DD/MM/YYYY'));
		   	}); 

	    	$('#coupon_startdate').val(start.format('YYYY-MM-DD'));
	  	});

	  	$('#daterange_coupon_enddate').daterangepicker({
		    opens: 'right',
		    showDropdowns: true,
		    singleDatePicker : true,
		    autoApply: true,
		    autoUpdateInput: false,
		    minDate: moment(new Date($('#coupon_startdate').val())).format('DD/MM/YYYY'),
		    locale: {
		        format: 'DD/MM/YYYY',
		        cancelLabel: 'Clear'
		    }
			}, function(start, end, label) {
		    $('#daterange_coupon_enddate').on('apply.daterangepicker', function(ev, picker) {
		        $(this).val(picker.startDate.format('DD/MM/YYYY'));
		    }); 

	    	$('#coupon_enddate').val(start.format('YYYY-MM-DD'));
	  	});
		}
});