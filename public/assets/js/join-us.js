$(function(){
  var csrf = $('meta[name="csrf-token"]').attr('content');

  $('.btn-join-us').click(function(){
    $.ajax({
      type: 'post',
      url: baseUrl+'/careers-detail/'+lang,
      data: {'_token': csrf, careers_detail:$(this).data('careers_detail'), careers_detail_mobile:$(this).data('careers_detail_mobile') },
      success: function(res){
        $('#modal-data').html( res );
        $('#modal-data .modal').modal({
            backdrop: 'static', 
            keyboard: false
        });
        $('.overlay').hide();
      }
    });
  });  
});