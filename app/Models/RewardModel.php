<?php
namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class RewardModel extends Model
{
    public static function RewardInfo($reward_category='', $id_reward='')
    {
        $query = DB::table('app_reward')
            ->where('reward_startdate', '<=', Carbon::now());

        if(($reward_category==1)||($reward_category==2))
        {
            $query->where('point_use_type', 1);

            if($reward_category==1)
                $query->where('reward_published', 1);
        }
        else
            $query->where('reward_enddate', '>=', Carbon::now());

        if($reward_category)
            $query->where('reward_category', $reward_category);

        if($id_reward)
        {
            return $query->where('id_reward', $id_reward)
                ->first();
        }
        else
            return $query->get();
    }

    public static function bookingGift($reward_category='')
    {
        $query = DB::table('view_exchange_gift');

        $query->orderBy('id_booking', 'desc');

        return $query->get();
    }

    public static function customerExchangeReward($id_booking='', $id_reward='', $add_by='')
    {
        $query = DB::table('app_customer_exchange');

        if($id_reward)
            $query->where('id_reward', $id_reward);

        if($id_booking)
            $query->where('id_booking', $id_booking);

        if($add_by)
        {
            return $query->where('add_by', $add_by)
                ->get();
        }
        else
            return $query->first();
    }
}

