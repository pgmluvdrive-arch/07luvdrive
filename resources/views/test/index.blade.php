<html lang="{{ app()->getLocale() }}">
<form name="checkoutForm" method="POST" action="{{ url('check-out/'.app()->getLocale()) }}">
  {{ csrf_field() }} 
  <script type="text/javascript" src="https://cdn.omise.co/omise.js"
    data-key="pkey_test_5g2v9a90r0um5jz1qm9"
    data-image="http://bit.ly/customer_image"
    data-frame-label="Merchant site name"
    data-button-label="Pay now"
    data-submit-label="Submit"
    data-location="no"
    data-amount="10000"
    data-currency="thb"
    >
  </script>
  <!--the script will render <input type="hidden" name="omiseToken"> for you automatically-->
</form>
</html>