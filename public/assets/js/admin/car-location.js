$(function(){
    if($('.btn-edit-car-location').length)
    {
        $('.btn-edit-car-location').click(function(){
            var id_car_location = $(this).data('id_car_location');

            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-edit-car-location/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_car_location:id_car_location},
                beforeSend: function(){
                    $('.box-loading').show().html('<div class="text-center"><span  class="spinner-border text-orange" role="status" style="width: 3rem; height: 3rem;"></span><h5 class="mt-2">กรุณารอสักครู่</h5></div>');
                  },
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
        });
    }
});