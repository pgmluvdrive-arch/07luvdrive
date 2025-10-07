<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class GenerateModel extends Model
{
    public static function generateLink($id_generate_link='', $link_status='')
    {
        $query = DB::table('app_generate_link');

        if($link_status)
            $query->where('link_status', $link_status);
        
        if($id_generate_link)
            return $query->where('id_generate_link', $id_generate_link)
                ->first();
        else
            return $query->orderBy('id_generate_link', 'desc')
                ->get();
    }

    public static function generateLinkFile($id_generate_link='', $id_generate_file='')
    {
        $query = DB::table('app_generate_link_file');

        if($id_generate_link)
            return $query->where('id_generate_link', $id_generate_link)
                ->get();
        else
        if($id_generate_file)   
            $query->where('id_generate_file', $id_generate_file)
                ->first();
    }
}

