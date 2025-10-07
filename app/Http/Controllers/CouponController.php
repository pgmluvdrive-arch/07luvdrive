<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use GuzzleHttp\Client;
use Carbon\Carbon;
use App\Helpers\GlobalHelper;
use App\Models\GlobalModel;
use App;
use Config;
use App\Http\Controllers\Api\ScheduledController;
use App\Omise\OmiseFunction;

class CouponController extends Controller
{
    public function __construct()
    {   
        $this->data['js'] = array('coupon.js');
        $this->api_scheduled = new ScheduledController;
    }

    public function allCoupon($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $id_customer = (isset(session('customer')->id_customer)&&session('customer')->id_customer)?session('customer')->id_customer:0;
        $ip_address = $request->ip();
        $id_e_voucher = '';
        $order_status = -1;
        $this->data['e_voucher'] = GlobalModel::get_e_voucher();
        $this->data['e_voucher_order'] = GlobalModel::get_e_voucher_order($id_customer, $ip_address, $id_e_voucher, $order_status);

        //$res_delete_order_expired = $this->api_scheduled->delete_order_expired();
        //$delete_order_expired_info = response()->json($res_delete_order_expired);
        //$arr_delete_order_expired = json_decode($delete_order_expired_info->getContent());
        //$delete_order_expired =  $arr_delete_order_expired->original;

        return view('e-coupon.allCoupon')->with('data', $this->data);
    }

    public function addCart($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        //$order_list = json_decode($request['order_list']);
        $ip_address = $request->ip();
        $id_customer = (isset(session('customer')->id_customer)&&session('customer')->id_customer)?session('customer')->id_customer:0;
        $id_e_voucher = $request['id_e_voucher'];
        $order_status = -1;

        $get_e_voucher_order = GlobalModel::get_e_voucher_order($id_customer, $ip_address, $id_e_voucher, $order_status);

        if(isset($get_e_voucher_order)&&$get_e_voucher_order)
        {
            $e_voucher_items = $get_e_voucher_order->order_items+$request['e_voucher_items'];

            $data_order = array(
                'order_items' => $e_voucher_items,
                'total_order_items_price' => $e_voucher_items*$request['e_voucher_price'],
                'update_by' => $id_customer,
                'update_datetime' => date('Y-m-d H:i:s'),
            );

            DB::table('app_e_voucher_order')
                ->where('id_e_voucher', $id_e_voucher)
                ->where('ip_address', $ip_address)
                ->update($data_order);
        }
        else
        {
            $data_order = array(
                'id_customer' => $id_customer,
                'id_e_voucher' => $request['id_e_voucher'],
                'order_items' => $request['e_voucher_items'],
                'order_per_price' => $request['e_voucher_price'],
                'total_order_items_price' => $request['e_voucher_items']*$request['e_voucher_price'],
                'order_status' => -1,
                'add_by' => $id_customer,
                'add_datetime' => date('Y-m-d H:i:s'),
                'update_by' => $id_customer,
                'update_datetime' => date('Y-m-d H:i:s'),
                'expired_order_datetime' => date('Y-m-d H:i:s', strtotime('+30 minutes')),
                'ip_address' => $ip_address
            );

            $id_order = DB::table('app_e_voucher_order')->insertGetId($data_order);
        }

        return response()->json([ 'code' => 200, 'message'=> '', 'data' => $data_order ]);
    }

    public function updateCart($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $ip_address = $request->ip();
        $id_customer = (isset(session('customer')->id_customer)&&session('customer')->id_customer)?session('customer')->id_customer:0;
        $id_e_voucher = '';
        $order_status = -1;

        if(isset($request['id_order'])&&$request['id_order'])
        {
            $data_order = array(
                'order_items' => $request['e_voucher_items'],
                'total_order_items_price' => $request['e_voucher_items']*$request['e_voucher_price'],
                'update_by' => $id_customer,
                'update_datetime' => date('Y-m-d H:i:s'),
            );

            DB::table('app_e_voucher_order')
                ->where('id_order', $request['id_order'])
                ->update($data_order);

            $get_e_voucher_order = GlobalModel::get_e_voucher_order($id_customer, $ip_address, $id_e_voucher, $order_status);
            
            $total_all_price = 0;
            if(isset($get_e_voucher_order)&&$get_e_voucher_order)
            {
                foreach ($get_e_voucher_order as $item) 
                    $total_all_price = $total_all_price+$item->total_order_items_price;

                $data_order['id_order'] = $request['id_order'];
                $data_order['total_all_price'] = $total_all_price;
            }

            return response()->json([ 'code' => 200, 'message'=> '', 'data' => $data_order ]);
        }
        else
            return response()->json([ 'code' => 304, 'message'=> 'can not update', 'data' => '' ]);
        
    }

    public function orderList($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
        
        $ip_address = $request->ip();
        $id_customer = (isset(session('customer')->id_customer)&&session('customer')->id_customer)?session('customer')->id_customer:0;
        $get_e_voucher_order = GlobalModel::get_e_voucher_order($id_customer, $ip_address);
        
        $total_all_e_voucher_price = 0;
        if(isset($get_e_voucher_order)&&$get_e_voucher_order)
        {
            foreach ($get_e_voucher_order as $item) 
            {
                $get_e_voucher = GlobalModel::get_e_voucher($item->id_e_voucher);

                $data_order[$item->id_e_voucher] = array(
                    'id_order' => $item->id_order,
                    'id_e_voucher' => $item->id_e_voucher,
                    'e_voucher_title' => $get_e_voucher->e_voucher_title,
                    'e_voucher_price' => $item->order_per_price,
                    'e_voucher_image' => $get_e_voucher->e_voucher_image,
                    'e_voucher_image_back' => $get_e_voucher->e_voucher_image_back,
                    'total_e_voucher_items' => $item->order_items,
                    'total_e_voucher_price' => $item->total_order_items_price
                );

                $total_all_e_voucher_price = $total_all_e_voucher_price+$item->total_order_items_price;
            }          
        }

        $this->data['order_list'] = (isset($data_order)&&$data_order)?$data_order:array();
        $this->data['total_all_e_voucher_price'] = $total_all_e_voucher_price;

        return view('e-coupon.orderList')->with('data', $this->data);
    }

    public function checkOutOrder($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang); 

        if($request['payment_method']==1)
        {
            $ip_address = $request->ip();
            $id_customer = (isset(session('customer')->id_customer)&&session('customer')->id_customer)?session('customer')->id_customer:0;
            $total_all_e_voucher_price = 0;
            $get_e_voucher_order = GlobalModel::get_e_voucher_order($id_customer, $ip_address);

            if(isset($get_e_voucher_order)&&$get_e_voucher_order)
            {
                foreach ($get_e_voucher_order as $item)                     
                    $total_all_e_voucher_price = $total_all_e_voucher_price+$item->total_order_items_price;
            }

            $this->data['total_all_price'] = $total_all_e_voucher_price;

            return view('e-coupon.paymentForm')->with('data', $this->data);
        }
        else
        if($request['payment_method']==2)
            return redirect('order-thankyou/'.$lang);
    }

    public function completeOrder($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
        
        $ip_address = $request->ip();
        $id_customer = (isset(session('customer')->id_customer)&&session('customer')->id_customer)?session('customer')->id_customer:0;
        $order_status = (isset($request['omiseToken'])&&$request['omiseToken'])?2:1;
        $id_e_voucher = '';
        $arr_omise = array();

        if(isset($request['omiseToken'])&&$request['omiseToken'])
        {
            $payment_method = 1;
            $data_omise = $this->charge($request['total_all_price'], $request['omiseToken']);

            /* qr code
            $data_omise = $this->charge_other_payment($request['total_all_price'], 'promptpay', $lang);
            $img_qr = $data_omise['source']['scannable_code']['image']['download_uri'];
            */

            if($data_omise['status']=='successful')
                $paid_at = date('Y-m-d H:i:s', strtotime($data_omise['paid_at']));
            else
            if($data_omise['status']=='failed')
                $paid_at = $data_omise['paid_at'];

            $omise_card_data = array(
                'country' => $data_omise['card']['country'],
                'financing' => $data_omise['card']['financing'],
                'bank' => $data_omise['card']['bank'],
                'brand' => $data_omise['card']['brand'],
                'last_digits' => $data_omise['card']['last_digits'],
                'name' => $data_omise['card']['name'],
                'expiration_month' => $data_omise['card']['expiration_month'],
                'expiration_year' => $data_omise['card']['expiration_year'],
                'created_at' => $data_omise['card']['created_at'],
                'paid_at' => $data_omise['paid_at']
            );

            $arr_omise['payment_method'] = $payment_method;
            $arr_omise['omise_status'] = $data_omise['status'];
            $arr_omise['failure_code'] = $data_omise['failure_code'];
            $arr_omise['failure_message'] = $data_omise['failure_message'];
            $arr_omise['omise_card_data'] = json_encode($omise_card_data);
            $arr_omise['omise_paid_at'] = $paid_at;

            $id_order_complete = $this->create_order_complete($id_customer, $ip_address, $order_status, $arr_omise);

            $this->data['data_omise'] = $arr_omise;
        }
        else
        {
            $data_order_complete['payment_method'] = 2;
            $id_order_complete = $this->create_order_complete($id_customer, $ip_address, $order_status, $arr_omise);
        } 

        $get_order_complete = GlobalModel::get_order_complete($id_order_complete);
        $get_e_voucher_order = GlobalModel::get_e_voucher_order($id_customer, $ip_address, $id_e_voucher, $order_status, $id_order_complete);

        $this->data['e_voucher_order'] = $get_e_voucher_order;
        $this->data['order_complete'] = $get_order_complete;        

        return view('e-coupon.completeOrder')->with('data', $this->data);
    }

    private function charge($amount, $omiseToken)
    {
        return OmiseFunction::charge(array(
            'amount' => $amount,
            'currency' => 'THB',
            'card' => $omiseToken
        ));  
    }

    private function create_order_complete($id_customer, $ip_address, $order_status, $data_omise)
    {
        $get_e_voucher_order = GlobalModel::get_e_voucher_order($id_customer, $ip_address);
        $total_all_e_voucher_price = 0;
        if(isset($get_e_voucher_order)&&$get_e_voucher_order)
        {
            foreach ($get_e_voucher_order as $item) 
            {
                $update_order_data = array(
                    'id_customer' => $id_customer,
                    'order_status' => $order_status,
                    'update_by' => $id_customer,
                    'update_datetime' => date('Y-m-d H:i:s')
                );
                
                DB::table('app_e_voucher_order')
                    ->where('id_order', $item->id_order)
                    ->update($update_order_data);
                
                $total_all_e_voucher_price = $total_all_e_voucher_price+$item->total_order_items_price;
            }
        }

        $get_order_code = $this->get_order_code();
        if (isset($get_order_code->order_code)&&$get_order_code->order_code) 
        {
            $last_order_code = $get_order_code->order_code;
            $no = (int)$last_order_code;
            $no++;
            $num_code = sprintf("%03d", $no);
            $order_code = $num_code;
        } 
        else
            $order_code = (date('y', strtotime('+543 years'))) . '0001';
        
        $data_order_complete = array(
            'order_code' => $order_code,
            'id_customer' => $id_customer,
            'total_all_price' => $total_all_e_voucher_price,
            'order_complete_status' => 1,
            'payment_method' => (isset($data_omise['payment_method'])&&$data_omise['payment_method'])?$data_omise['payment_method']:2,
            'omise_status' => (isset($data_omise['omise_status'])&&$data_omise['omise_status'])?$data_omise['omise_status']:'',
            'omise_card_data' => (isset($data_omise['omise_card_data'])&&$data_omise['omise_card_data'])?$data_omise['omise_card_data']:'',
            'omise_failure_code' => (isset($data_omise['failure_code'])&&$data_omise['failure_code'])?$data_omise['failure_code']:'',
            'omise_failure_message' => (isset($data_omise['failure_message'])&&$data_omise['failure_message'])?$data_omise['failure_message']:'',
            'omise_paid_at' => (isset($data_omise['omise_paid_at'])&&$data_omise['omise_paid_at'])?$data_omise['omise_paid_at']: null,
            'add_by' => $id_customer,
            'add_datetime' => date('Y-m-d H:i:s'),
            'update_by' => $id_customer,
            'update_datetime' => date('Y-m-d H:i:s')
        ); 
        
        $id_order_complete = DB::table('app_e_voucher_order_complete')->insertGetId($data_order_complete);
        
        if($id_order_complete)
        {
            $data_update_order_complete = array(
                'id_order_complete' => $id_order_complete
            );
            DB::table('app_e_voucher_order')
                ->where('id_customer', $id_customer)
                ->where('ip_address', $ip_address)
                ->update($data_update_order_complete);
        }

        return $id_order_complete;
    }

    private function charge_other_payment($amount, $charge_type, $lang)
    {
        $data_source = OmiseFunction::source(array(
           'amount' => $amount,
           'currency' => 'THB',
           'type' => $charge_type
        ));

        return OmiseFunction::charge(array(
            'amount' => $amount,
            'currency' => 'THB',
            'return_uri' => url('complete-order/'.$lang.'?soure='.$data_source['id']),
            'source' => $data_source['id']
        ));
    }
    
    private function get_order_code()
    {
        return DB::table('app_e_voucher_order_complete')
            ->orderBy('id_order_complete', 'desc')
            ->first();
    }
}