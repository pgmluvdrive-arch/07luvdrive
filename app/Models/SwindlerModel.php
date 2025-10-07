<?php
namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class SwindlerModel extends Model
{
    public static function swindlerInfo($id_swindler_info, $search='')
    {
        $query = DB::table('app_swindler_info');

        if($id_swindler_info)
            return $query->where("id_swindler_info", $id_swindler_info)
                ->first();
        else
        {
            if($search)
            {
                $arr_search = explode(' ', $search);

                if((isset($arr_search[0])&&$arr_search[0])&&(isset($arr_search[1])&&$arr_search[1]))
                    $query->where('name', 'like', '%'.$arr_search[0].'%')
                        ->Where('lastname', $arr_search[1]);
                else
                    $query->where(function($q) use ($search){
                        $q->where('id_card', 'like', '%'.$search)
                        ->orWhere('name', 'like', '%'.$search.'%')
                        ->orWhere('phone_number', 'like', '%'.$search);
                    });
            }

            return $query->get();
        }
    }

    public static function swindlerMistake($id_swindler_info='', $id_swindler_mistake='')
    {
        $query = DB::table('app_swindler_mistake');

        if($id_swindler_info)
            $query->where('id_swindler_info', $id_swindler_info);

        if($id_swindler_mistake)
            return $query->where('id_swindler_mistake', $id_swindler_mistake)
                ->first();
        else
            return $query->get();
    }
}
