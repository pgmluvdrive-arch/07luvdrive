<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class LsaModel extends Model
{
    public static function api_user($user='')
    {
        return $query = DB::table('api_user')
            ->where('user', $user)
            ->first();
    }

    public static function api_user_token($id_api_user='', $token='')
    {
        $query = DB::table('api_user_token');

        if($id_api_user)
            $query->where('id_api_user', $id_api_user)
                ->where('api_token_expired', '>=', Carbon::now());
                
        if($token)
            $query->where('api_token', $token);

        return $query->first();
    }
}

