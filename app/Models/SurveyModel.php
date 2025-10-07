<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class SurveyModel extends Model
{
    public static function surveyAnswer($uuid_booking)
    {
        $query = DB::table('app_survey_answer');

        if($uuid_booking)
            $query->where('uuid_booking', $uuid_booking);
        
        return $query->first();
    }
}
