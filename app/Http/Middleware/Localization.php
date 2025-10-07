<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class Localization
{
    /**
    * Handle an incoming request.
    *
    * @param  \Illuminate\Http\Request  $request
    * @param  \Closure  $next
    * @return mixed
    */
    public function handle($request, Closure $next) 
    {
        $availableLangs  = array('th', 'en', 'cn');
        $userLangs = substr($request->server('HTTP_ACCEPT_LANGUAGE'), 0, 2);

        if (\Session::has('locale'))
        {
            \App::setlocale(\Session::get('locale'));
        }
        else if (in_array($userLangs, $availableLangs))
        {
            \App::setLocale($userLangs);
            Session::put('locale', $userLangs);
        }
        else {
            \App::setLocale('th');
            Session::put('locale', 'th');
        }
        return $next($request);
    }
}