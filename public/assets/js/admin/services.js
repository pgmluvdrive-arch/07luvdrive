function addCarList()
{
    $('.tb-carpart-list').append('<tr id="tr-id-carpart-list-2"><td>2</td><td class="text-center"><input type="text" class="form-control form-control-sm"></td><td class="text-center"><input type="text" class="form-control form-control-sm"></td><td class="text-center"><input type="text" class="form-control form-control-sm"></td><td class="text-center"><input type="text" class="form-control form-control-sm"></td><td class="text-right align-middle"><a href="javascript:void(0)" class="text-orange mr-1 font-size-18 add-carpart-list" title="เพิ่มรายการ"><i class="fa-solid fa-circle-plus"></i></a></td></tr>');

    $('.add-carpart-list').click(function(){
        addCarList();
    });
}
$(function(){
    if($('#name').length)
    {
        $('#name').keyup(function(){
            $('#id_customer').val('');
            autoComplete('name');
        });
    }


    if($('.add-carpart-list').length)
    {
        $('.add-carpart-list').click(function(){
            addCarList();
        });
    }

	if($('.delete-carpart-list').length)
    {
        $('.delete-carpart-list').click(function(){
            let id_carpart_list = $(this).data('id_carpart_list');
            alert(id_carpart_list);
        });
    }

    if($('.choose_file').length)
    {
        var applyFiles = function() {
            if (this.files.length <= 0) {
                $('.choosen_image_car_repair').html('<i class="fas fa-upload" aria-hidden="true"></i> เลือกไฟล์');
            } 
            else
            {
                $('.choosen_image_car_repair').empty();

                for (var i = 0; i < this.files.length; ++i) {
                    $('.choosen_image_car_repair').append($('<li style="list-style: none;">').html(this.files[i].name));
                }
            }
        }

        $('.choose_file').each(function() {
            applyFiles.call(this);
        }).change(function() {
            applyFiles.call(this);
        });
    }

    if($('#daterange_problem_date').length)
    {
        $('#daterange_problem_date').daterangepicker({
            opens: 'left',
            showDropdowns: true,
            singleDatePicker : true,
            autoUpdateInput: false,
            autoApply: true,
            locale: {
                format: 'DD/MM/YYYY',
                cancelLabel: 'Clear'
            }
        }, function(start, end, label) {
            $('#daterange_problem_date').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY'));
            }); 

            $('#problem_date').val(start.format('YYYY-MM-DD'));
        });  
    }
});