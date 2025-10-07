function deleteOtherBranch(id_return_other_branch, branch_title, car_location_title){
    if (!confirm("ต้องการลบ "+branch_title+" "+car_location_title+" ใช่หรือไม่"))
        return false;
    else
    {
        $.ajax({
            type: 'post',
            url: baseUrl+'/branch-manage/delete-return-other-branch/'+lang+'/'+id_branch,
            data: {'_token': csrf, id_return_other_branch:id_return_other_branch},
            success: function(res){
                if(res.success==1)
                    $('.tr-'+id_return_other_branch).hide();
            }
        });
    }
}

$(function(){
    if($('.btn-edit-branch').length)
    {
        $('.btn-edit-branch').click(function(){
            var id_branch = $(this).data('id_branch');

            $.ajax({
                type: 'post',
                url: baseUrl+'/branch-manage/modal-edit-branch/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_branch:id_branch},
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

    if($('.add-return-other-branch').length)
    {
        $("#id_car_location").chained("#id_other_branch");

        $('.add-return-other-branch').click(function(){
            let id_branch_edit = $('#id_branch_edit').val();
            let id_return_other_branch = $(this).data('id_return_other_branch');
            let id_other_branch = $('#id_other_branch').find(':selected').attr('data-id_branch')
            let return_other_branch_price = $('#return_other_branch_price').val();
            let id_car_location = $('#id_car_location').val();

            $.ajax({
                type: 'post',
                url: baseUrl+'/branch-manage/edit-return-other-branch/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_branch_edit:id_branch_edit, id_return_other_branch:id_return_other_branch, id_other_branch:id_other_branch, return_other_branch_price:return_other_branch_price, id_car_location:id_car_location},
                success: function(res){
                    $('.tb-return-other-branch').append('<tr class="tr-'+res.id_return_other_branch+'"><td>'+res.branch_title+'</td><td>'+res.car_location_title+'</td><td>'+res.return_other_branch_price+'</td><td class="text-md-center align-middle"><a href="javascript:void(0)" class="text-orange btn-delete-other-branch" data-id_return_other_branch="'+res.id_return_other_branch+'"><i class="fa-regular fa-trash-can font-size-16"></i></a></td></tr>');

                    $('.btn-delete-other-branch').click(function() {
                        let id_return_other_branch = $(this).data('id_return_other_branch');

                        deleteOtherBranch(id_return_other_branch, res.branch_title, res.car_location_title);
                        
                    });
                }
            });
        });
    }

    if($('#province').length)
    {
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
    }

    if($('.btn-delete-other-branch').length)
    {
        $('.btn-delete-other-branch').click(function() {
            let id_return_other_branch = $(this).data('id_return_other_branch');
            let branch_title = $(this).data('branch_title');
            let car_location_title = $(this).data('car_location_title');

            deleteOtherBranch(id_return_other_branch, branch_title, car_location_title);
        });
    }
});