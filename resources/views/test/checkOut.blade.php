@php
  include('vendor/omise-php/lib/Omise.php');
  define('OMISE_API_VERSION', '2019-05-29');
  define('OMISE_PUBLIC_KEY', 'pkey_test_5g2v9a90r0um5jz1qm9');
  define('OMISE_SECRET_KEY', 'skey_test_5g2v9a910991th20lnu');

  $charge = OmiseCharge::create(array(
    'amount' => 10000,
    'currency' => 'thb',
    'card' => $_POST["omiseToken"]
  ));

  echo $charge['status'].'<br>Total : '.$charge['amount'].' THB.';

  echo '<pre>';
  print_r($charge['card']);
  print_r($charge);
@endphp