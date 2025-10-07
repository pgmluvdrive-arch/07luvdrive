function update_cart(id_order, e_voucher_items, e_voucher_price)
{
  var csrf = $('meta[name="csrf-token"]').attr('content');
  $.ajax({
    type: 'post',
    url: baseUrl+'/update-cart/'+lang,
    data: {'_token': csrf, id_order:id_order, e_voucher_items:e_voucher_items, e_voucher_price:e_voucher_price},
    dataType: 'json',
    success: function(res){
      if(res.code==200)
      {
        $('.text-total-price-'+id_order).html(ReplaceNumberWithCommas(res.data.total_order_items_price.toFixed(2)));
        $('.text-total-all-price').html(ReplaceNumberWithCommas(res.data.total_all_price.toFixed(2)));
      }
    }
  });
}

$(function(){
  var csrf = $('meta[name="csrf-token"]').attr('content');

  $('.btn-plus').click(function(){
    var id_e_voucher = $(this).data('id_e_voucher');
    var action = $(this).data('action');

    $('.text-items-'+id_e_voucher).html(function(i, val) { return +val+1 });
    if(action)
    {      
      var id_order = $(this).data('id_order');
      var e_voucher_items = parseInt($('.text-items-'+id_e_voucher).text());
      var e_voucher_price = parseInt($(this).data('e_voucher_price'));
      
      update_cart(id_order, e_voucher_items, e_voucher_price);
    }
  });

  $('.btn-minus').click(function(){
    var id_e_voucher = $(this).data('id_e_voucher');
    var action = $(this).data('action');

    $('.text-items-'+id_e_voucher).html(function(i, val) { 
      if((+val-1)<5)
        notify_message('สั่งซื้อขั้นต่ำ 5 ใบนะคะ');

      return ((+val-1)<5)?5:+val-1 
    });

    if(action)
    {
      var id_order = $(this).data('id_order');
      var e_voucher_items = parseInt($('.text-items-'+id_e_voucher).text());
      var e_voucher_price = parseInt($(this).data('e_voucher_price'));
      
      update_cart(id_order, e_voucher_items, e_voucher_price);
    }
  }); 

  $('.btn-add-cart').click(function(){
    var id_e_voucher = $(this).data('id_e_voucher');
    var e_voucher_items = $('.text-items-'+id_e_voucher).text();
    var e_voucher_price = parseFloat($(this).data('e_voucher_price'));
    var total_items = $('.num-cart-bag').text();
    var total_items = parseInt(total_items)+parseInt(e_voucher_items);

    $.ajax({
      type: 'post',
      url: baseUrl+'/add-cart/'+lang,
      data: {'_token': csrf, id_e_voucher:id_e_voucher, e_voucher_items:e_voucher_items, e_voucher_price:e_voucher_price},
      dataType: 'json',
      success: function(res){
        $('.show-cart').show();
        $('.num-cart-bag').html(total_items);

        if((total_items>=10)&&(total_items<=99))
          $('.num-cart-bag').css('right', '3.0%');
        else
        if(total_items>=100)
          $('.num-cart-bag').css('right', '2.9%');
      }
    });
  }); 

  $('.btn-buy').click(function(){
    var id_e_voucher = $(this).data('id_e_voucher');
    var e_voucher_items = $('.text-items-'+id_e_voucher).text();
    var e_voucher_price = parseFloat($(this).data('e_voucher_price'));

    $.ajax({
      type: 'post',
      url: baseUrl+'/add-cart/'+lang,
      data: {'_token': csrf, id_e_voucher:id_e_voucher, e_voucher_items:e_voucher_items, e_voucher_price:e_voucher_price},
      dataType: 'json',
      success: function(res){
        $('#frm-order').submit();
      }
    });
  });

  $('.show-cart').click(function(){
    $('#frm-order').submit();
  });

  $('.btn-confirm-order').click(function(e){
    var form = $('#frm-checkout')[0];
    var id_customer = $('#id_customer').val();

    if(id_customer)
    {
      if(form.checkValidity() === false)
      {
        e.preventDefault();
        e.stopPropagation();
      }
      else
        form.submit();
    }
    else
    {
      e.preventDefault();
      e.stopPropagation();
      
      notify_message('กรุณาเข้าสู่ระบบ หรือ สมัครสมาชิกค่ะ', 'not-found');
    }

    form.classList.add('was-validated'); 

    return false; 
  });

  if($('#btn-pay-now').length)
  {  
    var total_all_e_voucher_price = parseFloat($('#total_all_price').val()+'00');
    OmiseCard.configure({
      publicKey: 'pkey_test_5g2v9a90r0um5jz1qm9',
      image: baseUrl+'/public/assets/images/logo-luvdrive-circle.png',
      frameLabel: 'LuvDrive',
      frameDescription: 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต',
    });
    // Configuring your own custom button
    OmiseCard.configureButton('#btn-pay-now', {
      buttonLabel: 'ชำระเงิน',
      submitLabel: 'ชำระเงิน',
      amount: total_all_e_voucher_price,
      currency: 'thb',
      //defaultPaymentMethod: default_payment,
      //otherPaymentMethods : "promptpay"
    });
    
    // Then, attach all of the config and initiate it by 'OmiseCard.attach();' method
    OmiseCard.attach();

    $('#btn-pay-now').click(function(e){
      e.preventDefault();
      e.stopPropagation();       
            
      return false;
    });
  }
});