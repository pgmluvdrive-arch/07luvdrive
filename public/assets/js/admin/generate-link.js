$(function(){
    if($('.btn-generate-link').length)
    {
        $('.btn-generate-link').click(function(){
            var id_generate_link = $(this).data('id_generate_link');
            $.ajax({
                type: 'post',
                url: baseUrl+'/modal-generate-link/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_generate_link:id_generate_link},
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