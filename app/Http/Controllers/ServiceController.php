<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Api\LineController;
use App\Helpers\GlobalHelper;
use App\Models\BookingModel;
use App\Models\GlobalModel;
use App\Models\AdminModel;
use App\Models\CarModel;
use App\Models\MaintenanceModel;
use App;
use Config;

class ServiceController extends Controller
{
    public function __construct()
    {   
        $this->id_branch = 1;

        $this->api_line = new LineController;

        $this->data['js'] = array('service.js');
    }

    public function reportCarProblem($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $get_car_model = GlobalModel::get_car_model($this->id_branch);
        if(isset($get_car_model)&&$get_car_model)
        {
            foreach ($get_car_model as $item)
            {
                $arr_car_model[$item->id_car_model] = array(
                    'id_brand' => $item->id_brand,
                    'id_car_model' => $item->id_car_model,
                    'car_model_title' => $item->car_model_title
                );
            }
        }

        $this->data['problem_info'] = MaintenanceModel::maintenanceProblemInfo(); 
        $this->data['car_brand'] = GlobalHelper::brandHelper($this->id_branch);
        $this->data['car_model'] = $arr_car_model;

        return view('customer-service.customerService')->with('data', $this->data);
    }

    public function submitCarProblem($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $service_data = 0;

        if(isset($request['g-recaptcha-response'])&&$request['g-recaptcha-response'])
        {
            $recaptcha = $request['g-recaptcha-response'];      
            $result_captcha = $this->check_captcha($recaptcha);

            if($result_captcha==true)
            {
                $data_service = array(
                    'id_problem_info' => $request['problem_info'],
                    'id_brand' => $request['car_brand'],
                    'id_car_model' => $request['car_model'],
                    'customer_name' => $request['customer_name'],
                    'customer_phone' => $request['customer_phone'],
                    'customer_car_license' => $request['car_license'],
                    'car_problem_date' => date('Y-m-d H:i:s'),
                    'problem_description' => json_encode($request['contact_remark']),
                    'problem_status' => 4,
                    'add_datetime' => date('Y-m-d H:i:s'),
                    'update_datetime' => date('Y-m-d H:i:s')
                );

                $id_car_problem = GlobalModel::insertData('app_maintenance_car_problem', $data_service);

                if($files=$request->file('upload_image'))
                {
                    foreach($files as $i => $file)
                    {
                        $name=$file->getClientOriginalName();
                        $arr_name = explode('.', $name);
                        $new_file_name = str_replace(' ','-','img-'.strtotime(date('YmdHis'))).'-'.$i.'.'.end($arr_name);
                        $file->move('public/assets/files/problem/'.$request['car_license'].'/'.date('Y-m-d'), $new_file_name);
                        $images[]= $new_file_name;

                        $data_service_file = array(
                            'id_car_problem' => $id_car_problem,
                            'file_path' => 'assets/files/problem/'.$request['car_license'].'/'.$request['id_customer'].'/'.$new_file_name,
                            'file_status' => 1,
                            'add_datetime' => date('Y-m-d H:i:s'),
                            'update_datetime' => date('Y-m-d H:i:s')
                        );

                        $id_customer_service_file = GlobalModel::insertData('app_maintenance_problem_files', $data_service_file);
                    }
                }

                $carBrandInfo = CarModel::carBrandInfo('', $request['car_brand']);
                $carModelInfo = CarModel::carModelInfo('', $request['car_model']);

                $arr_request = array(
                    'id_car_problem' => 2,
                    'customer_name' => $request['customer_name'],
                    'customer_phone' => $request['customer_phone'],
                    'car' => $carBrandInfo->car_title.' '.$carModelInfo->car_model_title.' '.$request['car_license'],
                    'contact_remark' => $request['contact_remark'],
                    'add_datetime' => date('Y-m-d H:i:s')
                );

                $res_line = $this->api_line->customer_service($arr_request);

                $service_data = 1;
            }
        }

        $this->data['service_data'] = $service_data;

        return view('customer-service.thankyou')->with('data', $this->data);
        
    }

    private function check_captcha($recaptcha)
    {    
        $captchaCustomerService = config('recaptcha.customer_service.secret_key');
        $url="https://www.google.com/recaptcha/api/siteverify?secret=".$captchaCustomerService."&response=".$recaptcha."&remoteip=".request()->ip();
        
        $ch = curl_init(); 
        curl_setopt($ch, CURLOPT_URL, $url); 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
        $output = curl_exec($ch); 
        curl_close($ch);      
            
        $status= json_decode($output, true);
        
        if ($status['success'])
            return true;          
        else
            return false;
    }

    public function checkBookingCode($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $booking = BookingModel::bookingData($id_branch='', $start_date='', $end_date='', $id_car_model='', $partner='', $id_car='', $booking_status='', $id_admin='', $id_customer='', $request['booking_code']);
        

        return response()->json(['booking' => $booking]);
    }
}