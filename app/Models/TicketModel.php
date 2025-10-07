<?php
namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class TicketModel extends Model
{
    public static function ticket($id_car_ticket, $search='')
    {
        $query = DB::table('app_car_ticket');

        if($id_car_ticket)
            return $query->where('id_car_ticket', $id_car_ticket)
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

            return $query->orderBy('id_car_ticket', 'desc')
                ->get();
        }
    }

    public static function police_station($id_police_station='', $search='')
    {
        $query = DB::table('view_police_station');

        if($id_police_station)
            return $query->where('id_police_station', $id_police_station)
                ->first();
        else
        {
            if($search)
                $query->where('police_station_name', 'like', $search.'%');

            return $query->get();
        }
    }

    public static function get_booking($id_car, $ticket_date)
    {
        $query = DB::table('view_booking_data')
            ->where('id_car', $id_car)
            ->where('booking_status', 2);

        return $query->get();
    }
}
