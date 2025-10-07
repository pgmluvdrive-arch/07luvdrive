<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class BannerModel extends Model
{
    public static function banner($id_banner='', $max_data='', $id_promotion='')
    {
        $query = DB::table('app_banner');

        if($id_promotion)
            return $query->where('id_promotion', $id_promotion)
                ->first();
        else
        if($max_data)
            return $query->max('banner_order');
        else
        if($id_banner)
            return $query->where('id_banner', $id_banner)
                ->first();
        else
            return $query->orderBy('banner_enddatetime', 'desc')
                ->orderBy('banner_order', 'desc')
                ->orderBy('banner_startdatetime', 'desc')
                ->orderBy('id_banner', 'desc')
                ->get();
    }
}

