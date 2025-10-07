<?php
namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class BranchModel extends Model
{
    public static function BranchInfo($id_branch='', $branch_published='')
    {
        $query = DB::table('view_branch');

        if($branch_published)
            $query->where('branch_published', $branch_published);
        
        if($id_branch)
            return $query->where('id_branch', $id_branch)
                ->first();
        else
            return $query->get();
    }

    public static function returnOtherBranch($id_branch='', $id_return_other_branch='', $id_branch_location='')
    {
        $query = DB::table('view_return_other_branch');

        if($id_branch)
            $query->where('id_branch', $id_branch);
        
        if($id_branch_location)
            $query->where('id_branch_location', $id_branch_location);

        if($id_return_other_branch)
            return $query->where('id_return_other_branch', $id_return_other_branch)
                ->first();
        else
            return $query->get();
    }

}