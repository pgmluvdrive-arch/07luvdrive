$(function(){
  if($('.btn-forgot-password').length)
  {
    $('.btn-forgot-password').click(function(){
      $.ajax({
        type: 'post',
        url: baseUrl+'/modal-forgot-password/'+lang,
        data: {'_token': csrf},
        success: function(res){
          $('#modal-data').html( res );
          $('#modal-data .modal').modal();
          $('.overlay').hide();     
        }
      });
    });
  }

  if($("#frm-login").length)
  {
    $(".btn-login").click(function(e){
      var form = $('#frm-login')[0];
      
      $('.login-alert-message').empty();

      if (form.checkValidity() === false) {
        e.preventDefault();
        e.stopPropagation();
      }
      else
      {
        $.ajax({
          type: 'post',
          url: baseUrl+'/submit-admin-data/'+lang,
          data: {'_token': csrf, username: $('#username').val(), password: $('#password').val()},
          dataType: 'json',
          beforeSend: function(){
            $('.login-alert-message').show().html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5></div>');
          },
          success: function(res){
            if(res.is_user==0)
              $('.login-alert-message').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">'+res.message+'<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
            else
              form.submit();
          }
        });
      }
      
      form.classList.add('was-validated');

      return false;
    });
  } 
});