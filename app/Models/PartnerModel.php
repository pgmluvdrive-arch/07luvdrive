<?php
namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PartnerModel extends Model
{
    public static function partnerMember($id_partner_member='', $search_member='')
    {
        $query = DB::table('app_partner_member');

        if ($id_partner_member)
            return $query->where('id_partner_member', $id_partner_member)
                ->first();
        else
        {
            if($search_member)
            {
                $arr_customer = explode(' ', $search_member);

                if(count($arr_customer)>2)
                {
                    $query->where('partner_name', 'like', '%'.$arr_customer[0].'%')
                        ->Where('partner_lastname', $arr_customer[2]);;
                }
                else
                {
                    if((isset($arr_customer[0])&&$arr_customer[0])&&(isset($arr_customer[1])&&$arr_customer[1]))
                        $query->where('partner_name', 'like', '%'.$arr_customer[0].'%')
                            ->Where('partner_lastname', $arr_customer[1]);
                    else
                    {
                        if(isset($arr_customer[0])&&$arr_customer[0])
                            $query->where('partner_name', 'like', '%'.$arr_customer[0].'%')
                                ->orWhere('partner_phone', 'like', '%'.$arr_customer[0].'%')
                                ->orWhere('partner_email', 'like', '%'.$arr_customer[0].'%');
                        
                        if(isset($arr_customer[1])&&$arr_customer[1])
                            $query->orWhere('partner_lastname', '%'.$arr_customer[1].'%');
                    }
                }
            }

            return $query->orderBy('id_partner_member', 'desc')
                ->get();
        }
    }

    public static function partnerCarInfo($id_branch, $id_partner_car_info='')
    {
        $query = DB::table('app_partner_car_info')
            ->where('id_branch', $id_branch);

        if ($id_partner_car_info)
            return $query->where('id_partner_car_info', $id_partner_car_info)
                ->first();
        else
            return $query->get();
    }

    public static function get_booking_continue_car($id_booking, $id_booking_continue='')
    {
        $query = DB::table('app_partner_car_booking_continue')
            ->where('id_booking', $id_booking);

        if($id_booking_continue)
            $query->where('id_booking_continue', $id_booking_continue);

        return $query->orderBy('payment_status', 'asc')
            ->orderBy('id_booking_continue', 'desc')
            ->get();
    }
    
    public static function getLog($id_booking)
    {
        return DB::table('app_log_partner as a')
            ->select('a.log_title', 'a.add_by', 'a.add_datetime', 'b.firstname', 'b.lastname')
            ->join('app_admin as b', 'a.add_by', '=', 'b.id')
            ->where('a.log_title', 'like', 'Partner %'.$id_booking)
            ->orderBy('a.add_datetime', 'desc')
            ->get();
    }
}
