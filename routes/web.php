<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use App\Helpers\GlobalHelper;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//Route::get('/', function () {return view('welcome');});
Route::redirect('/', 'https://luvdrive.com/th');
Route::redirect('/customer/happy_birthday', 'https://luvdrive.com/happy_birthday/th');
Route::redirect('/luvdrive-admin', 'https://luvdrive.com/luvdrive-admin/th');
Route::redirect('/manage', 'https://luvdrive.com/luvdrive-admin/th');
Route::redirect('addFriend/{lang}', 'https://lin.ee/IScREC0');


Route::any('/{lang}', 'HomeController@home');
Route::any('car-location/{lang}', 'HomeController@carLocation');
Route::any('car-location-type/{lang}', 'HomeController@carLocationType');
Route::any('car-by-brand/{lang}', 'HomeController@carByBrand');

//search
Route::any('find-car/{lang}', 'SearchController@findCar');
Route::any('popup-search/{lang}', 'SearchController@popupSearch');

//car with driver
Route::any('car-with-driver/{lang}', 'CarWithDriverController@showCar');
Route::any('car-with-driver/booking/{lang}/{path}', 'CarWithDriverController@bookingCar')->where('path', '.+');

//long-term
Route::any('long-term/{lang}', 'SearchController@longTermCar');

//customer service
Route::any('customer-service/{lang}', 'ServiceController@reportCarProblem');
Route::any('check-booking-code/{lang}', 'ServiceController@checkBookingCode');
Route::any('send-car-problem/{lang}', 'ServiceController@submitCarProblem');

//booking
Route::any('booking/{lang}/{path}', 'BookingController@bookingCar')->where('path', '.+');
Route::any('show-code/{lang}', 'BookingController@showPromotion');
Route::any('check-promotion/{lang}', 'BookingController@checkPromotion');
Route::any('thankyou/{lang}/{path}', 'BookingController@thankYou')->where('path', '.+');
Route::any('booking-status/{lang}', 'BookingController@genHtmlBooking');
Route::any('show-privacy-policy/{lang}', 'BookingController@showModalPrivacyPolicy');

//customer
Route::any('sign-in/{lang}', 'CustomerController@login');
Route::any('show-sign-in/{lang}', 'CustomerController@popupLogin');
Route::any('register/{lang}', 'CustomerController@register');
Route::any('check-customer/{lang}', 'CustomerController@checkCustomer');
Route::any('complete-register/{lang}', 'CustomerController@submitRegister');

Route::any('forgot-password/{lang}', 'CustomerController@forgotPassword');
Route::any('send-password/{lang}', 'CustomerController@sendPassword');

Route::any('profile/{lang}', 'CustomerController@customerProfile');
Route::any('edit-profile/{lang}', 'CustomerController@editProfile');
Route::any('update-profile/{lang}', 'CustomerController@updateProfile');

Route::any('change-password/{lang}', 'CustomerController@customerProfile');
Route::any('update-password/{lang}', 'CustomerController@updatePassword');

Route::any('edit-tax-invoice/{lang}', 'CustomerController@customerProfile');
Route::any('update-tax-invoince/{lang}', 'CustomerController@updateTaxInvoince');

Route::any('upload-file/{lang}', 'CustomerController@customerProfile');
Route::any('update-upload-file/{lang}', 'CustomerController@uploadFile');
Route::any('delete-image/{lang}', 'CustomerController@deleteImage');

Route::any('history-carrent/{lang}', 'CustomerController@customerProfile');
Route::any('get-car/{lang}', 'CustomerController@historyCar');

//reward
Route::any('reward/{lang}', 'CustomerController@customerProfile');
Route::any('exchange-reward/{lang}', 'CustomerController@exchangeReward');
Route::any('get-reward/{lang}', 'CustomerController@historyReward');
Route::any('exchange-gifts/{lang}', 'CustomerController@exchangeGifts');
Route::any('customer/exchange-gifts-premium/{lang}', 'CustomerController@exchangeGiftsPremium');
Route::any('customer/thankyou-exchange/{lang}', 'CustomerController@thankyouExchange');

Route::any('my-coupon/{lang}', 'CustomerController@customerProfile');

Route::any('view-score/{lang}', 'CustomerController@customerProfile');
Route::any('get-point/{lang}', 'CustomerController@historyScore');

//happy birthday gift
Route::any('happy-birthday-gift/{lang}', 'CustomerController@happyBirthdayGift');

Route::any('sign-out/{lang}', 'LogoutController@logout');

//promotion
Route::any('promotion/{lang}', 'PromotionController@allPromotion');
Route::any('promotion/info/{lang}/{path}', 'PromotionController@infoPromotion')->where('path', '.+');
Route::any('promotion/random/{lang}/{path}', 'PromotionController@infoReward')->where('path', '.+');
Route::any('promotion/waiting/{lang}', 'PromotionController@randomWaiting');
Route::any('promotion/code-success/{lang}', 'PromotionController@randomSuccess');
Route::any('popup-promotion/{lang}', 'PromotionController@popupPromotion');
Route::any('promotion/modal-show-code/{lang}', 'PromotionController@modalSuccessCode');

Route::any('promotion/balloon-pop-game/{lang}', 'PromotionController@balloonGame');
Route::any('promotion/show-score/{lang}', 'PromotionController@showScore');
Route::any('promotion/leader-board/{lang}', 'PromotionController@showLeaderBoard');
Route::any('promotion/detail-game/{lang}', 'PromotionController@detailGame');
Route::any('promotion/modal-exchange-reward/{lang}', 'PromotionController@modalExchangeReward');
Route::any('promotion/exchange-reward/{lang}', 'PromotionController@exchangeReward');
Route::any('promotion/check-play-game/{lang}', 'PromotionController@checkPlayGame');

//e-voucher, e-coupon
Route::any('coupon/{lang}', 'CouponController@allCoupon');
Route::any('add-cart/{lang}', 'CouponController@addCart');
Route::any('update-cart/{lang}', 'CouponController@updateCart');
Route::any('order/{lang}', 'CouponController@orderList');
Route::any('check-out/{lang}', 'CouponController@checkOutOrder');
Route::any('order-thankyou/{lang}', 'CouponController@completeOrder');

//sell car
Route::any('buy-car/{lang}', 'SellcarController@allCoupon');

//content
Route::any('about-us/{lang}', 'ContentController@aboutUs');
Route::any('car-rental-document/{lang}', 'ContentController@carRentalDoc');
Route::any('social-contact/{lang}', 'ContentController@socialContact');
Route::any('social-link/{lang}', 'ContentController@socialLink');

Route::any('happy_birthday/{lang}', 'ContentController@happyBirthday');

Route::any('luvdrive-guide/{lang}', 'ContentController@allContent');
Route::any('luvdrive-guide/content/{lang}/{path}', 'ContentController@infoContent');

Route::any('contact-us/{lang}', 'ContentController@contactUs');
Route::any('send-message/{lang}', 'ContentController@sendMessage');

Route::any('privacy-policy/{lang}', 'ContentController@privacyPolicy');
Route::any('condition-rent-car/{lang}', 'ContentController@conditionRentCar');

Route::any('join-us/{lang}', 'ContentController@joinUs');
Route::any('careers-detail/{lang}', 'ContentController@careersDetail');

//popup
Route::any('notify-message/{lang}', 'HomeController@notifyMessage');

//partner
Route::any('partner-register/{lang}', 'PartnerController@register');
Route::any('thankyou-partner-register/{lang}', 'PartnerController@thankyouRegister');

//location
Route::any('location/phuket/international/pick-up-car/{lang}', 'ContentController@locationInternationalPickUpCarPhuket');
Route::any('location/phuket/international/drop-off-car/{lang}', 'ContentController@locationInternationalDropOffCarPhuket');
Route::any('location/phuket/dometic/pick-up-car/{lang}', 'ContentController@locationDometicPickupCarPhuket');
Route::any('location/phuket/dometic/drop-off-car/{lang}', 'ContentController@locationDometicDropOffCarPhuket');
Route::any('location/don-mueang-airport/t1-international-terminal/pick-up-car/{lang}', 'ContentController@t1InternationalTerminalPickUpCarDonMueangAirport');
Route::any('location/don-mueang-airport/t1-international-terminal/drop-off-car/{lang}', 'ContentController@t1InternationalTerminalDropOffCarDonMueangAirport');
Route::any('location/don-mueang-airport/t2-domestic-terminal/pick-up-car/{lang}', 'ContentController@t2DomesticTerminalPickUpCarDonMueangAirport');
Route::any('location/don-mueang-airport/t2-domestic-terminal/drop-off-car/{lang}', 'ContentController@t2DomesticTerminalDropOffCarDonMueangAirport');
Route::any('location/suvarnabhumi-international-airport/pick-up-car/{lang}', 'ContentController@suvarnabhumiInternationalAirportPickUpCar');
Route::any('location/suvarnabhumi-international-airport/drop-off-car/{lang}', 'ContentController@suvarnabhumiInternationalAirportDropOffCar');

//generate link
Route::any('content/{lang}/{path}', 'GenerateController@contentInfo')->where('path', '.+');

//survery
Route::any('survey/{lang}', 'SurveyController@surveyInfo');
Route::any('survey/submit/{lang}', 'SurveyController@submitSurvey');

//test
Route::any('test/{lang}', 'TestController@test');
Route::any('gps/{lang}', 'TestController@gps');
Route::any('test-promotion/{lang}', 'TestController@promotion');
Route::any('test-send-message/{lang}', 'TestController@sendMessage');

//api
Route::any('luvdrive-api/car-info/{lang}', 'Api\CarController@view_all_car_license');
Route::any('luvdrive-api/tranfer-money/{lang}', 'Api\ScheduledController@tranferMoney');
Route::any('luvdrive-api/time-work-day/{lang}', 'Api\ScheduledController@timeWorkSetDay');
Route::any('luvdrive-api/cancel-booking/{lang}', 'Api\ScheduledController@cancelBooking');
Route::any('luvdrive-api/province/{lang}', 'Api\ProvinceController@province');
Route::any('luvdrive-api/amphur/{lang}', 'Api\ProvinceController@amphur');
Route::any('luvdrive-api/district/{lang}', 'Api\ProvinceController@district');
Route::any('luvdrive-api/car-brand/{lang}', 'Api\CarController@brandInfo');
Route::any('luvdrive-api/car-model/{lang}', 'Api\CarController@carModelInfo');
Route::any('luvdrive-api/car-license/{lang}', 'Api\CarController@carLicenseInfo');


Route::any('lsa-api/get-token', 'Api\LSAController@genToken');
Route::any('lsa-api/check-car', 'Api\LSAController@checkCarAvailable');

// ใน routes/web.php
Route::get('/clear-cache/{secret}', function($secret) {
	$mySecret = 'LuvDriveSecretKey1234'; 

    if ($secret !== $mySecret) {
        // ถ้าใส่รหัสไม่ถูก ก็จะขึ้นหน้า 404 Not Found
        abort(404);
    }

    // ถ้าใส่รหัสถูก ก็จะทำการเคลียร์แคช
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    
    return "<h1>All Cache has been cleared successfully!</h1>";
    
});
