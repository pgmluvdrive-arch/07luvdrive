<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use App\Helpers\GlobalHelper;
use App\Models\GlobalModel;
use App\Models\SurveyModel;
use App\Models\DriverModel;
use App\Models\BookingModel;
use App\Http\Controllers\Api\RewardController;
use App\Http\Controllers\Api\LineController;
use Carbon\Carbon;
use App;
use Config;

class SurveyController extends Controller
{
    public function __construct()
    {   
        $this->api_reward = new RewardController;
        $this->api_line = new LineController;

        $this->data['css'] = array('survey.css');
        $this->data['js'] = array('survey.js?ver=1.0.2');
    }

    public function surveyInfo($lang, Request $request)
    {   
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
        
        if(isset($request['booking'])&&$request['booking'])
        {
            $uuid_booking = $request['booking'];
            $alreadySubmitted = false;
            $linkStatus = 'valid';
            $surveyAnswer = array();
            //view data
            if(isset($request['view'])&&$request['view'])
            {
                $surveyAnswer = SurveyModel::surveyAnswer($uuid_booking);
            }
            else
            {
                // ขั้นตอนที่ 1: ตรวจสอบความถูกต้องของ uuid_booking จากฐานข้อมูล
                $CarDeliveryCustomerFile = DriverModel::CarDeliveryCustomerFile($id_booking='', $delivery_type=3, $id_files='', $uuid_booking);
                
                if (!$CarDeliveryCustomerFile) 
                {
                    // Redirect to home page with an error message if slip ID is not found
                    // หากไม่พบข้อมูลที่ตรงกันในตาราง 'slip'
                    return redirect('/')->with('error', 'ไม่พบข้อมูลการจองหรือข้อมูลไม่ถูกต้อง');
                }

                // ขั้นตอนที่ 2: ตรวจสอบอายุของลิงก์
                $linkCreationDate = Carbon::parse($CarDeliveryCustomerFile->add_datetime);
                $now = Carbon::now();
                
                // เช็คว่าลิงก์มีอายุเกิน 24 ชั่วโมงหรือไม่
                if ($now->diffInHours($linkCreationDate) > 24) {
                    $linkStatus = 'expired';
                    //return redirect('/')->with('error', 'ลิงก์นี้หมดอายุแล้ว');
                }

                // ขั้นตอนที่ 3: ตรวจสอบว่า uuid_booking นี้มีการทำแบบประเมินไปแล้วหรือไม่
                $surveyExists = SurveyModel::surveyAnswer($uuid_booking);
                if ($surveyExists) {
                    $alreadySubmitted = true;
                    $linkStatus = 'submitted';
                }
            }
                
            $this->data['request'] = $request->all();
            $this->data['alreadySubmitted'] = $alreadySubmitted;
            $this->data['linkStatus'] = $linkStatus;
            $this->data['surveyAnswer'] = $surveyAnswer;
            
            return view('survey.surveyInfo')->with('data', $this->data);
        }
        else
            return redirect('/');
    }

    public function submitSurvey(Request $request)
    {
        // Form validation rules
        $validator = Validator::make($request->all(), [
            'id_booking' => 'required|string|max:255',
            'chat_speed' => 'required|integer|min:1|max:5',
            'chat_politeness' => 'required|integer|min:1|max:5',
            'chat_info_accuracy' => 'required|integer|min:1|max:5',
            'chat_problem_solving' => 'required|integer|min:1|max:5',
            'chat_feedback' => 'nullable|string',
            'pickup_punctuality' => 'required|integer|min:1|max:5',
            'pickup_politeness' => 'required|integer|min:1|max:5',
            'pickup_explanation' => 'required|integer|min:1|max:5',
            'pickup_cleanliness' => 'required|integer|min:1|max:5',
            'pickup_feedback' => 'nullable|string',
            'dropoff_punctuality' => 'required|integer|min:1|max:5',
            'dropoff_politeness' => 'required|integer|min:1|max:5',
            'dropoff_speed' => 'required|integer|min:1|max:5',
            'dropoff_feedback' => 'nullable|string',
            'billing_clarity' => 'nullable|integer|min:1|max:5',
            'billing_fairness' => 'nullable|integer|min:1|max:5',
            'billing_politeness' => 'nullable|integer|min:1|max:5',
            'billing_speed' => 'nullable|integer|min:1|max:5',
            'billing_feedback' => 'nullable|string',
            'general_feedback' => 'nullable|string',
            'recaptcha_token' => 'required|string',
        ]);

        // เช็คซ้ำอีกครั้งว่า id_booking มีอยู่ในตาราง answer_tb หรือไม่ ก่อนที่จะบันทึก
        $existingAnswer = SurveyModel::surveyAnswer($request['id_booking']);
        if ($existingAnswer) {
            return response()->json([
                'message' => 'คุณได้ทำแบบประเมินนี้ไปแล้ว',
                'redirect_url' => url('/')
            ], 409);
        }

        if ($validator->fails()) {
            Log::warning('Survey validation failed', ['errors' => $validator->errors()->all()]);
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Verify reCAPTCHA token on the server side
        $recaptchaSecretKey = config('recaptcha.survey.secret_key');
        if (!$recaptchaSecretKey) {
            Log::error('RECAPTCHA_SECRET_KEY is not set.');
            return response()->json(['message' => 'RECAPTCHA_SECRET_KEY is not configured on the server.'], 500);
        }

        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => $recaptchaSecretKey,
            'response' => $request['recaptcha_token'],
        ]);

        $recaptchaResult = $response->json();
        
        if (!isset($recaptchaResult['success']) || !$recaptchaResult['success']) {
            Log::error('reCAPTCHA verification failed', ['recaptcha_result' => $recaptchaResult]);
            return response()->json(['message' => 'การยืนยัน reCAPTCHA ล้มเหลว'], 400);
        }

        try {
            $uuid_booking = $request['id_booking'];
            $bookingData = BookingModel::bookingData($id_branch='', $start_date='', $end_date='', $id_car_model='', $partner='', $id_car='', $booking_status='', $id_admin='', $id_customer='', $booking_code='', $page='', $uuid_booking);

            if(isset($bookingData)&&$bookingData)
            {
                // บันทึกข้อมูลลงในตาราง
                $data_answer = array(
                    'id_booking' => $bookingData->id_booking,
                    'uuid_booking' => $uuid_booking,
                    'chat_speed' => $request['chat_speed'],
                    'chat_politeness' => $request['chat_politeness'],
                    'chat_info_accuracy' => $request['chat_info_accuracy'],
                    'chat_problem_solving' => $request['chat_problem_solving'],
                    'chat_feedback' => (isset($request['chat_feedback']) && $request['chat_feedback']) ? json_encode($request['chat_feedback']) : null,
                    'pickup_punctuality' => $request['pickup_punctuality'],
                    'pickup_politeness' => $request['pickup_politeness'],
                    'pickup_explanation' => $request['pickup_explanation'],
                    'pickup_cleanliness' => $request['pickup_cleanliness'],
                    'pickup_feedback' => (isset($request['pickup_feedback']) && $request['pickup_feedback']) ? json_encode($request['pickup_feedback']) : null,
                    'dropoff_punctuality' => $request['dropoff_punctuality'],
                    'dropoff_politeness' => $request['dropoff_politeness'],
                    'dropoff_speed' => $request['dropoff_speed'],
                    'dropoff_feedback' => (isset($request['dropoff_feedback']) && $request['dropoff_feedback']) ? json_encode($request['dropoff_feedback']) : null,
                    'general_feedback' => (isset($request['general_feedback']) && $request['general_feedback']) ? json_encode($request['general_feedback']) : null,
                    'add_datetime' => date('Y-m-d H:i:s')
                );

                $id_survey_answer = GlobalModel::insertData('app_survey_answer', $data_answer);   
                $this->keep_log('Add Survey Answer ID : '.$id_survey_answer, json_encode($request->all()), json_encode($data_answer), $bookingData->id_booking, $bookingData->id_car ,$bookingData->id_customer);

                //gen code ส่วนลด
                $arr_request = array(
                    'id_booking' => $bookingData->id_booking,
                    'id_customer' => $bookingData->id_customer,
                    'id_reward' => 59,
                    'code_expire' => date('Y-m-d 23:59:59', strtotime('+1 month'))
                );

                $res_gen_code = $this->api_reward->genCode($arr_request);
                $gen_code_info = response()->json($res_gen_code);
                $arr_gen_code = json_decode($gen_code_info->getContent());
                $gen_code = $arr_gen_code->original;

                //api line notify
                $arr_message = array(
                    'id_booking' => $bookingData->id_booking,
                    'booking_code' => $bookingData->booking_code,
                    'group' => 'booking',
                    'section' => 'survey'
                );

                $this->api_line->sendMessageLine($arr_message);

                return response()->json(['message' => 'แบบประเมินถูกส่งสำเร็จแล้ว']);
            }
            else
                return response()->json(['message' => 'ไม่พบข้อมูลกาจองหรือมีข้อผิดพลาดในการบันทึกข้อมูลแบบประเมิน'], 500);
        } catch (\Exception $e) {
            Log::error('Error saving survey data: ' . $e->getMessage());
            return response()->json(['message' => 'มีข้อผิดพลาดในการบันทึกข้อมูลแบบประเมิน'], 500);
        }
    }

    private function keep_log($log_title, $data_request, $data_response, $id_booking, $id_car, $add_by)
    {
        GlobalHelper::keepSurveyAnswerLogHelper($log_title, $data_request, $data_response, $id_booking, $id_car, $add_by);
    }
}