<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App;
use Config;

class LogoutController extends Controller
{
    public function logout($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
        
        Auth::logout();
        Session::flush();

        return redirect('/'.$lang);
    }
}