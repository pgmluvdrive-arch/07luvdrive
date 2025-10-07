<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use GuzzleHttp\Client;
use App;
use Config;

class ContentController extends Controller
{
    public function __construct()
    {   
        $this->data['js'] = array('contact-us.js');
    }

    public function aboutUs($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('content.about')->with('data', $this->data);
    }

    public function carRentalDoc($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('content.carRentalDoc')->with('data', $this->data);
    }

    public function privacyPolicy($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('content.privacyPolicy')->with('data', $this->data);
    }
    public function conditionRentCar($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('content.conditionRentCar')->with('data', $this->data);
    }

    public function happyBirthday($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('content.happyBirthday')->with('data', $this->data);
    }

    public function locationInternationalPickUpCarPhuket($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('content.location.phuket.international.pickUpCar')->with('data', $this->data);
    }

    public function locationInternationalDropOffCarPhuket($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('content.location.phuket.international.dropOffCar')->with('data', $this->data);
    }

    public function locationDometicPickupCarPhuket($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('content.location.phuket.dometic.pickUpCar')->with('data', $this->data);
    }

    public function locationDometicDropOffCarPhuket($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('content.location.phuket.dometic.dropOffCar')->with('data', $this->data);
    }

    public function t1InternationalTerminalPickUpCarDonMueangAirport($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('content.location.donMueangAirport.t1InternationalTerminal.pickUpCar')->with('data', $this->data);
    }

    public function t1InternationalTerminalDropOffCarDonMueangAirport($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('content.location.donMueangAirport.t1InternationalTerminal.dropOffCar')->with('data', $this->data);
    }

    public function t2DomesticTerminalPickUpCarDonMueangAirport($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('content.location.donMueangAirport.t2DomesticTerminal.pickUpCar')->with('data', $this->data);
    }

    public function t2DomesticTerminalDropOffCarDonMueangAirport($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('content.location.donMueangAirport.t2DomesticTerminal.dropOffCar')->with('data', $this->data);
    }

    public function suvarnabhumiInternationalAirportPickUpCar($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('content.location.suvarnabhumiInternationalAirport.pickUpCar')->with('data', $this->data);
    }

    public function suvarnabhumiInternationalAirportDropOffCar($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('content.location.suvarnabhumiInternationalAirport.dropOffCar')->with('data', $this->data);
    }

    public function socialContact($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('content.socialContact');
    }

    public function socialLink($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('content.socialLink');
    }
    
    public function allContent($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $content = $this->get_content();
        if(isset($content)&&$content)
        {
            $this->data['content'] = $content;

            return view('content.allContent')->with('data', $this->data);
        }
        else
            return redirect('/');
    }

    public function infoContent($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
        
        $url = collect(request()->segments())->last();        
        $this->data['js'] = array('content.js');
        if(isset($url)&&$url)
        {
            $content = $this->get_content($url);
            if(isset($content)&&$content)
            {
                $this->data['content'] = $content;

                return view('content.infoContent')->with('data', $this->data);
            }
        }
        else
            return redirect('/');
    }

    public function contactUs($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
        
        return view('content.contactUs')->with('data', $this->data);
    }

    public function joinUs($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
        
        $this->data['js'] = array('join-us.js');

        return view('content.joinUs')->with('data', $this->data);
    }

    public function careersDetail($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
    
        $this->data['careers_detail'] = $request['careers_detail'];
        $this->data['careers_detail_mobile'] = $request['careers_detail_mobile'];

        return view('content.modalJoinUs')->with('data', $this->data);
    }
    

    public function sendMessage(Request $request)
    {
        if($request['g_recaptcha'])
        {
            $recaptcha = $request['g_recaptcha'];      
            $result_captcha = $this->check_captcha($recaptcha);

            if($result_captcha==true)
            {
                $data = array(
                    'name' => $request['contact_name'],
                    'lastname' => $request['contact_lastname'],
                    'email' => $request['contact_email']?$request['contact_email']:'-',
                    'phone' => $request['contact_phone'],
                    'message' => $request['contact_remark']
                );

                $contact_subject = 'สอบถามข้อมูลเพิ่มเติม : จาก '.$request['contact_name'].' '.$request['contact_lastname'];
                
                Mail::send(['html' => 'content.emailHtml'], ['text_html' => $data], function($message) use ($contact_subject)
                {
                    $message->to('mr.luvdrive@gmail.com', 'Email Message')->subject($contact_subject);
                });
                
                return response()->json(['code' => 200, 'message'=> 'ok']);
            }

            return response()->json(['code' => 404, 'message'=> 'not found']);
        }
    }

    private function check_captcha($recaptcha)
    {    
        $captchaContact = config('recaptcha.contact.secret_key');
        $url="https://www.google.com/recaptcha/api/siteverify?secret=".$captchaContact."&response=".$recaptcha."&remoteip=".request()->ip();
        
        $ch = curl_init(); 
        curl_setopt($ch, CURLOPT_URL, $url); 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
        $output = curl_exec($ch); 
        curl_close($ch);      
            
        $status= json_decode($output, true);
        
        if ($status['success'])
            return true;          
        else
            return false;
    }

    private function get_content($content_url='')
    {
        $query = DB::table('app_content')
            ->where('content_published',1);

        if($content_url)
            return $query->where('content_url',$content_url)
                ->first();
        else
            return $query->orderBy('id_content','desc')
                ->get();
    }
}