<?php
namespace App\Helpers;

use App\Models\GlobalModel;
use App\Models\AdminModel;

class MenuHelper
{
	public static function menuHelper($id_branch)
    {
		$menu = array(
			1 => array(
	            'main_menu_en' => 'dashboard',
	            'main_menu_th' => 'หน้าหลัก',
	            'main_menu_icon' => 'fa-calendar',
	            'link_menu' => url('luvdrive-admin/dashboard/'.app()->getLocale().'/'.$id_branch),
	            'menu_list' => array()
	        ),
	        2 => array(
	            'main_menu_en' => 'booking-data',
	            'main_menu_th' => 'รายการจองรถยนต์',
	            'main_menu_icon' => 'fa-rectangle-list',
	            'link_menu' => '#',
	            'menu_list' => array(
	                'booking-data-list' => array(
	                  'title_type' => 'booking-data-list',
	                  'menu_title' => 'รายการจองรถยนต์ทั้งหมด',
	                  'link_menu' => url('luvdrive-admin/booking-data/'.app()->getLocale().'/'.$id_branch)
	                ),      
	                'timeline' => array(
	                  'title_type' => 'timeline',
	                  'menu_title' => 'ปฏิทินการจอง',
	                  'link_menu' => url('luvdrive-admin/timeline/'.app()->getLocale().'/'.$id_branch)
	                ),  
	                'timeline-partner' => array(
	                  'title_type' => 'timeline-partner',
	                  'menu_title' => 'ปฏิทินการจอง (Partner)',
	                  'link_menu' => url('luvdrive-admin/timeline-partner/'.app()->getLocale().'/'.$id_branch)
	                ),
	                'cancel-booking-data-list' => array(
	                  'title_type' => 'cancel-booking-data-lis',
	                  'menu_title' => 'รายการยกเลิกทั้งหมด',
	                  'link_menu' => url('luvdrive-admin/menu-cancel-booking/'.app()->getLocale().'/'.$id_branch)
	                )
	            )
	        ),
	        12 => \App\Helpers\MenuHelper::menu_driver($id_branch),
	        4 => \App\Helpers\MenuHelper::menu_car($id_branch),
	        5 => array(
            'main_menu_en' => 'customer',
            'main_menu_th' => 'ข้อมูลลูกค้า',
            'main_menu_icon' => 'fa-user',
            'link_menu' => '#',
            'menu_list' => array(
            	'customer-data' => array(
              	'title_type' => 'customer-data',
              	'menu_title' => 'ข้อมูลลูกค้าทั้งหมด',
              	'link_menu' => url('luvdrive-admin/customer-list/'.app()->getLocale().'/'.$id_branch)
              ),
              'exchange-gift' => array(
			      		'title_type' => 'exchange-gift',
			      		'menu_title' => 'ข้อมูลการแลกของรางวัล',
			      		'link_menu' => url('luvdrive-admin/exchange-gift/'.app()->getLocale().'/'.$id_branch)
			    		),
			    		'survey-answer' => array(
			      		'title_type' => 'survey-answer',
			      		'menu_title' => 'ข้อมูลการประเมินจากลูกค้า',
			      		'link_menu' => url('luvdrive-admin/survey-answer/'.app()->getLocale().'/'.$id_branch)
			    		),
              'partner-data' => array(
              	'title_type' => 'customer-data',
              	'menu_title' => 'ข้อมูลพาร์ทเนอร์ทั้งหมด',
              	'link_menu' => url('luvdrive-admin/partner-member/'.app()->getLocale().'/'.$id_branch)
              ),
              'swindler' => array(
				      	'title_type' => 'swindler',
				      	'menu_title' => 'ตรวจสอบข้อมูลมิจฉาชีพ',
				      	'link_menu' => url('luvdrive-admin/swindler/'.app()->getLocale().'/'.$id_branch)
				    	),
					    'ticket' => array(
			      		'title_type' => 'ticket',
			      		'menu_title' => 'ใบสั่งเจ้าพนักงานจราจร',
			      		'link_menu' => url('luvdrive-admin/ticket/'.app()->getLocale().'/'.$id_branch)
			    		)
          	)
        	),
	        15 => array(
	            'main_menu_en' => 'manage-promotion',
	            'main_menu_th' => 'จัดการส่วนลด/รูปภาพ',
	            'main_menu_icon' => 'fa-gear',
	            'link_menu' => '#',
	            'menu_list' => array(
	                'promotion' => array(
	                  'title_type' => 'promotion',
	                  'menu_title' => 'โปรโมชั่น',
	                  'link_menu' => url('luvdrive-admin/promotion/'.app()->getLocale().'/'.$id_branch)
	                ),
	                'coupon' => array(
	                  'title_type' => 'coupon',
	                  'menu_title' => 'คูปอง',
	                  'link_menu' => url('luvdrive-admin/coupon/'.app()->getLocale().'/'.$id_branch)
	                ),
	                'manage-image' => array(
	                  'title_type' => 'manage-image',
	                  'menu_title' => 'จัดการรูปภาพ',
	                  'link_menu' => url('luvdrive-admin/manage-image/'.app()->getLocale().'/'.$id_branch)
	                ),
	                'manage-link' => array(
	                  'title_type' => 'manage-link',
	                  'menu_title' => 'จัดการเกี่ยวกับลิงก์',
	                  'link_menu' => url('luvdrive-admin/generate-link/'.app()->getLocale().'/'.$id_branch)
	                )
	            )
	        ),
	        16 => array(
	            'main_menu_en' => 'Report',
	            'main_menu_th' => 'รายงาน',
	            'main_menu_icon' => 'fa-chart-line',
	            'link_menu' => '#',
	            'menu_list' => array(
	            	'sale-report' => array(
                  'title_type' => 'sale-report',
                  'menu_title' => 'รายงานยอดขาย',
                  'link_menu' => url('luvdrive-admin/sale-report/'.app()->getLocale().'/'.$id_branch)
                ),
                'branch-manage' => array(
                  'title_type' => 'branch-manage',
                  'menu_title' => 'จัดการสาขา',
                  'link_menu' => url('luvdrive-admin/branch-manage/'.app()->getLocale().'/'.$id_branch)
                ),
	            )
	        ),
	        17 => \App\Helpers\MenuHelper::menu_employee($id_branch),
	        18 => array(
	            'main_menu_en' => 'online-vacation',
	            'main_menu_th' => 'แจ้งลาออนไลน์',
	            'main_menu_icon' => 'fa-calendar-days',
	            'link_menu' => url('luvdrive-admin/online-vacation/'.app()->getLocale().'/'.$id_branch),
	            'menu_list' => array()
	        ),
	        19 => array(
	            'main_menu_en' => 'time-work',
	            'main_menu_th' => 'เช็คเวลาเข้า-ออกงาน',
	            'main_menu_icon' => 'fa-clock',
	            'link_menu' => url('luvdrive-admin/time-work/'.app()->getLocale().'/'.$id_branch),
	            'menu_list' => array() 
	        ),
	        20 => array(
	          'main_menu_en' => 'document',
            'main_menu_th' => 'เอกสารสำนักงาน',
            'main_menu_icon' => 'fa-file',
            'link_menu' => '#',
            'menu_list' => array(
            	'sale-report' => array(
                'title_type' => 'poa-form',
                'menu_title' => 'หนังสือมอบอำนาจนิติบุคคล',
                'link_menu' => url('luvdrive-admin/document/poa-form/'.app()->getLocale().'/'.$id_branch)
              )
            )
	        )
	    ); 
	 	
	    return $menu;
	}

	public static function menu_report($id_branch)
	{
  	$menu_report = array(
			'main_menu_en' => 'Report',
        'main_menu_th' => 'รายงาน',
        'main_menu_icon' => 'fa-chart-line',
        'link_menu' => '#',
        'menu_list' => array(
        	'sale-report' => array(
            'title_type' => 'sale-report',
            'menu_title' => 'รายงานยอดขาย',
            'link_menu' => url('luvdrive-admin/sale-report/'.app()->getLocale().'/'.$id_branch)
          ),
          'branch-manage' => array(
            'title_type' => 'branch-manage',
            'menu_title' => 'จัดการสาขา',
            'link_menu' => url('luvdrive-admin/branch-manage/'.app()->getLocale().'/'.$id_branch)
          ),
        )
      );

  	return $menu_report;
  }

	public static function menu_employee($id_branch)
	{
  	$menu_employee_list = array(
			'main_menu_en' => 'manage-employee',
          'main_menu_th' => 'จัดการพนักงาน',
          'main_menu_icon' => 'fa-user-tie',
          'link_menu' => '#',
          'menu_list' => array(
          	'company-list' => array(
                'title_type' => 'company-list',
                'menu_title' => 'ข้อมูลบริษัท',
                'link_menu' => url('luvdrive-admin/company-list/'.app()->getLocale().'/'.$id_branch)
              ),
              'employee-list' => array(
                'title_type' => 'employee-list',
                'menu_title' => 'ข้อมูลพนักงาน',
                'link_menu' => url('luvdrive-admin/employee-list/'.app()->getLocale().'/'.$id_branch)
              ),
              'time-work' => array(
                'title_type' => 'time-work',
                'menu_title' => 'ข้อมูลเวลาเข้า-ออกพนักงาน',
                'link_menu' => url('luvdrive-admin/time-work/'.app()->getLocale().'/'.$id_branch)
              ),
              'online-vacation' => array(
                'title_type' => 'online-vacation',
                'menu_title' => 'แจ้งลาออนไลน์',
                'link_menu' => url('luvdrive-admin/online-vacation/'.app()->getLocale().'/'.$id_branch)
              )
          )
      );

  	return $menu_employee_list;
  }

	public static function menu_driver($id_branch)
	{
		$menu_driver_list = array();
  	if((isset(session('admin')->user_role)&&session('admin')->user_role==1)||(isset(session('admin')->sub_level)&&session('admin')->sub_level==1))
  	{
  		$menu_driver_list = array(
  			'main_menu_en' => 'appointment-car',
          	'main_menu_th' => 'ส่ง-คืนรถยนต์',
          	'main_menu_icon' => 'fa-calendar-days',
          	'link_menu' => url('luvdrive-admin/appointment-car/'.app()->getLocale().'/'.$id_branch),
            'menu_list' => array(
    			'appointment-car' => array(
                  	'title_type' => 'appointment-car',
                  	'menu_title' => 'ส่ง-คืนรถยนต์',
                  	'link_menu' => url('luvdrive-admin/appointment-car/'.app()->getLocale().'/'.$id_branch)
                ),
    			'driver-expense' => array(
                  	'title_type' => 'driver-expense',
                  	'menu_title' => 'ค่าใช้จ่ายพนักงานขับรถ',
                  	'link_menu' => url('luvdrive-admin/driver-expense/'.app()->getLocale().'/'.$id_branch)
                )
    		)
  		);
  	}
  	else
  	{
  		$menu_driver_list = array( 
  			'main_menu_en' => 'appointment-car',
            'main_menu_th' => 'ส่ง-คืนรถยนต์',
            'main_menu_icon' => 'fa-calendar-days',
            'link_menu' => url('luvdrive-admin/appointment-car/'.app()->getLocale().'/'.$id_branch),
            'menu_list' => ''
        );
  	}

    return $menu_driver_list;
  }

	public static function menu_car($id_branch)
	{
		$menu_legal_list = array();

		if((isset(session('admin')->id_department)&&session('admin')->id_department==3))
		{
  		$menu_legal_list = array(
  			'main_menu_en' => 'car-info',
            'main_menu_th' => 'รถยนต์',
            'main_menu_icon' => 'fa-car',
            'link_menu' => '#',
            'menu_list' => array(
            	'car-brand' => array(
                'title_type' => 'car-brand',
                'menu_title' => 'ยี่ห้อรถยนต์',
                'link_menu' => url('luvdrive-admin/car-brand/'.app()->getLocale().'/'.$id_branch)
              ),
              'car-info' => array(
                'title_type' => 'car-info',
                'menu_title' => 'ทะเบียนรถยนต์',
                'link_menu' => url('luvdrive-admin/car-info/'.app()->getLocale().'/'.$id_branch)
              ),
            	'maintenance-car' => array(
                  	'title_type' => 'maintenance-car',
                  	'menu_title' => 'การบำรุงรักษารถยนต์',
                  	'link_menu' => url('luvdrive-admin/maintenance-car/'.app()->getLocale().'/'.$id_branch)
                ),
                'maintenance-expense-car' => array(
                  	'title_type' => 'maintenance-expense-car',
                  	'menu_title' => 'ค่าซ่อมรถยนต์',
                  	'link_menu' => url('luvdrive-admin/maintenance-expense/'.app()->getLocale().'/'.$id_branch)
                )
            )
  		);
  	}
  	else
  	if((isset(session('admin')->user_role)&&session('admin')->user_role==1)||(isset(session('admin')->id_department)&&session('admin')->id_department==2))
  	{
			$menu_legal_list = array( 
				'main_menu_en' => 'car-info',
            'main_menu_th' => 'รถยนต์',
            'main_menu_icon' => 'fa-car',
            'link_menu' => '#',
            'menu_list' => array(
                'car-brand' => array(
                  'title_type' => 'car-brand',
                  'menu_title' => 'ยี่ห้อรถยนต์',
                  'link_menu' => url('luvdrive-admin/car-brand/'.app()->getLocale().'/'.$id_branch)
                ),
                'car-info' => array(
                  'title_type' => 'car-info',
                  'menu_title' => 'ทะเบียนรถยนต์',
                  'link_menu' => url('luvdrive-admin/car-info/'.app()->getLocale().'/'.$id_branch)
                ),
                /*'maintenance-car' => array(
                  'title_type' => 'maintenance-car',
                  'menu_title' => 'การบำรุงรักษารถยนต์',
                  'link_menu' => url('luvdrive-admin/maintenance-car/'.app()->getLocale().'/'.$id_branch)
                ),*/
                'notify-problem-car' => array(
                  'title_type' => 'notify-problem-car',
                  'menu_title' => 'แจ้งปัญหาเกี่ยวกับรถยนต์',
                  'link_menu' => url('luvdrive-admin/notify-car-problem/'.app()->getLocale().'/'.$id_branch)
                ),
                'car-repair-notify' => array(
                  'title_type' => 'car-repair-notify',
                  'menu_title' => 'แจ้งงานสั่งซ่อม/บำรุงรักษารถยนต์',
                  'link_menu' => url('luvdrive-admin/maintenance/calendar/'.app()->getLocale().'/'.$id_branch)
                ),
                'price-luvdrive' => array(
                  'title_type' => 'price-luvdrive',
                  'menu_title' => 'ตารางราคาเลิฟไดร์ฟ',
                  'link_menu' => url('luvdrive-admin/price-luvdrive/'.app()->getLocale().'/'.$id_branch)
                ),
                'baby-seat' => array(
                  'title_type' => 'baby-seat',
                  'menu_title' => 'จัดการ Baby Seat',
                  'link_menu' => url('luvdrive-admin/baby-seat/'.app()->getLocale().'/'.$id_branch)
                ),
                /*'price-car-with-driver' => array(
                  'title_type' => 'price-car-with-driver',
                  'menu_title' => 'ตารางราคาเช่าพร้อมคนขับ',
                  'link_menu' => url('luvdrive-admin/price-car-with-driver/'.app()->getLocale().'/'.$id_branch)
                ),*/
                'price-morich' => array(
                  'title_type' => 'price-morich',
                  'menu_title' => 'ตารางราคาโมริช',
                  'link_menu' => url('luvdrive-admin/price-morich/'.app()->getLocale().'/'.$id_branch)
                ),
                'partner-car-info' => array(
                  'title_type' => 'partner-car-info',
                  'menu_title' => 'ข้อมูลรถยนต์ (Partner)',
                  'link_menu' => url('luvdrive-admin/partner-car-info/'.app()->getLocale().'/'.$id_branch)
                ),
                'location-car' => array(
                  'title_type' => 'location-car',
                  'menu_title' => 'สถานที่รับ-ส่งรถยนต์',
                  'link_menu' => url('luvdrive-admin/car-location/'.app()->getLocale().'/'.$id_branch)
                ),
                'sell-car' => array(
                  'title_type' => 'sell-car',
                  'menu_title' => 'จัดการขายรถยนต์',
                  'link_menu' => url('luvdrive-admin/sell-car/'.app()->getLocale().'/'.$id_branch)
                ),
                /*'gps' => array(
                  'title_type' => 'gps',
                  'menu_title' => 'พิกัด',
                  'link_menu' => '#'
                ),*/
            )
        );
		}	
  	return $menu_legal_list;
	}
}