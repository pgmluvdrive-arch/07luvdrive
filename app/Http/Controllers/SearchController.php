<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;
use Carbon\Carbon;
use App\Http\Controllers\Api\CarController;
use App\Http\Controllers\Api\PriceController;
use App\Helpers\GlobalHelper;
use App\Models\CarModel;
use App;
use Config;
use Session;

class SearchController extends Controller
{
    public function __construct()
    {   
        $this->client = new Client();
        $this->id_branch = 1;
        $this->api_car = new CarController;
        $this->api_price = new PriceController;
    }

    public function findCar($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
        
        if(isset(session('search_data')['id_pickup_location']))
        {
            if(isset($request['id_pickup_location'])&&$request['id_pickup_location'])
                session(['search_data' => $request->all()]);
        }
        else
            session(['search_data' => $request->all()]);

        $id_pickup_location = (isset($request['id_pickup_location'])&&$request['id_pickup_location'])?$request['id_pickup_location']:session('search_data')['id_pickup_location'];
        $id_return_location = (isset($request['id_return_location'])&&$request['id_return_location'])?$request['id_return_location']:session('search_data')['id_return_location'];
        $pickup_date = (isset($request['pickup_date'])&&$request['pickup_date'])?$request['pickup_date']:session('search_data')['pickup_date'];
        $return_date = (isset($request['return_date'])&&$request['return_date'])?$request['return_date']:session('search_data')['return_date'];

        $pickup_time = (isset($request['pickup_time'])&&$request['pickup_time'])?$request['pickup_time']:session('search_data')['pickup_time'];

        if( (strtotime(date('H:i A', strtotime($pickup_time))) > strtotime(date('H:i A', strtotime('00:00')))) && (strtotime(date('H:i A', strtotime($pickup_time))) < strtotime(date('H:i A', strtotime('05:30')))) )
            $pickup_time = '08:00';

        if((date('i', strtotime($pickup_time)) > 0)&&(date('i', strtotime($pickup_time)) < 30))
            $pickup_time = date('H:30', strtotime($pickup_time));
        else
        if((date('i', strtotime($pickup_time)) > 30)&&(date('i', strtotime($pickup_time)) < 60))  
            $pickup_time = date('H:00', strtotime($pickup_time.'+1 hour'));

        $return_time = (isset($request['return_time'])&&$request['return_time'])?$request['return_time']:session('search_data')['return_time'];

        if( (strtotime(date('H:i A', strtotime($return_time))) > strtotime(date('H:i A', strtotime('00:00')))) && (strtotime(date('H:i A', strtotime($return_time))) < strtotime(date('H:i A', strtotime('05:30')))) )
            $return_time = '08:00';

        if((date('i', strtotime($return_time)) > 0)&&(date('i', strtotime($return_time)) < 30))
            $return_time = date('H:30', strtotime($return_time));
        else
        if((date('i', strtotime($return_time)) > 30)&&(date('i', strtotime($return_time)) < 60))
            $return_time = date('H:00', strtotime($return_time.'+1 hour'));

        $get_pickup_car_branch = GlobalHelper::locationHelper($id_pickup_location);
        $get_return_car_branch = GlobalHelper::locationHelper($id_return_location);
        $id_branch = (isset($get_pickup_car_branch->id_branch))?$get_pickup_car_branch->id_branch:1;

        //dd($request->all());
        $arr_request = array(
            'id_branch' => $id_branch,
            'pickup_date' => $pickup_date,
            'return_date' => $return_date,
            'pickup_time' => $pickup_time,
            'return_time' => $return_time,
            'pickup_location' => $id_pickup_location,
            'return_location' => ($get_pickup_car_branch->id_branch==$get_return_car_branch->id_branch)?$id_return_location:$id_pickup_location
        );

        $res_car_info = $this->api_car->car_info($arr_request);
        $car_info = response()->json($res_car_info);
        $arr_car_info = json_decode($car_info->getContent());
        $car_info =  $arr_car_info->original;

        if($get_pickup_car_branch->id_branch==$get_return_car_branch->id_branch)
            $return_location_title = ($lang=='th')?$get_return_car_branch->car_location_title:$get_return_car_branch->car_location_title_en;
        else
            $return_location_title = ($lang=='th')?$get_pickup_car_branch->car_location_title:$get_pickup_car_branch->car_location_title_en;

        $arr_search = array(
            'id_branch' => $get_pickup_car_branch->id_branch,
            'pickup_date' => $pickup_date,
            'return_date' => $return_date,
            'pickup_time' => $pickup_time,
            'return_time' => $return_time,
            'pickup_location' => $id_pickup_location,
            'return_location' => ($get_pickup_car_branch->id_branch==$get_return_car_branch->id_branch)?$id_return_location:$id_pickup_location,
            'pickup_location_title' => ($lang=='th')?$get_pickup_car_branch->car_location_title:$get_pickup_car_branch->car_location_title_en,
            'return_location_title' => $return_location_title,
        );
        
        /*echo'<pre>';
        print_r($car_info);
        exit;*/
        $this->data['location'] = GlobalHelper::locationHelper();
        $this->data['search_data'] = isset($arr_search)?$arr_search:'';
        $this->data['car_price'] = isset($car_info)?$car_info:'';

        return view('search.index')->with('data', $this->data);
    }

    public function longTermCar($lang, Request $request)
    {   
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $begin = strtotime("today 06:00");
        $end = (isset($search['id_branch'])&&($search['id_branch']==2))?strtotime("today 22:30"):strtotime("today 24:00");
        $timestamp = time() + (60*60*2);

        if( ($timestamp>=$begin)&&($timestamp<=$end) )
            $time_twohours = (date('i')>='30')?date('H:30',$timestamp):date('H:00',$timestamp);
        else
            $time_twohours = date('H:00',strtotime('08:00'));

        $pickup_location = (isset($request['pickup_location'])&&$request['pickup_location'])?$request['pickup_location']:1;
        $return_location = (isset($request['return_location'])&&$request['return_location'])?$request['return_location']:1;
        $pickup_date = (isset($request['pickup_date'])&&$request['pickup_date'])?$request['pickup_date']:date('Y-m-d');
        $return_date = (isset($request['return_date'])&&$request['return_date'])?$request['return_date']:date('Y-m-d',strtotime('+7 days'));
        $pickup_time = (isset($request['pickup_time'])&&$request['pickup_time'])?$request['pickup_time']:$time_twohours;
        $return_time = (isset($request['return_time'])&&$request['return_time'])?$request['return_time']:$time_twohours;

        $get_pickup_location = GlobalHelper::locationHelper($pickup_location);
        $get_return_location = GlobalHelper::locationHelper($return_location);
        $id_branch = (isset($get_pickup_location->id_branch))?$get_pickup_location->id_branch:1;

        $arr_request = array(
            'id_branch' => $id_branch,
            'pickup_date' => $pickup_date,
            'return_date' => $return_date,
            'pickup_time' => $pickup_time,
            'return_time' => $return_time,
            'pickup_location' => $pickup_location,
            'return_location' => $return_location,
            'pages' => 'long-term'
        );

        $res_car_info = $this->api_car->car_info($arr_request);
        $car_info = response()->json($res_car_info);
        $arr_car_info = json_decode($car_info->getContent());
        $car_info =  $arr_car_info->original;
        //dd($car_info);
        $arr_search = array(
            'id_branch' => $id_branch,
            'pickup_date' => $pickup_date,
            'pickup_time' => $pickup_time,
            'return_date' => $return_date,
            'return_time' => $return_time,
            'pickup_location' => $pickup_location,
            'return_location' => ($get_pickup_location->id_branch==$get_return_location->id_branch)?$return_location:$pickup_location,
            'pickup_location_title' => $get_pickup_location->car_location_title,
            'return_location_title' => ($get_pickup_location->id_branch==$get_return_location->id_branch)?$get_return_location->car_location_title:$get_pickup_location->car_location_title,
        );
        
        $this->data['location'] = GlobalHelper::locationHelper();
        $this->data['search_data'] = isset($arr_search)?$arr_search:'';
        $this->data['car_price'] = isset($car_info)?$car_info:'';

        return view('long-rental.index')->with('data', $this->data);
    }

    public function popupSearch(Request $request)
    {   
        $arr_search = array(
            'id_branch' => $request['id_branch'],
            'pickup_date' => $request['pickup_date'],
            'pickup_time' => $request['pickup_time'],
            'return_date' => $request['return_date'],
            'return_time' => $request['return_time'],
            'pickup_location' => $request['pickup_location'],
            'return_location' => $request['return_location'],
            'pickup_location_title' => $request['pickup_location_title'],
            'return_location_title' => $request['return_location_title'],
        );

        $this->data['location'] = GlobalHelper::locationHelper();
        $this->data['search_data'] = $arr_search;
        return view('layouts.boxPopupSearch')->with('data', $this->data);  
    }
}