<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use GuzzleHttp\Client;
use Carbon\Carbon;
use App\Helpers\GlobalHelper;
use App\Models\GameModel;
use App\Models\GlobalModel;
use App;
use Config;
use App\Http\Controllers\Api\RewardController;

class PromotionController extends Controller
{
    public function __construct()
    {   
        $this->api_reward = new RewardController;
    }

    public function allPromotion($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $get_promotion = $this->get_promotion();

        if(isset($get_promotion)&&$get_promotion)
        {
            foreach ($get_promotion as $item)
                $promotion_image[$item->id_promotion] = $this->get_promotion_image($item->id_promotion);
            
            $this->data['promotion_image'] = (isset($promotion_image)&&$promotion_image)?$promotion_image:'';
        }

        $this->data['promotion'] = (isset($promotion_image)&&$promotion_image)?$get_promotion:'';

        return view('promotion.allPromotion')->with('data', $this->data);
    }

    public function infoPromotion($lang)
    {   
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
        
        $url = collect(request()->segments())->last();
        if(isset($url)&&$url)
        {
            $get_promotion = $this->get_promotion($url);
            $promotion_image = $this->get_promotion_image($get_promotion->id_promotion);
            
            $this->data['promotion'] = $get_promotion;
            $this->data['promotion_image'] = $promotion_image;

            return view('promotion.promotionInfo')->with('data', $this->data);
        }
        else
            return redirect('/');
    }

    public function infoReward($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $url = collect(request()->segments())->last();
        if(isset($url)&&$url)
        {   
            $this->data['css'] = array('spin-game.css');             
            $this->data['js'] = array('promotion.js?ver=1.2.3', 'spin-game.js');

            $id_customer = (isset(session('customer')->id_customer))?session('customer')->id_customer:'';  
            
            if($id_customer)
                $this->data['exchange_reward'] = collect($this->get_exchange_reward($id_customer))->all();

            $this->data['reward'] = $this->get_reward($url);
            
            return view('promotion.rewardInfo')->with('data', $this->data);
        }
        else
            return redirect('/');
    }

    public function balloonGame($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $this->data['css'] = array('balloon.css');
        $this->data['js'] = array('balloon/script.js');
        
        $dont_play = $this->checkPlayGame($lang);
        $data_dont_play = $dont_play->original;
         
        $this->data['dont_play'] = $data_dont_play['dont_play'];

        return view('promotion.balloonGame.balloonGame')->with('data', $this->data);
    }

    public function showScore($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $this->data['total_point'] = (isset($request['total_point'])&&$request['total_point'])?$request['total_point']:0;

        //insert balloon point
        if(isset($request['total_point'])&&($request['total_point']>=0))
        {
            $data_balloon_point = array(
                'id_customer' => session('customer')->id_customer,
                'point' => $request['total_point'],
                'remaining_points' => 0,
                'play_date' => date('Y-m-d'),
                'use_point' => 0,
                'add_datetime' => date('Y-m-d H:i:s'),
                'update_by' => session('customer')->id_customer,
                'update_datetime' => date('Y-m-d H:i:s')
            );

            $id_balloon_point = DB::table('app_balloon_game_point')->insertGetId($data_balloon_point);
        }

        return view('promotion.balloonGame.modalScore')->with('data', $this->data);
    }

    public function showLeaderBoard($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $get_score = $this->get_score();

        $arr_customer_point = array();
        if(isset($get_score)&&$get_score)
        {
            foreach($get_score as $id_customer => $item)
            {
                $arr_customer_point[$item['total_point']] = array(
                    'info' => collect(GlobalModel::get_customer($id_customer))->all(),
                    'point' => $item['total_point']
                );
            }
        }

        if(isset($arr_customer_point)&&$arr_customer_point)
        {
            krsort($arr_customer_point);
            $arr_customer_point = array_slice($arr_customer_point, 0, 5, true);
        }

        $my_score = array();
        if(isset(session('customer')->id_customer)&&session('customer')->id_customer)
        {   
            $my_score = $this->get_score(session('customer')->id_customer);  

            if(isset($arr_customer_point)&&$arr_customer_point)
            {
                foreach($arr_customer_point as $item)
                {
                    if($item['info']['id_customer']==session('customer')->id_customer)
                    {
                        $my_score = array();
                        break;
                    }
                }

                if(isset($my_score)&&$my_score)
                {
                    $arr_customer_point[$my_score[session('customer')->id_customer]['total_point']] = array(
                        'info' => collect(GlobalModel::get_customer(session('customer')->id_customer))->all(),
                        'point' => $my_score[session('customer')->id_customer]['total_point']
                    );
                }
            }      
        }

        $this->data['leaderboard'] = $arr_customer_point;

        return view('promotion.balloonGame.modalLeaderBoard')->with('data', $this->data);
    }

    public function detailGame($lang)
    {      
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);  
        
        return view('promotion.balloonGame.modalDetailGame');
    } 

    public function modalExchangeReward($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);  
            
        $id_customer = (isset(session('customer')->id_customer)&&session('customer')->id_customer)?session('customer')->id_customer:'';
        $get_score_by_use = $this->get_score($id_customer, 1);

        $balloon_game_point = $this->changeScoreToPoint($id_customer);
        $use_point = $this->changeScoreToPoint($id_customer, 1);
        
        $this->data['reward'] = GameModel::get_reward();
        $this->data['point'] = ($id_customer)?$balloon_game_point:0;
        $this->data['point_use'] = ($id_customer)?$use_point:0;

        return view('promotion.balloonGame.modalReward')->with('data', $this->data);
    }

    private function changeScoreToPoint($id_customer, $use_point='')
    {   
        $total_point = 0;
        $arr_point = array();
        $balloon_game_point = GameModel::balloon_game_point($id_customer, $use_point);

        if(isset($balloon_game_point)&&$balloon_game_point)
        {
            foreach($balloon_game_point as $item)
            {
                if($item->point>=130)
                    $arr_point[] = 1000;
                else
                if(($item->point>=100)&&($item->point<=129))
                    $arr_point[] = 400;  
                else
                if(($item->point>=70)&&($item->point<=99))
                    $arr_point[] = 300;   
                else
                if(($item->point>=0)&&($item->point<=69))
                    $arr_point[] = 200;    
            }
        }

        if(isset($arr_point)&&$arr_point)
        {
            foreach($arr_point as $item)
                $total_point = $total_point+$item;
        }

        return $total_point;
    }

    public function exchangeReward($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $id_reward = $request['id_reward']?$request['id_reward']:1;
        $customer_point = $request['customer_point']?$request['customer_point']:0;
        $reward_point = $request['reward_point']?$request['reward_point']:0;
        
        $code_request = array(
            'id_reward' => $id_reward,
            'point' => $reward_point,
            'id_customer' => session('customer')->id_customer,
            'items' => 1
        );
        
        $res_reward = $this->api_reward->exchange_reward_game($code_request);
        $reward_info = response()->json($res_reward);
        $arr_reward = json_decode($reward_info->getContent());
        $exchange_reward =  $arr_reward->original; 

        if(isset($exchange_reward)&&$exchange_reward)
        {
            $exchange_data = array(
                'id_reward' => $id_reward,
                'point_use' => $reward_point,
                'reward_promotion_code' => $exchange_reward->promotion_code,
                'reward_expired' => date('Y-m-d 23:59:59', strtotime('+1 months')),
                'reward_status' => 0,
                'add_by' => session('customer')->id_customer,
                'add_datetime' => date('Y-m-d H:i:s'),
                'update_by' => session('customer')->id_customer,
                'update_datetime' => date('Y-m-d H:i:s'),
            );

            $id_customer_exchange = DB::table('app_customer_exchange')->insertGetId($exchange_data);

            $balloon_game_point = GameModel::balloon_game_point(session('customer')->id_customer);

            if(isset($balloon_game_point)&&$balloon_game_point)
            {
                $total_expire_point = 0;
                foreach($balloon_game_point as $val)
                {
                    if(($total_expire_point<=$reward_point)||($reward_point>0))
                    {
                        if($val->point>=$reward_point)
                        {
                            if($val->remaining_points>0)
                            {
                                $remaining_points = $val->remaining_points-$reward_point;
                                $arr_point[$val->id_balloon_point] = array(
                                    'id_balloon_point' => $val->id_balloon_point,
                                    'remaining_points' => ($remaining_points>0)?$remaining_points:0,
                                    'use_point' => ($remaining_points>0)?0:1
                                );

                                $total_expire_point = $total_expire_point+$val->remaining_points;
                                $reward_point = $reward_point-$val->remaining_points;
                            }
                            else
                            {
                                //remaining_points =0
                                $arr_point[$val->id_balloon_point] = array(
                                    'id_balloon_point' => $val->id_balloon_point,
                                    'remaining_points' => $val->point-$reward_point,
                                    'use_point' => 1
                                );

                                $total_expire_point = $total_expire_point+$val->point;
                                $reward_point = $reward_point-$val->point;
                            }
                        }
                        else
                        {
                            if($val->point>=$reward_point)
                                $remaining_points = $val->point-$reward_point;
                            else
                                $remaining_points = 0;

                            $arr_point[$val->id_balloon_point] = array(
                                'id_balloon_point' => $val->id_balloon_point,
                                'remaining_points' => $remaining_points,
                                'use_point' => 1
                            );

                            $total_expire_point = $total_expire_point+$val->point;
                            $reward_point = $reward_point-$val->point;
                        }
                    }
                }

                if(isset($arr_point)&&$arr_point)
                {
                    foreach($arr_point as $val)
                    {
                        $data_point = array(
                            'use_point' => $val['use_point'],
                            'remaining_points' => $val['remaining_points'],
                            'update_by' => session('customer')->id_customer,
                            'update_datetime' => date('Y-m-d H:i:s')
                        );

                        DB::table('app_balloon_game_point')
                            ->where('id_balloon_point', $val['id_balloon_point'])
                            ->update($data_point);
                    }
                }

                $this->data['exchange_info'] = $exchange_data;

                return view('customer.boxShowCode')->with('data', $this->data);
            }
        }
    }

    public function checkPlayGame($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);  

        $play_date = date('Y-m-d');
        $id_customer = (isset(session('customer')->id_customer)&&session('customer')->id_customer)?session('customer')->id_customer:'';
        $balloon_game_point = collect(GameModel::balloon_game_point($id_customer, '', $play_date))->all();

        if(isset($balloon_game_point)&&$balloon_game_point)
            return response()->json(['dont_play' => 1]);
        else
            return response()->json(['dont_play' => 0]);
    }

    private function get_score($id_customer='', $use_point='')
    {
        $balloon_game_point = GameModel::balloon_game_point($id_customer, $use_point);
        $arr_point = array();
        if(isset($balloon_game_point)&&$balloon_game_point)
        {
            foreach($balloon_game_point as $item)
            { 
                if(isset($arr_point[$item->id_customer]['total_point'])&&$arr_point[$item->id_customer]['total_point'])
                    $arr_point[$item->id_customer]['total_point'] = $arr_point[$item->id_customer]['total_point'] + $item->point;
                else
                    $arr_point[$item->id_customer]['total_point'] = $item->point;
            }
        }  

        return $arr_point;
    }

    public function popupPromotion($lang)
    {      
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);  
        
        return view('promotion.boxPopupPromotion');
    }   

    public function randomWaiting()
    {        
        return view('promotion.boxWaiting');
    }

    public function randomSuccess($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $id_customer = (isset(session('customer')->id_customer))?session('customer')->id_customer:4541;  
        $arr_request = array(
            'id_customer' => $id_customer,
            'holiday' => 1
        );

        $res_reward_code = $this->api_reward->random_reward_code($arr_request);
        $reward_code = response()->json($res_reward_code);
        $arr_reward_code = json_decode($reward_code->getContent());
        $promotion = $arr_reward_code->original;

        return response()->json(['promotion' => $promotion]);
        
        /*if($promotion->is_exchange)
        {
            if($promotion->data_code->reward_amount==300)
                $array_reward_amount = array('10','3','5','10','5');
            else
            if($promotion->data_code->reward_amount==500)
                $array_reward_amount = array('10','3','5','10','3');
            else
            if($promotion->data_code->reward_amount==1000)
                $array_reward_amount = array('10','3','5','3','5');

            shuffle($array_reward_amount);

            $this->data['suffle_reward'] = $array_reward_amount;
        }
        
        $this->data['promotion'] = $promotion;
        
        return view('promotion.boxRandomCode')->with('data', $this->data);*/
    }

    public function modalSuccessCode($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
        
        $promotion = $this->get_reward('', $request['id_reward']);
        $promotion->is_exchange = 1;
        
        $this->data['promotion'] = $promotion;

        return view('promotion.boxRandomCode')->with('data', $this->data);
    }

    private function get_promotion($url='')
    {
        $query = DB::table('app_promotion')
            ->where('promotion_startdate', '<=', Carbon::now())
            ->where('promotion_enddate', '>=', Carbon::now())
            ->where('promotion_published',1);
        if($url)
            return $query->where('promotion_title_en',$url)
                ->first();
        else
            return $query->orderBy('id_promotion','desc')
                ->get();
    }

    private function get_promotion_image($id_promotion='',$image_type='')
    {
        $query = DB::table('app_banner')
            ->select('banner_path', 'display_menu');

        if($id_promotion)
        {
            if($image_type=='reward')
                $query->where('id_reward',$id_promotion);
            else
                $query->where('id_promotion',$id_promotion);
        }

        return $query->get();
    }

    private function get_reward($url='', $id_reward='')
    {
        if($id_reward)
            return DB::table('app_reward')
                ->where('id_reward',$id_reward)
                ->first();
        else
            return DB::table('app_reward')
                ->where('reward_startdate', '<=', Carbon::now())
                ->where('reward_enddate', '>=', Carbon::now())
                ->where('reward_title_en',$url)
                ->first();
    }

    private function get_exchange_reward($id_customer)
    {
        return DB::table('app_customer_exchange as a')
            ->join('app_reward as b', 'a.id_reward', '=', 'b.id_reward')
            ->where('b.reward_startdate', '<=', Carbon::now())
            ->where('b.reward_enddate', '>=', Carbon::now())
            ->where('a.add_by',$id_customer)
            ->where('b.reward_category',3)
            ->first();
    }
}