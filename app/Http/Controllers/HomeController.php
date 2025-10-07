<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Jenssegers\Agent\Agent;
use GuzzleHttp\Client;
use Carbon\Carbon;
use App\Helpers\GlobalHelper;
use App;
use Config;
use App\Http\Controllers\Api\CarController;


class HomeController extends Controller
{
    public function __construct()
    {   
        $this->id_branch = 1;
        $this->agent =  new Agent();
        $this->data['js'] = array('home.js?ver=1.7.5');
        $this->api_car = new CarController;
    }

    public function home($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
        
        //slide
        $get_slide = $this->get_banner(1);
        
        //promotion
        $get_promotion = $this->get_banner(1);

        $get_brand = GlobalHelper::brandHelper($this->id_branch);
        $get_location = GlobalHelper::locationHelper();

        $car_offer = $this->car_offer();
        $random_car = $this->car_offer_random($car_offer);
        ksort($random_car);

        $this->data['location'] = $get_location;
        $this->data['car_brand'] = $get_brand;
        $this->data['random_car'] = $random_car;
        $this->data['promotion'] = $get_promotion;

        if ($this->agent->isDesktop())
            return view('home.index')->with('data', $this->data);
        else
            return view('home.mobile.index')->with('data', $this->data);
    }

    public function carByBrand($lang, Request $request)
    {   
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $car_offer = $this->car_offer();
        $car = array();
        if(isset($request['id_brand'])&&$request['id_brand'])
        {
            $id_brand = $request['id_brand'];
            if(isset($car_offer)&&$car_offer)
            {
                $res_car_info = $this->api_car->groupPrice($car_offer);
                $car_info = response()->json($res_car_info);
                $arr_car_info = json_decode($car_info->getContent());
                $car_info =  $arr_car_info->original;

                if(isset($car_info->daily_price)&&$car_info->daily_price)
                {
                    foreach($car_info->daily_price as $car_model_price => $item_price)
                    {
                        foreach($item_price as $item_model)
                        {
                            foreach($item_model as $item)
                            {
                                if($item->car_model_info->id_brand==$id_brand)
                                {
                                    $car[$car_model_price] = $item_model;
                                }
                            }
                        }
                    }
                    ksort($car);
                }

                $this->data['car'] = $car;

                return view('home.carByBrand')->with('data', $this->data);
            }

        }
        else
        {
            $random_car = $this->car_offer_random($car_offer);

            $this->data['random_car'] = $random_car;
            
            return view('home.carAllBrand')->with('data', $this->data);
        }
    }

    public function carLocation($lang, Request $request)
    {   
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $get_location = GlobalHelper::locationHelper();
        if(isset($get_location)&&$get_location)
        {
            foreach ($get_location as $item)
            {
                $arr_location_province[$item->id_province]['province_name'] = $item->province_name;
                $arr_location_province[$item->id_province]['province_name_en'] = $item->province_name_en;
                $arr_location_province[$item->id_province]['province_name_cn'] = $item->province_name_cn;
                $arr_location_type[$item->id_province][$item->id_location_type] = array(
                    'id_province' => $item->id_province,
                    'location_type_title' => $item->location_type_title,
                    'location_type_title_en' => $item->location_type_title_en,
                    'location_type_title_cn' => $item->location_type_title_cn,
                    'location_type_icon' => $item->location_type_icon
                );
                $arr_location[$item->id_province][$item->id_location_type]['location'][] = $item;
            }

            ksort($arr_location_province);
            ksort($arr_location_type);
            ksort($arr_location);
        }
        
        $this->data['request'] = $request->all();
        $this->data['location_province'] = $arr_location_province;
        $this->data['location_type'] = $arr_location_type;
        $this->data['location'] = $arr_location;

        return view('layouts.boxLocation')->with('data', $this->data);  
    }

    public function carLocationType($lang, Request $request)
    {   
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $get_location = GlobalHelper::locationHelper();
        if(isset($get_location)&&$get_location)
        {
            foreach ($get_location as $item)
            {
                $arr_location_province[$item->id_province]['province_name'] = $item->province_name;
                $arr_location_type[$item->id_province][$item->id_location_type] = array(
                    'id_province' => $item->id_province,
                    'location_type_title' => $item->location_type_title,
                    'location_type_title_en' => $item->location_type_title_en,
                    'location_type_title_cn' => $item->location_type_title_cn,
                    'location_type_icon' => $item->location_type_icon
                );
                $arr_location[$item->id_province][$item->id_location_type]['location'][] = $item;
            }

            ksort($arr_location_province);
            ksort($arr_location_type);
            ksort($arr_location);
        }

        $this->data['request'] = $request;
        $this->data['location_province'] = $arr_location_province;
        $this->data['location_type'] = $arr_location_type;
        $this->data['location'] = $arr_location;
        
        return view('layouts.boxLocationType')->with('data', $this->data);  
    }

    public function notifyMessage($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
        
        $this->data['request'] = $request;
        
        return view('layouts.boxPopup')->with('data', $this->data);  
    }

    private function car_offer()
    {
        $begin = strtotime("today 06:00");
        $end = strtotime("today 22:30");
        $timestamp = time() + (60*60*2);

        if( ($timestamp>=$begin)&&($timestamp<=$end) )
        {
            $pickup_date = date('Y-m-d');
            $return_date = date('Y-m-d', strtotime('+1 days'));
            $pickup_time = (date('i')>='30')?date('H:00',$timestamp):date('H:30',$timestamp);
            $return_time = (date('i')>='30')?date('H:00',$timestamp):date('H:30',$timestamp);
        }
        else
        {
            $pickup_date = date('Y-m-d', strtotime('+1 days'));
            $return_date = date('Y-m-d', strtotime('+2 days'));
            $pickup_time = date('H:00',strtotime('08:00'));
            $return_time = date('H:00',strtotime('08:00'));
        }

        $arr_request = array(
            'id_branch' => 1,
            'pickup_date' => $pickup_date,
            'return_date' => $return_date,
            'pickup_time' => $pickup_time,
            'return_time' => $return_time,
            'pickup_location' => 1,
            'return_location' => 1,
            'pages' => 'home'
        );

        $res_car_info = $this->api_car->carInfo($arr_request);
        $car_info = response()->json($res_car_info);
        $arr_car_info = json_decode($car_info->getContent());
        $car_info =  $arr_car_info->original;

        return $car_info;
    }

    private function car_offer_random($car_offer)
    {
        $random_car = array();

        $res_car_info = $this->api_car->groupPrice($car_offer);
        $car_info = response()->json($res_car_info);
        $arr_car_info = json_decode($car_info->getContent());
        $car_info =  $arr_car_info->original;

        if(isset($car_info->daily_price)&&$car_info->daily_price)
        {
            foreach($car_info->daily_price as $car_model_price => $item)
            {
                foreach($item as $val_model)
                {
                    foreach($val_model as $id_car_model => $val)
                    {
                        $arr_car[][$id_car_model][$car_model_price] = $val_model->$id_car_model;
                    }
                }
            }
        }

        $random_all_car = $this->shuffle_assoc($arr_car);
        $random_car = array();

        foreach($random_all_car as $item)
        {   
            foreach($item as $car_model_price => $val)
            {
                if(count($random_car)<6)
                    $random_car[$car_model_price] = $val;
                else
                    break;
            }
        }

        return $random_car;
    }

    private function shuffle_assoc($car) 
    { 
        if (!is_array($car)) return $car; 

        $keys = array_keys($car); 
        shuffle($keys); 
        $random = array(); 
        foreach ($keys as $key)
            $random[$key] = $car[$key]; 

      return $random; 
    }


    private function get_banner($banner_type)
    {
        return DB::table('app_banner')
            ->where('banner_startdatetime', '<=', Carbon::now())
            ->where('banner_enddatetime', '>=', Carbon::now())
            ->where('display_menu',$banner_type)
            ->where('banner_published',1)
            ->orderBy('id_banner','desc')
            ->get();
    }
}