<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use App\Helpers\GlobalHelper;
use App\Models\GenerateModel;
use App;
use Config;

class GenerateController extends Controller
{
    public function contentInfo($lang)
    {   
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
            
        $url = collect(request()->segments())->last();
        $arr_generate_link = explode('=', $url);

        if(isset($arr_generate_link[2])&&$arr_generate_link[2])
        {
            $this->data['generate_link'] = GenerateModel::generateLink($arr_generate_link[2], $link_status=1);
            $this->data['generate_link_file'] = collect(GenerateModel::generateLinkFile($arr_generate_link[2]))->all();

            return view('content.generate.contentInfo')->with('data', $this->data);
        }
        else
            return redirect('/');
    }
}