<?php

use Illuminate\Support\Facades\Route;


Route::any('luvdrive-admin/{lang}', 'Admin\LoginController@login');
Route::any('luvdrive-admin/modal-forgot-password/{lang}', 'Admin\LoginController@modalForgotPassword');
Route::any('luvdrive-admin/submit-admin-data/{lang}', 'Admin\LoginController@sendPassword');
Route::any('luvdrive-admin/submit-login/{lang}', 'Admin\LoginController@submitLogin');
Route::any('luvdrive-admin/logout/{lang}', 'Admin\LoginController@logout');
Route::any('luvdrive-admin/notify-message/{lang}/{id}', 'Admin\LoginController@popupMessage');


//Line
Route::any('luvdrive-admin/line/{lang}', 'Admin\LoginController@lineLogin');
Route::any('luvdrive-admin/line/add-booking/{lang}/{id}', 'Admin\BookingController@lineAddBooking');

//send mail cutomer
Route::any('luvdrive-admin/modal-sendmail-customer/{lang}/{id}', 'Admin\DashboardController@modalMailCustomer');
Route::any('luvdrive-admin/update-sendmail-customer/{lang}/{id}', 'Admin\DashboardController@SendMailCustomer');

//admin dashboard
Route::any('luvdrive-admin/dashboard/{lang}/{id}', 'Admin\DashboardController@dashboard');

//admin log
Route::any('luvdrive-admin/log/{lang}/{id}', 'Admin\LogController@log');

//upload image and link wechat
Route::any('luvdrive-admin/generate-link/{lang}/{id}', 'Admin\GenerateController@dashboard');
Route::any('luvdrive-admin/modal-generate-link/{lang}/{id}', 'Admin\GenerateController@modalGenerateLink');
Route::any('luvdrive-admin/update-generate-link/{lang}/{id}', 'Admin\GenerateController@updateGenerateLink');
Route::any('luvdrive-admin/delete-generate-link/{lang}/{id}', 'Admin\GenerateController@deleteGenerateLink');
Route::any('luvdrive-admin/delete-generate-file/{lang}/{id}', 'Admin\GenerateController@deleteGenerateFile');

//branch
Route::any('luvdrive-admin/branch-manage/{lang}/{id}', 'Admin\BranchController@dashboard');
Route::any('luvdrive-admin/branch-manage/edit-branch/{lang}/{id}', 'Admin\BranchController@editBranch');
Route::any('luvdrive-admin/branch-manage/update-branch/{lang}/{id}', 'Admin\BranchController@updateBranch');
Route::any('luvdrive-admin/branch-manage/edit-return-other-branch/{lang}/{id}', 'Admin\BranchController@editReturnOtherBranch');
Route::any('luvdrive-admin/branch-manage/delete-return-other-branch/{lang}/{id}', 'Admin\BranchController@deleteReturnOtherBranch');


//admin booking-data
Route::any('luvdrive-admin/modal-log/{lang}/{id}', 'Admin\BookingController@modalLog');
Route::any('luvdrive-admin/booking-data/{lang}/{id}', 'Admin\BookingController@allBooking');
Route::any('luvdrive-admin/modal-cancel-booking/{lang}/{id}', 'Admin\BookingController@modalCancelBooking');
Route::any('luvdrive-admin/cancel-booking/{lang}/{id}', 'Admin\BookingController@updateCancelBooking');
Route::any('luvdrive-admin/edit-booking/{lang}/{id}', 'Admin\BookingController@editBooking');
Route::any('luvdrive-admin/update-booking/{lang}/{id}', 'Admin\BookingController@updateBooking');
Route::any('luvdrive-admin/calculate-booking/{lang}/{id}', 'Admin\BookingController@calculatePrice');
Route::any('luvdrive-admin/menu-cancel-booking/{lang}/{id}', 'Admin\BookingController@cancelBookingList');
Route::any('luvdrive-admin/restore-booking/{lang}/{id}', 'Admin\BookingController@restroeBooking');
Route::any('luvdrive-admin/gen-pdf-booking/{lang}/{id}', 'Admin\BookingController@genPDF');
Route::any('luvdrive-admin/modal-calculate-booking/{lang}/{id}', 'Admin\BookingController@modalCalculateBooking');
Route::any('luvdrive-admin/timeline/{lang}/{id}', 'Admin\BookingController@timeline');
Route::any('luvdrive-admin/calendar/{lang}/{id}', 'Admin\BookingController@calendar');
Route::any('luvdrive-admin/modal-add-booking-data/{lang}/{id}', 'Admin\BookingController@modalAddBookingData');
Route::any('luvdrive-admin/modal-timeline-booking-data/{lang}/{id}', 'Admin\BookingController@modalTimelineBookingData');
Route::any('luvdrive-admin/update-booking-timeline/{lang}/{id}', 'Admin\BookingController@updateTimelineBookingData');
Route::any('luvdrive-admin/modal-appointment-car/{lang}/{id}', 'Admin\BookingController@modalAppointmentCar');
Route::any('luvdrive-admin/modal-continue-car/{lang}/{id}', 'Admin\BookingController@modalContinueCar');
Route::any('luvdrive-admin/modal-checklist-data/{lang}/{id}', 'Admin\BookingController@modalChecklistData');
Route::any('luvdrive-admin/update-checklist-booking/{lang}/{id}', 'Admin\BookingController@UpdateChecklistData');
Route::any('luvdrive-admin/booking-by-month/{lang}/{id}', 'Admin\BookingController@bookingByMonth');
Route::any('luvdrive-admin/modal-view-booking-car/{lang}/{id}', 'Admin\BookingController@modalViewBookingCar');
Route::any('luvdrive-admin/get-coupon-code/{lang}/{id}', 'Admin\BookingController@getCouponCode');
Route::any('luvdrive-admin/modal-confirm-booking/{lang}/{id}', 'Admin\BookingController@modalConfirmBooking');
Route::any('luvdrive-admin/update-confirm-booking/{lang}/{id}', 'Admin\BookingController@updateConfirmBooking');
Route::any('luvdrive-admin/move-booking/{lang}/{id}', 'Admin\BookingController@moveBookingOtherBranch');
Route::any('luvdrive-admin/modal-find-booking/{lang}/{id}', 'Admin\BookingController@modalFindBooking');
Route::any('luvdrive-admin/find-booking/{lang}/{id}', 'Admin\BookingController@findBooking');


//admin car with driver
Route::any('luvdrive-admin/car-with-driver/{lang}/{id}', 'Admin\CarWithDriverController@allBooking');
Route::any('luvdrive-admin/car-with-driver/timeline/{lang}/{id}', 'Admin\CarWithDriverController@timeline');
Route::any('luvdrive-admin/car-with-driver/modal-add-booking-data/{lang}/{id}', 'Admin\CarWithDriverController@modalAddBookingData');
Route::any('luvdrive-admin/car-with-driver/update-booking/{lang}/{id}', 'Admin\CarWithDriverController@updateBooking');


//admin appointment car
Route::any('luvdrive-admin/appointment-car/{lang}/{id}', 'Admin\DriverController@appointmentData');
Route::any('luvdrive-admin/modal-upload-slip/{lang}/{id}', 'Admin\DriverController@modalUploadSlip');
Route::any('luvdrive-admin/update-upload-slip/{lang}/{id}', 'Admin\DriverController@UpdateUploadSlip');
Route::any('luvdrive-admin/modal-driver/{lang}/{id}', 'Admin\DriverController@modalDriver');
Route::any('luvdrive-admin/update-driver/{lang}/{id}', 'Admin\DriverController@UpdateDriver');
Route::any('luvdrive-admin/modal-driver-branch/{lang}/{id}', 'Admin\DriverController@modalDriverBranch');
Route::any('luvdrive-admin/update-driver-branch/{lang}/{id}', 'Admin\DriverController@UpdateDriverBranch');
Route::any('luvdrive-admin/view-image/{lang}/{id}', 'Admin\DriverController@viewImage');
Route::any('luvdrive-admin/modal-upload-image-driver/{lang}/{id}', 'Admin\DriverController@modalUploadImageDriver');
Route::any('luvdrive-admin/update-upload-image-driver/{lang}/{id}', 'Admin\DriverController@UpdateUploadImageDriver');
Route::any('luvdrive-admin/delete-image/{lang}/{id}', 'Admin\DriverController@deleteImage');
Route::any('luvdrive-admin/print-pdf-image/{lang}/{id}', 'Admin\DriverController@genPDFImage');
Route::any('luvdrive-admin/export-appointment-car/{lang}/{id}', 'Admin\DriverController@ExportappointmentData');

Route::any('luvdrive-admin/driver-expense/{lang}/{id}', 'Admin\DriverController@driverExpense');
Route::any('luvdrive-admin/edit-expense/{lang}/{id}', 'Admin\DriverController@editExpense');
Route::any('luvdrive-admin/modal-edit-expense/{lang}/{id}', 'Admin\DriverController@modalEditExpense');
Route::any('luvdrive-admin/update-expense/{lang}/{id}', 'Admin\DriverController@updateExpense');
Route::any('luvdrive-admin/delete-expense/{lang}/{id}', 'Admin\DriverController@deleteExpense');
Route::any('luvdrive-admin/modal-edit-tranfer-money/{lang}/{id}', 'Admin\DriverController@modalEditTranferMoney');
Route::any('luvdrive-admin/update-tranfer-money/{lang}/{id}', 'Admin\DriverController@updateTranferMoney');
Route::any('luvdrive-admin/delete-tranfer-money/{lang}/{id}', 'Admin\DriverController@deleteTranferMoney');
Route::any('luvdrive-admin/view-expense-image/{lang}/{id}', 'Admin\DriverController@viewExpenseImage');
Route::any('luvdrive-admin/delete-expense-image/{lang}/{id}', 'Admin\DriverController@deleteExpenseImage');
Route::any('luvdrive-admin/modal-export-expense/{lang}/{id}', 'Admin\DriverController@modalExportExpense');
Route::any('luvdrive-admin/modal-export-expense/{lang}/{id}', 'Admin\DriverController@modalExportExpense');
Route::any('luvdrive-admin/export-expense/{lang}/{id}', 'Admin\DriverController@ExportExpense');


//admin customer
Route::any('luvdrive-admin/customer-data/{lang}/{id}', 'Admin\CustomerController@customerData');
Route::any('luvdrive-admin/modal-check-customer/{lang}/{id}', 'Admin\CustomerController@modalCheckCustomer');
Route::any('luvdrive-admin/check-customer/{lang}/{id}', 'Admin\CustomerController@checkCustomer');
Route::any('luvdrive-admin/customer-list/{lang}/{id}', 'Admin\CustomerController@customerList');
Route::any('luvdrive-admin/modal-block-customer/{lang}/{id}', 'Admin\CustomerController@modalBlockCustomer');
Route::any('luvdrive-admin/update-block-customer/{lang}/{id}', 'Admin\CustomerController@updateBlockCustomer');
Route::any('luvdrive-admin/merge-customer/{lang}/{id}', 'Admin\CustomerController@mergeCustomer');
Route::any('luvdrive-admin/edit-customer/{lang}/{id}', 'Admin\CustomerController@editCustomer');
Route::any('luvdrive-admin/update-customer/{lang}/{id}', 'Admin\CustomerController@updateCustomer');
Route::any('luvdrive-admin/delete-customer/{lang}/{id}', 'Admin\CustomerController@deleteCustomer');
Route::any('luvdrive-admin/history-booking/{lang}/{id}', 'Admin\CustomerController@historyBooking');

//admin exchange gift
Route::any('luvdrive-admin/exchange-gift/{lang}/{id}', 'Admin\CustomerController@dashboardExchangeGift');
Route::any('luvdrive-admin/exchange-gift/modal-confirm-delivery/{lang}/{id}', 'Admin\CustomerController@modalConfirmDelivery');
Route::any('luvdrive-admin/exchange-gift/update-confirm-delivery/{lang}/{id}', 'Admin\CustomerController@updateConfirmDelivery');

//admin swindler
Route::any('luvdrive-admin/swindler/{lang}/{id}', 'Admin\SwindlerController@swindlerDashboard');
Route::any('luvdrive-admin/edit-swindler/{lang}/{id}', 'Admin\SwindlerController@editSwindler');
Route::any('luvdrive-admin/update-swindler/{lang}/{id}', 'Admin\SwindlerController@updateSwindler');
Route::any('luvdrive-admin/delete-swindler/{lang}/{id}', 'Admin\SwindlerController@deleteSwindler');
Route::any('luvdrive-admin/modal-swindler-mistake/{lang}/{id}', 'Admin\SwindlerController@modalSwindlerMistake');
Route::any('luvdrive-admin/update-swindler-mistake/{lang}/{id}', 'Admin\SwindlerController@updateSwindlerMistake');
Route::any('luvdrive-admin/delete-swindler-mistake/{lang}/{id}', 'Admin\SwindlerController@deleteSwindlerMistake');

//admin ticket
Route::any('luvdrive-admin/ticket/{lang}/{id}', 'Admin\TicketController@ticketDashboard');
Route::any('luvdrive-admin/edit-ticket/{lang}/{id}', 'Admin\TicketController@editTicket');
Route::any('luvdrive-admin/update-ticket/{lang}/{id}', 'Admin\TicketController@updateTicket');
Route::any('luvdrive-admin/delete-ticket/{lang}/{id}', 'Admin\TicketController@deleteTicket');
Route::any('luvdrive-admin/search-car/{lang}/{id}', 'Admin\TicketController@searchCar');
Route::any('luvdrive-admin/get-police-station/{lang}/{id}', 'Admin\TicketController@getPoliceStation');
Route::any('luvdrive-admin/police-station/{lang}/{id}', 'Admin\TicketController@policeStationDashboard');
Route::any('luvdrive-admin/modal-police-station/{lang}/{id}', 'Admin\TicketController@modalPoliceStation');
Route::any('luvdrive-admin/update-police-station/{lang}/{id}', 'Admin\TicketController@updatePoliceStation');
Route::any('luvdrive-admin/delete-police-station/{lang}/{id}', 'Admin\TicketController@deletePoliceStation');
Route::any('luvdrive-admin/gen-pdf-ticket/{lang}/{id}', 'Admin\TicketController@genPDF');

//admin car
Route::any('luvdrive-admin/car-brand/{lang}/{id}', 'Admin\CarController@carBrand');
Route::any('luvdrive-admin/car-add-brand/{lang}/{id}', 'Admin\CarController@carModalBrand');
Route::any('luvdrive-admin/car-update-brand/{lang}/{id}', 'Admin\CarController@updateBrand');
Route::any('luvdrive-admin/car-delete-brand/{lang}/{id}', 'Admin\CarController@deleteBrand');
Route::any('luvdrive-admin/car-edit-model/{lang}/{id}', 'Admin\CarController@carEditModel');
Route::any('luvdrive-admin/car-update-model/{lang}/{id}', 'Admin\CarController@updateModel');
Route::any('luvdrive-admin/car-delete-model/{lang}/{id}', 'Admin\CarController@deleteModel');
Route::any('luvdrive-admin/car-add-model-year/{lang}/{id}', 'Admin\CarController@carModalModelYear');
Route::any('luvdrive-admin/car-update-model-year/{lang}/{id}', 'Admin\CarController@updateModelYear');
Route::any('luvdrive-admin/car-delete-model-year/{lang}/{id}', 'Admin\CarController@deleteModelYear');
Route::any('luvdrive-admin/car-info/{lang}/{id}', 'Admin\CarController@carInfo');
Route::any('luvdrive-admin/car-edit-info/{lang}/{id}', 'Admin\CarController@editCarInfo');
Route::any('luvdrive-admin/car-update-info/{lang}/{id}', 'Admin\CarController@updateCarInfo');
Route::any('luvdrive-admin/car-info-delete/{lang}/{id}', 'Admin\CarController@deleteCarInfo');
Route::any('luvdrive-admin/sell-car/{lang}/{id}', 'Admin\CarController@sellCar');
Route::any('luvdrive-admin/check-selling-car/{lang}/{id}', 'Admin\CarController@checkSellCar');
Route::any('luvdrive-admin/delete-car-file/{lang}/{id}', 'Admin\CarController@deleteCarFile');
Route::any('luvdrive-admin/modal-replacement-car/{lang}/{id}', 'Admin\CarController@modalReplacementCar');
Route::any('luvdrive-admin/replacement-car/{lang}/{id}', 'Admin\CarController@replacementCar');
Route::any('luvdrive-admin/cancel-swap-car/{lang}/{id}', 'Admin\CarController@cancelSwapCar');
Route::any('luvdrive-admin/modal-move-car/{lang}/{id}', 'Admin\CarController@modalMoveCar');
Route::any('luvdrive-admin/move-car/{lang}/{id}', 'Admin\CarController@moveCar');
Route::any('luvdrive-admin/get-car-model/{lang}/{id}', 'Admin\CarController@getCarModel');

Route::any('luvdrive-admin/modal-setting-maintenance-transfer/{lang}/{id}', 'Admin\CarController@modalSettingMaintenanceExpense');
Route::any('luvdrive-admin/maintenance-update-transfer/{lang}/{id}', 'Admin\CarController@updateMaintenanceTransfer');

//car model type
Route::any('luvdrive-admin/car-model-type/{lang}/{id}', 'Admin\CarController@carModelType');
Route::any('luvdrive-admin/modal-edit-car-model-type/{lang}/{id}', 'Admin\CarController@modalEditCarModelType');
Route::any('luvdrive-admin/update-car-model-type/{lang}/{id}', 'Admin\CarController@updateCarModelType');
Route::any('luvdrive-admin/delete-car-model-type/{lang}/{id}', 'Admin\CarController@deleteCarModelType');

//admin location car
Route::any('luvdrive-admin/car-location/{lang}/{id}', 'Admin\CarLocationController@dashboard');
Route::any('luvdrive-admin/modal-edit-car-location/{lang}/{id}', 'Admin\CarLocationController@modalEditCarLocation');
Route::any('luvdrive-admin/update-car-location/{lang}/{id}', 'Admin\CarLocationController@updateCarLocation');
Route::any('luvdrive-admin/delete-car-location/{lang}/{id}', 'Admin\CarLocationController@deleteCarLocation');

//admin baby seat
Route::any('luvdrive-admin/baby-seat/{lang}/{id}', 'Admin\BabySeatController@babySeatDashboard');
Route::any('luvdrive-admin/baby-seat/modal-edit-baby-seat/{lang}/{id}', 'Admin\BabySeatController@modalEditBabySeat');
Route::any('luvdrive-admin/baby-seat/update-baby-seat/{lang}/{id}', 'Admin\BabySeatController@updateBabySeat');
Route::any('luvdrive-admin/baby-seat/modal-edit-baby-seat-brand/{lang}/{id}', 'Admin\BabySeatController@modalEditBabySeatBrand');
Route::any('luvdrive-admin/baby-seat/update-baby-seat-brand/{lang}/{id}', 'Admin\BabySeatController@updateBabySeatBrand');
Route::any('luvdrive-admin/baby-seat/delete-baby-seat-brand/{lang}/{id}', 'Admin\BabySeatController@deleteBabySeatBrand');
Route::any('luvdrive-admin/baby-seat/modal-edit-baby-seat-age/{lang}/{id}', 'Admin\BabySeatController@modalEditBabySeatAge');

//admin price manage
Route::any('luvdrive-admin/price-luvdrive/{lang}/{id}', 'Admin\PriceController@priceLuvDrive');
Route::any('luvdrive-admin/price-morich/{lang}/{id}', 'Admin\PriceController@priceIncludeVat');
Route::any('luvdrive-admin/edit-price/{lang}/{id}', 'Admin\PriceController@editPrice');
Route::any('luvdrive-admin/update-price/{lang}/{id}', 'Admin\PriceController@updatePrice');
Route::any('luvdrive-admin/add-holiday-price/{lang}/{id}', 'Admin\PriceController@AddHolidayPrice');
Route::any('luvdrive-admin/update-holiday-price/{lang}/{id}', 'Admin\PriceController@updateHolidayPrice');
Route::any('luvdrive-admin/delete-holiday-price/{lang}/{id}', 'Admin\PriceController@deleteHolidayPrice');
Route::any('luvdrive-admin/close-sell/{lang}/{id}', 'Admin\PriceController@closeSell');
Route::any('luvdrive-admin/update-close-sell/{lang}/{id}', 'Admin\PriceController@updateCloseSell');
Route::any('luvdrive-admin/price-car-with-driver/{lang}/{id}', 'Admin\PriceController@priceCarWithDriver');

//admin promotion
Route::any('luvdrive-admin/promotion/{lang}/{id}', 'Admin\PromotionController@dashboardPromotion');
Route::any('luvdrive-admin/edit-promotion/{lang}/{id}', 'Admin\PromotionController@editPromotion');
Route::any('luvdrive-admin/update-promotion/{lang}/{id}', 'Admin\PromotionController@updatePromotion');
Route::any('luvdrive-admin/delete-promotion/{lang}/{id}', 'Admin\PromotionController@deletePromotion');

Route::any('luvdrive-admin/e-voucher/{lang}/{id}', 'Admin\PromotionController@eVoucher');
Route::any('luvdrive-admin/edit-e-voucher/{lang}/{id}', 'Admin\PromotionController@editEVoucher');
Route::any('luvdrive-admin/update-e-voucher/{lang}/{id}', 'Admin\PromotionController@updateEVoucher');

Route::any('luvdrive-admin/coupon/{lang}/{id}', 'Admin\PromotionController@dashboardCoupon');
Route::any('luvdrive-admin/edit-coupon/{lang}/{id}', 'Admin\PromotionController@editCoupon');
Route::any('luvdrive-admin/update-coupon/{lang}/{id}', 'Admin\PromotionController@updateCoupon');
Route::any('luvdrive-admin/delete-coupon/{lang}/{id}', 'Admin\PromotionController@deleteCoupon');
Route::any('luvdrive-admin/modal-gen-coupon-code/{lang}/{id}', 'Admin\PromotionController@modalGenCouponcode');
Route::any('luvdrive-admin/gen-coupon-code/{lang}/{id}', 'Admin\PromotionController@genCouponcode');
Route::any('luvdrive-admin/view-coupon-code/{lang}/{id}', 'Admin\PromotionController@viewCouponcode');
Route::any('luvdrive-admin/download-coupon-code/{lang}/{id}', 'Admin\PromotionController@downloadCouponCode');
Route::any('luvdrive-admin/delete-coupon-code/{lang}/{id}', 'Admin\PromotionController@deleteCouponCode');

// Maintenance
Route::any('luvdrive-admin/maintenance-car/{lang}/{id}', 'Admin\MaintenanceController@dashboard');
Route::any('luvdrive-admin/modal-maintenance-car/{lang}/{id}', 'Admin\MaintenanceController@modalMaintenanceCar');
Route::any('luvdrive-admin/edit-maintenance-car/{lang}/{id}', 'Admin\MaintenanceController@editMaintenanceCar');
Route::any('luvdrive-admin/delete-maintenance-car/{lang}/{id}', 'Admin\MaintenanceController@deleteMaintenanceCar');
Route::any('luvdrive-admin/check-car/{lang}/{id}', 'Admin\MaintenanceController@checkCar');
Route::any('luvdrive-admin/modal-maintenance-checklist/{lang}/{id}', 'Admin\MaintenanceController@modalMaintenanCechecklist');
Route::any('luvdrive-admin/delete-maintenance-checklist/{lang}/{id}', 'Admin\MaintenanceController@deleteMaintenanceChecklist');
Route::any('luvdrive-admin/update-maintenance-car/{lang}/{id}', 'Admin\MaintenanceController@updateMaintenanceCar');
Route::any('luvdrive-admin/export-modal/{lang}/{id}', 'Admin\MaintenanceController@exportModal');
Route::any('luvdrive-admin/maintenance-export-car/{lang}/{id}', 'Admin\MaintenanceController@exportMaintenanceCar');
Route::any('luvdrive-admin/modal-add-mileage/{lang}/{id}', 'Admin\MaintenanceController@modalAddMileage');
Route::any('luvdrive-admin/modal-view-mileage/{lang}/{id}', 'Admin\MaintenanceController@modalViewMileage');
Route::any('luvdrive-admin/update-car-mileage/{lang}/{id}', 'Admin\MaintenanceController@updateMileage');
Route::any('luvdrive-admin/delete-car-mileage/{lang}/{id}', 'Admin\MaintenanceController@deleteMileage');

Route::any('luvdrive-admin/maintenance-expense/{lang}/{id}', 'Admin\MaintenanceController@MaintenanceExpenseData');
Route::any('luvdrive-admin/modal-maintenance-expense/{lang}/{id}', 'Admin\MaintenanceController@modalMaintenanceExpense');
Route::any('luvdrive-admin/maintenance-update-expense/{lang}/{id}', 'Admin\MaintenanceController@updateMaintenanceExpense');
Route::any('luvdrive-admin/maintenance-delete-expense/{lang}/{id}', 'Admin\MaintenanceController@deleteMaintenanceExpense');
Route::any('luvdrive-admin/modal-view-maintenance-expense/{lang}/{id}', 'Admin\MaintenanceController@modalViewMaintenanceExpense');
Route::any('luvdrive-admin/delete-maintenance-expense-file/{lang}/{id}', 'Admin\MaintenanceController@deleteMaintenanceExpenseFile');


Route::any('luvdrive-admin/category-list/{lang}/{id}', 'Admin\MaintenanceController@categoryList');
Route::any('luvdrive-admin/category-modal/{lang}/{id}', 'Admin\MaintenanceController@categoryModal');
Route::any('luvdrive-admin/category-update/{lang}/{id}', 'Admin\MaintenanceController@categoryUpdate');
Route::any('luvdrive-admin/category-delete/{lang}/{id}', 'Admin\MaintenanceController@categoryDelete');
Route::any('luvdrive-admin/category-delete-image/{lang}/{id}', 'Admin\MaintenanceController@categoryDeleteImage');

Route::any('luvdrive-admin/checklist-modal/{lang}/{id}', 'Admin\MaintenanceController@checklistModal');
Route::any('luvdrive-admin/checklist-update/{lang}/{id}', 'Admin\MaintenanceController@checklistUpdate');
Route::any('luvdrive-admin/checklist-delete/{lang}/{id}', 'Admin\MaintenanceController@checklistDelete');

Route::any('luvdrive-admin/garage-list/{lang}/{id}', 'Admin\MaintenanceController@garageList');
Route::any('luvdrive-admin/garage-modal/{lang}/{id}', 'Admin\MaintenanceController@garageModal');
Route::any('luvdrive-admin/garage-update/{lang}/{id}', 'Admin\MaintenanceController@garageUpdate');
Route::any('luvdrive-admin/garage-delete/{lang}/{id}', 'Admin\MaintenanceController@garageDelete');
//Route::any('luvdrive-admin/maintenance-car-update-checklist/{lang}/{id}', 'Admin\MaintenanceController@maintenanceUpdateCarChecklist');

/*notify car problem*/
Route::any('luvdrive-admin/notify-car-problem/{lang}/{id}', 'Admin\MaintenanceController@notifyProblemCar');
Route::any('luvdrive-admin/edit-car-problem/{lang}/{id}', 'Admin\MaintenanceController@editNotifyProblemCar');
Route::any('luvdrive-admin/update-car-problem/{lang}/{id}', 'Admin\MaintenanceController@updateNotifyProblemCar');
Route::any('luvdrive-admin/delete-car-problem/{lang}/{id}', 'Admin\MaintenanceController@deleteNotifyProblemCar');
Route::any('luvdrive-admin/delete-problem-file/{lang}/{id}', 'Admin\MaintenanceController@deleteNotifyProblemCarFile');
Route::any('luvdrive-admin/modal-image-car-problem/{lang}/{id}', 'Admin\MaintenanceController@modalImageProblemCar');

/*car repair notify*/
Route::any('luvdrive-admin/maintenance/calendar/{lang}/{id}', 'Admin\MaintenanceController@calendar');
Route::any('luvdrive-admin/car-repair-notify/{lang}/{id}', 'Admin\MaintenanceController@carRepairNotify');
Route::any('luvdrive-admin/edit-car-repair-notify/{lang}/{id}', 'Admin\MaintenanceController@editCarRepairNotify');
Route::any('luvdrive-admin/update-car-repair/{lang}/{id}', 'Admin\MaintenanceController@updateCarRepair');
Route::any('luvdrive-admin/pdf-car-repair/{lang}/{id}', 'Admin\MaintenanceController@pdfCarRepair');
Route::any('luvdrive-admin/delete-car-repair/{lang}/{id}', 'Admin\MaintenanceController@deleteCarRepair');
Route::any('luvdrive-admin/maintenance/modal-car-repair/{lang}/{id}', 'Admin\MaintenanceController@modalCarRepair');



Route::any('luvdrive-admin/insurance-company/{lang}/{id}', 'Admin\SettingController@insuranceCompany');

//admin report
Route::any('luvdrive-admin/chart-report/{lang}/{id}', 'Admin\DashboardController@chartReport');

Route::any('luvdrive-admin/report-car/{lang}/{id}', 'Admin\ReportController@Report');
Route::any('luvdrive-admin/report-booking-data/{lang}/{id}', 'Admin\ReportController@bookingData');
Route::any('luvdrive-admin/sale-report/{lang}/{id}', 'Admin\ReportController@saleReport');
Route::any('luvdrive-admin/chart-data-report/{lang}/{id}', 'Admin\ReportController@chartReport');
Route::any('luvdrive-admin/chart-car-report/{lang}/{id}', 'Admin\ReportController@chartCarReport');
Route::any('luvdrive-admin/modal-export-report/{lang}/{id}', 'Admin\ReportController@modalExportReport');
Route::any('luvdrive-admin/export-excel-report/{lang}/{id}', 'Admin\ReportController@exportExcelReport');

//company and employee
Route::any('luvdrive-admin/company-list/{lang}/{id}', 'Admin\CompanyController@company');
Route::any('luvdrive-admin/modal-company/{lang}/{id}', 'Admin\CompanyController@modalCompany');
Route::any('luvdrive-admin/update-company/{lang}/{id}', 'Admin\CompanyController@updateCompany');
Route::any('luvdrive-admin/company/company-info/{lang}/{id}', 'Admin\CompanyController@getCompanyInfo');

Route::any('luvdrive-admin/modal-department/{lang}/{id}', 'Admin\CompanyController@modalDepartment');
Route::any('luvdrive-admin/update-department/{lang}/{id}', 'Admin\CompanyController@updateDepartment');
Route::any('luvdrive-admin/delete-department/{lang}/{id}', 'Admin\CompanyController@deleteDepartment');

Route::any('luvdrive-admin/modal-sub-department/{lang}/{id}', 'Admin\CompanyController@modalSubDepartment');
Route::any('luvdrive-admin/update-sub-department/{lang}/{id}', 'Admin\CompanyController@updateSubDepartment');
Route::any('luvdrive-admin/delete-sub-department/{lang}/{id}', 'Admin\CompanyController@deleteSubDepartment');

Route::any('luvdrive-admin/modal-position/{lang}/{id}', 'Admin\CompanyController@modalPosition');
Route::any('luvdrive-admin/update-position/{lang}/{id}', 'Admin\CompanyController@updatePosition');
Route::any('luvdrive-admin/delete-position/{lang}/{id}', 'Admin\CompanyController@deletePosition');

Route::any('luvdrive-admin/employee-list/{lang}/{id}', 'Admin\CompanyController@employee');
Route::any('luvdrive-admin/employee-edit/{lang}/{id}', 'Admin\CompanyController@employeeEdit');
Route::any('luvdrive-admin/update-employee/{lang}/{id}', 'Admin\CompanyController@updateEmployee');
Route::any('luvdrive-admin/delete-employee/{lang}/{id}', 'Admin\CompanyController@deleteEmployee');
Route::any('luvdrive-admin/delete-image-employee/{lang}/{id}', 'Admin\CompanyController@deleteImageEmployee');
Route::any('luvdrive-admin/modal-contact-person/{lang}/{id}', 'Admin\CompanyController@modalContactPerson');
Route::any('luvdrive-admin/update-contact-person/{lang}/{id}', 'Admin\CompanyController@updateContactPerson');
Route::any('luvdrive-admin/delete-contact-person/{lang}/{id}', 'Admin\CompanyController@deleteContactPerson');
Route::any('luvdrive-admin/modal-upload-document/{lang}/{id}', 'Admin\CompanyController@modalUploadDocument');
Route::any('luvdrive-admin/update-upload-document/{lang}/{id}', 'Admin\CompanyController@updateUploadDocument');
Route::any('luvdrive-admin/delete-document/{lang}/{id}', 'Admin\CompanyController@deleteUploadDocument');
Route::any('luvdrive-admin/modal-export-employee/{lang}/{id}', 'Admin\CompanyController@modalExportEmployee');
Route::any('luvdrive-admin/export-employee/{lang}/{id}', 'Admin\CompanyController@ExportEmployee');
Route::any('luvdrive-admin/employee/employee-info/{lang}/{id}', 'Admin\CompanyController@getEmployeeInfo');

Route::any('luvdrive-admin/manage-user/{lang}/{id}', 'Admin\ProfileController@manageUser');
Route::any('luvdrive-admin/modal-edit-profile/{lang}/{id}', 'Admin\CompanyController@modalEditProfile');
Route::any('luvdrive-admin/update-profile/{lang}/{id}', 'Admin\CompanyController@updateProfile');

Route::any('luvdrive-admin/get_department/{lang}/{id}', 'Admin\CompanyController@get_department');
Route::any('luvdrive-admin/get_sub_department/{lang}/{id}', 'Admin\CompanyController@get_sub_department');
Route::any('luvdrive-admin/get_position/{lang}/{id}', 'Admin\CompanyController@get_position');

Route::any('luvdrive-admin/online-vacation/{lang}/{id}', 'Admin\CompanyController@onlineVacation');
Route::any('luvdrive-admin/modal-edit-online-vacation/{lang}/{id}', 'Admin\CompanyController@modalEditOnlineVacation');
Route::any('luvdrive-admin/update-online-vacation/{lang}/{id}', 'Admin\CompanyController@updateOnlineVacation');
Route::any('luvdrive-admin/modal-approve-online-vacation/{lang}/{id}', 'Admin\CompanyController@modalApproveOnlineVacation');

Route::any('luvdrive-admin/modal-setting-vacation/{lang}/{id}', 'Admin\CompanyController@modalSettingVacation');
Route::any('luvdrive-admin/update-setting-vacation/{lang}/{id}', 'Admin\CompanyController@updateSettingVacation');
Route::any('luvdrive-admin/delete-setting-vacation/{lang}/{id}', 'Admin\CompanyController@deleteSettingVacation');

Route::any('luvdrive-admin/modal-setting-vacation-type/{lang}/{id}', 'Admin\CompanyController@modalSettingVacationType');
Route::any('luvdrive-admin/update-setting-vacation-type/{lang}/{id}', 'Admin\CompanyController@updateSettingVacationType');
Route::any('luvdrive-admin/delete-setting-vacation-type/{lang}/{id}', 'Admin\CompanyController@deleteSettingVacationType');

//time work
Route::any('luvdrive-admin/time-work/{lang}/{id}', 'Admin\TimeworkController@dashboard');
Route::any('luvdrive-admin/modal-time-work/{lang}/{id}', 'Admin\TimeworkController@modalTimeWork');
Route::any('luvdrive-admin/update-time-work/{lang}/{id}', 'Admin\TimeworkController@updateTimeWork');
Route::any('luvdrive-admin/modal-export-time-work/{lang}/{id}', 'Admin\TimeworkController@modalExportTimeWork');
Route::any('luvdrive-admin/export-time-work/{lang}/{id}', 'Admin\TimeworkController@exportTimeWork');


//partner
Route::any('luvdrive-admin/partner-member/{lang}/{id}', 'Admin\PartnerController@partnermember');
Route::any('luvdrive-admin/edit-partner-member/{lang}/{id}', 'Admin\PartnerController@editPartnerMember');
Route::any('luvdrive-admin/update-partner-member/{lang}/{id}', 'Admin\PartnerController@updatePartnerMember');
Route::any('luvdrive-admin/delete-partner-member/{lang}/{id}', 'Admin\PartnerController@deletePartnerMember');
Route::any('luvdrive-admin/partner-car-info/{lang}/{id}', 'Admin\PartnerController@carInfo');
Route::any('luvdrive-admin/partner-edit-car-info/{lang}/{id}', 'Admin\PartnerController@modalEditCarInfo');
Route::any('luvdrive-admin/partner-update-car-info/{lang}/{id}', 'Admin\PartnerController@updateCarInfo');
Route::any('luvdrive-admin/partner-delete-car-info/{lang}/{id}', 'Admin\PartnerController@deleteCarInfo');
Route::any('luvdrive-admin/timeline-partner/{lang}/{id}', 'Admin\PartnerController@timeline');
Route::any('luvdrive-admin/partner-modal-add-booking/{lang}/{id}', 'Admin\PartnerController@modalAddBookingData');
Route::any('luvdrive-admin/partner-update-booking/{lang}/{id}', 'Admin\PartnerController@updateTimelineBooking');
Route::any('luvdrive-admin/partner-modal-booking-data/{lang}/{id}', 'Admin\PartnerController@modalTimelineBookingData');

//banner
Route::any('luvdrive-admin/manage-image/{lang}/{id}', 'Admin\BannerController@dashboard');
Route::any('luvdrive-admin/modal-edit-banner/{lang}/{id}', 'Admin\BannerController@modalEditBanner');
Route::any('luvdrive-admin/update-image-order/{lang}/{id}', 'Admin\BannerController@updateImageOrder');
Route::any('luvdrive-admin/update-banner/{lang}/{id}', 'Admin\BannerController@updateBanner');
Route::any('luvdrive-admin/delete-banner/{lang}/{id}', 'Admin\BannerController@deleteBanner');

//services
Route::any('luvdrive-admin/services/{lang}/{id}', 'Admin\ServicesController@dashboard');

//document
Route::any('luvdrive-admin/document/poa-form/{lang}/{id}', 'Admin\DocumentController@PoAForm');
Route::any('luvdrive-admin/document/update-poa-form/{lang}/{id}', 'Admin\DocumentController@updatePoAForm');
Route::any('luvdrive-admin/document/print-form/{lang}/{id}', 'Admin\DocumentController@printForm');

//survey answer
Route::any('luvdrive-admin/survey-answer/{lang}/{id}', 'Admin\SurveyController@surveyInfo');

