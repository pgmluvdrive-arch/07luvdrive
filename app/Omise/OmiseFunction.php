<?php
namespace App\Omise;

require_once dirname(__FILE__,3).'/app/Omise/OmiseL/lib/Omise.php';
define('OMISE_API_VERSION', '2019-05-29');
define('OMISE_PUBLIC_KEY', 'pkey_test_5g2v9a90r0um5jz1qm9');
define('OMISE_SECRET_KEY', 'skey_test_5g2v9a910991th20lnu');

class OmiseFunction
{
	public static function charge(Array $data)
    {
        return \OmiseCharge::create($data);
    }

    public static function source(Array $data)
    {
        return \OmiseSource::create($data);
    }

}