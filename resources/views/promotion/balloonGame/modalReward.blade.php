<div class="modal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-body pt-4">
          @include('promotion.balloonGame.boxReward')
      </div>
      <div class="modal-footer border-0 pt-0">
        <div class="col-12 text-center">
          <button type="button" class="btn-close-modal btn box-shadow-gray-hover rounded-pill fontsize14 px-4 bg-dark-gray-hover border-0 text-white" data-dismiss="modal">ปิดหน้าต่าง</button>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
var csrf = $('meta[name="csrf-token"]').attr('content');
if($('.btn-exchange').length)
{
  $('.btn-exchange').click(function(){      
    var id_reward = $(this).data('id_reward');
    var customer_point = $(this).data('customer_point');
    var reward_point = $(this).data('reward_point');
    
    $.ajax({
      type: 'post',
      url: baseUrl+'/promotion/exchange-reward/'+lang,
      data: {'_token': csrf, id_reward: id_reward, customer_point:customer_point, reward_point:reward_point},
      success: function(res){
        $('#modal-data').html( res );
        $('#modal-data .modal').modal();
        $('.overlay').hide();
      }
    });
  });
}
</script>