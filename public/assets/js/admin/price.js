function price_alert_message(alert, id_car_model, car_model_year, id_car_price)
{
    var alert_html = '';

    alert_html += '<div class="alert alert-5655d5 alert-dismissible fade show py-2" role="alert">';
        alert_html += '<strong>บันทึกข้อมูลแล้ว</strong>';
        alert_html += '<button type="button" class="close py-2" data-dismiss="alert" aria-label="Close">';
            alert_html += '<span aria-hidden="true">&times;</span>';
        alert_html += '</button>';
    alert_html += '</div>';

    $('.alert_message_'+alert+'_'+id_car_model+'_'+car_model_year+'_'+id_car_price).html(alert_html).fadeIn().delay(1000).fadeOut();
}

$(function(){
    if($('.period_start_date').length)
    {
        $('.period_start_date').each(function (){
            var start = ($(this).val())?moment($(this).val()):moment();
            var id_car_price = $(this).data('id_car_price');
            $('#period_start_date_'+id_car_price+' span').html(start.format('D MMM YYYY'));

            $('#period_start_date_'+id_car_price).daterangepicker({
                singleDatePicker: true,
                startDate: start,
                autoApply: true,
            }, function(start) {
                $('#period_start_date_'+id_car_price+' span').html(start.format('D MMM YYYY'));
                $('#period_start_date_'+id_car_price).val(start.format('YYYY-MM-DD'));
                $('#period_end_date_'+id_car_price).daterangepicker("option", "minDate", start.format('YYYY-MM-DD'));
            });
        });
    }

    if($('.period_end_date').length)
    {
        $('.period_end_date').each(function (){
            var id_car_price = $(this).data('id_car_price');
            var period_start_date = ($('#period_start_date_'+id_car_price+' span'))?moment($('#period_start_date_'+id_car_price+' span').text()):moment();
            var period_end_date = ($(this).val())?moment($(this).val()):moment();
            
            $('#period_end_date_'+id_car_price+' span').html(period_end_date.format('D MMM YYYY'));

            $('#period_end_date_'+id_car_price).daterangepicker({
                singleDatePicker: true,
                startDate: period_end_date,
                autoApply: true,
                minDate: period_start_date,
            }, function(period_end_date) {
                  $('#period_end_date_'+id_car_price+' span').html(period_end_date.format('D MMM YYYY'));
                  $('#period_end_date_'+id_car_price).val(period_end_date.format('YYYY-MM-DD'));
            });
        });
    }

    $('.btn-add-price').click(function(){
        $.ajax({
          type: 'post',
          url: baseUrl+'/add-holiday-price/'+lang+'/'+id_branch,
          data: {'_token': csrf, id_car_model: $(this).data('id_car_model'), company: $(this).data('company'), holiday:$(this).data('holiday'), car_with_driver:$(this).data('car_with_driver')},
          success: function(res){
            $('#modal-data').html( res );
            $('#modal-data .modal').modal();
            $('.overlay').hide();     
          }
        });
    });

    $('.btn-close-sell').click(function(){
        $.ajax({
          type: 'post',
          url: baseUrl+'/close-sell/'+lang+'/'+id_branch,
          data: {'_token': csrf, id_car_model: $(this).data('id_car_model'), month_close_sell:$(this).data('month_close_sell'), company: $(this).data('company')},
          success: function(res){
            $('#modal-data').html( res );
            $('#modal-data .modal').modal();
            $('.overlay').hide();     
          }
        });
    });
    
    $('.btn-save-price').click(function(){
        var id_car_model = $(this).data('id_car_model');
        var car_model_year = $(this).data('car_model_year');
        var id_car_price = $(this).data('id_car_price');
        var price_type = $(this).data('price_type');
        var daily_deposit_price = $('#deposit_price_'+id_car_model+'_'+car_model_year+'_'+id_car_price).val();
        var daily_grace_period_price = $('#grace_period_price_'+id_car_model+'_'+car_model_year+'_'+id_car_price).val();
        var alert = $(this).data('alert');
        var company = $(this).data('company');
        var car_with_driver = $(this).data('car_with_driver');

        if(price_type=='daily_price')
        {
            var daily_all_price = $('#all_price_'+id_car_model+'_'+car_model_year+'_'+id_car_price).val();
            var daily_member_price = $('#member_price_'+id_car_model+'_'+car_model_year+'_'+id_car_price).val();

            $.ajax({
                type: 'post',
                url: baseUrl+'/update-price/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_car_model:id_car_model, car_model_year:car_model_year, id_car_price:id_car_price, price_type:price_type, daily_all_price:daily_all_price, daily_member_price:daily_member_price, daily_deposit_price:daily_deposit_price, daily_grace_period_price:daily_grace_period_price, company:company, car_with_driver:car_with_driver},
                success: function(res){
                    price_alert_message(alert, id_car_model, car_model_year, id_car_price);
                }
            });
        }
        else
        if(price_type=='weekly_price')
        {
            var weekly_all_price = $('#weekly_price_'+id_car_model+'_'+car_model_year+'_'+id_car_price).val();

            $.ajax({
                type: 'post',
                url: baseUrl+'/update-price/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_car_model:id_car_model, car_model_year:car_model_year, id_car_price:id_car_price, price_type:price_type, weekly_all_price:weekly_all_price,  daily_deposit_price:daily_deposit_price, daily_grace_period_price:daily_grace_period_price, company:company, car_with_driver:car_with_driver},
                success: function(res){
                   price_alert_message(alert, id_car_model, car_model_year, id_car_price);
                }
            });
        }
        else
        if(price_type=='monthly_price')
        {
            var monthly_all_price = $('#monthly_price_'+id_car_model+'_'+car_model_year+'_'+id_car_price).val();

            $.ajax({
                type: 'post',
                url: baseUrl+'/update-price/'+lang+'/'+id_branch,
                data: {'_token': csrf, id_car_model:id_car_model, car_model_year:car_model_year, id_car_price:id_car_price, price_type:price_type, monthly_all_price:monthly_all_price,  daily_deposit_price:daily_deposit_price, daily_grace_period_price:daily_grace_period_price, company:company, car_with_driver:car_with_driver},
                success: function(res){
                   price_alert_message(alert, id_car_model, car_model_year, id_car_price);
                }
            });
        }      
    }); 

    $('.btn-save-minimum-day').click(function(){
        var id_car_model = $(this).data('id_car_model');
        var car_model_year = $(this).data('car_model_year');
        var id_car_price = $(this).data('id_car_price');
        var price_type = $(this).data('price_type');
        var minimum_day = $('#minimum_day_'+id_car_model+'_'+car_model_year+'_'+id_car_price).val();
        var alert = $(this).data('alert');
        var company = $(this).data('company');
        var car_with_driver = $(this).data('car_with_driver');

        $.ajax({
            type: 'post',
            url: baseUrl+'/update-price/'+lang+'/'+id_branch,
            data: {'_token': csrf, id_car_model:id_car_model, car_model_year:car_model_year, id_car_price:id_car_price, price_type:price_type, minimum_day:minimum_day, company:company,car_with_driver:car_with_driver },
            success: function(res){
               price_alert_message(alert, id_car_model, car_model_year, id_car_price);
            }
        });        
    });

    $(':radio[name="is_use_promotion"]').change(function() {
        var is_use_promotion = $(this).filter(':checked').val();
        var id_car_model = $(this).data('id_car_model');
        var car_model_year = $(this).data('car_model_year');
        var id_car_price = $(this).data('id_car_price');
        var price_type = $(this).data('price_type');
        var alert = $(this).data('alert');
        var company = $(this).data('company');
        var car_with_driver = $(this).data('car_with_driver');

        $.ajax({
            type: 'post',
            url: baseUrl+'/update-price/'+lang+'/'+id_branch,
            data: {'_token': csrf, id_car_model:id_car_model, car_model_year:car_model_year, id_car_price:id_car_price, price_type:price_type, is_use_promotion:is_use_promotion, company:company, car_with_driver:car_with_driver },
            success: function(res){
               price_alert_message(alert, id_car_model, car_model_year, id_car_price);
            }
        });
    });

    $('.is_use_promotion').change(function() {
        var is_use_promotion = $(this).filter(':checked').val();
        var id_car_model = $(this).data('id_car_model');
        var car_model_year = $(this).data('car_model_year');
        var id_car_price = $(this).data('id_car_price');
        var price_type = $(this).data('price_type');
        var alert = $(this).data('alert');
        var company = $(this).data('company');
        var car_with_driver = $(this).data('car_with_driver');

        $.ajax({
            type: 'post',
            url: baseUrl+'/update-price/'+lang+'/'+id_branch,
            data: {'_token': csrf, id_car_model:id_car_model, car_model_year:car_model_year, id_car_price:id_car_price, price_type:price_type, is_use_promotion:is_use_promotion, company:company, car_with_driver:car_with_driver },
            success: function(res){
               price_alert_message(alert, id_car_model, car_model_year, id_car_price);
            }
        });
    });

    $('.use_day').change(function(){ 
        var arr_use_day = [];
        var id_car_model = $(this).data('id_car_model');
        var car_model_year = $(this).data('car_model_year');
        var id_car_price = $(this).data('id_car_price');
        var price_type = $(this).data('price_type');
        var alert = $(this).data('alert');
        var company = $(this).data('company');
        var car_with_driver = $(this).data('car_with_driver');

        $("input[name='use_day[]']:checked").each(function (){
            arr_use_day.push($(this).val());
        });

        $.ajax({
            type: 'post',
            url: baseUrl+'/update-price/'+lang+'/'+id_branch,
            data: {'_token': csrf, id_car_model:id_car_model, car_model_year:car_model_year, id_car_price:id_car_price, price_type:price_type, use_day:arr_use_day, company:company, car_with_driver:car_with_driver },
            success: function(res){
               price_alert_message(alert, id_car_model, car_model_year, id_car_price);
            }
        });
    });

    $('.btn-save-holiday-period').click(function(){
        var id_car_model = $(this).data('id_car_model');
        var car_model_year = $(this).data('car_model_year');
        var id_car_price = $(this).data('id_car_price');
        var price_type = $(this).data('price_type');
        var period_start_date = (moment($('#period_start_date_'+id_car_price+' span').text())).format('YYYY-MM-DD');
        var period_end_date = (moment($('#period_end_date_'+id_car_price+' span').text())).format('YYYY-MM-DD');
        var alert = $(this).data('alert');
        var company = $(this).data('company');
        var car_with_driver = $(this).data('car_with_driver');
        
        $.ajax({
            type: 'post',
            url: baseUrl+'/update-price/'+lang+'/'+id_branch,
            data: {'_token': csrf, id_car_model:id_car_model, car_model_year:car_model_year, id_car_price:id_car_price, price_type:price_type, period_start_date:period_start_date, period_end_date:period_end_date, company:company, car_with_driver:car_with_driver },
            success: function(res){
               price_alert_message(alert, id_car_model, car_model_year, id_car_price)
            }
        });
    });
});