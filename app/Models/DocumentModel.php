<?php
namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class DocumentModel extends Model
{
    public static function poaForm($id_poa_form='')
    {
        $query = DB::table('view_poa_form');

        if ($id_poa_form)
            return $query->where('id_poa_form', $id_poa_form)
                ->first();
        else
            return $query->get();
    }
}
