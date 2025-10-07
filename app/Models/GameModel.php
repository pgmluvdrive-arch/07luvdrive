<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class GameModel extends Model
{
    public static function balloon_game_point($id_customer='', $use_point='', $play_date='')
    {
        $query = DB::table('app_balloon_game_point');

        if($id_customer)
            $query->where('id_customer', $id_customer);

        if($use_point)
            $query->where('use_point', $use_point);

        if($play_date)
            $query->where('play_date', '=', $play_date);

        return $query->orderBy('point', 'desc')
            ->get();
    }

    public static function get_reward($id_reward='')
    {
        $query = DB::table('app_reward')
            ->where('reward_startdate', '<=', Carbon::now())
            ->where('reward_enddate', '>=', Carbon::now())
            ->where('reward_category', 3);

        if($id_reward)
            return $query->where('id_reward', $id_reward)
                ->first();
        else
            return $query->get();
    }
}

